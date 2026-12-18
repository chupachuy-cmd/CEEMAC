<?php

namespace Tests\Feature;

use App\Models\DocumentRequirement;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\StudentDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Concerns\CreatesAcademicData;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use CreatesAcademicData, RefreshDatabase;

    public function test_el_admin_accede_al_listado_de_alumnos_y_el_alumno_no(): void
    {
        $admin = $this->crearUsuario('admin');
        $alumno = $this->crearUsuario('alumno');

        $this->actingAs($admin)
            ->get(route('students.index'))
            ->assertOk();

        $this->actingAs($alumno)
            ->get(route('students.index'))
            ->assertForbidden();
    }

    public function test_el_docente_solo_puede_capturar_notas_en_sus_cursos(): void
    {
        $docente = $this->crearUsuario('docente');
        $otroDocente = $this->crearUsuario('docente');

        $periodo = $this->crearPeriodo();
        $materia = $this->crearMateria();
        $grupo = $this->crearGrupo($periodo);
        $curso = $this->crearCurso($grupo, $materia, $docente);

        $this->actingAs($docente)
            ->get(route('grades.index', $curso))
            ->assertOk();

        $this->actingAs($otroDocente)
            ->get(route('grades.index', $curso))
            ->assertForbidden();
    }

    public function test_el_docente_solo_accede_a_alumnos_de_sus_cursos(): void
    {
        $docente = $this->crearUsuario('docente');

        $periodo = $this->crearPeriodo();
        $materia = $this->crearMateria();
        $grupo = $this->crearGrupo($periodo);
        $curso = $this->crearCurso($grupo, $materia, $docente);

        $propio = $this->crearEstudiante();
        $this->crearInscripcion($propio, $curso);
        $ajeno = $this->crearEstudiante();

        $this->actingAs($docente)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee($propio->matricula)
            ->assertDontSee($ajeno->matricula);

        $this->actingAs($docente)
            ->get(route('students.show', $propio))
            ->assertOk();

        $this->actingAs($docente)
            ->get(route('students.show', $ajeno))
            ->assertForbidden();

        $this->actingAs($docente)
            ->get(route('history.show', $ajeno))
            ->assertForbidden();
    }

    public function test_el_alumno_solo_consulta_su_propio_kardex(): void
    {
        $alumno = $this->crearUsuario('alumno');
        $propio = $this->crearEstudiante(['user_id' => $alumno->id]);
        $ajeno = $this->crearEstudiante();

        $this->actingAs($alumno)
            ->get(route('history.show', $propio))
            ->assertOk();

        $this->actingAs($alumno)
            ->get(route('history.show', $ajeno))
            ->assertForbidden();

        $this->actingAs($alumno)
            ->get(route('history.index'))
            ->assertRedirect(route('history.show', $propio));
    }

    public function test_el_admin_puede_generar_el_kardex_en_pdf(): void
    {
        $admin = $this->crearUsuario('admin');
        $estudiante = $this->crearEstudiante();

        $this->actingAs($admin)
            ->get(route('history.pdf', $estudiante))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_el_alumno_no_puede_capturar_calificaciones_ni_inscribirse(): void
    {
        $docente = $this->crearUsuario('docente');
        $alumno = $this->crearUsuario('alumno');
        $estudiante = $this->crearEstudiante(['user_id' => $alumno->id]);

        $periodo = $this->crearPeriodo();
        $grupo = $this->crearGrupo($periodo);
        $curso = $this->crearCurso($grupo, $this->crearMateria(), $docente);
        $inscripcion = $this->crearInscripcion($estudiante, $curso);

        $this->actingAs($alumno)
            ->post(route('grades.store', $curso), [
                'grades' => [$inscripcion->id => ['p1' => 10]],
            ])
            ->assertForbidden();

        $this->actingAs($alumno)
            ->post(route('enrollments.store', $curso), [
                'student_id' => $estudiante->id,
            ])
            ->assertForbidden();

        $this->assertSame(0, Grade::count());
        $this->assertSame(1, Enrollment::count());
    }

    public function test_el_alumno_no_puede_subir_documentos_de_otro_estudiante(): void
    {
        Storage::fake('local');

        $alumno = $this->crearUsuario('alumno');
        $this->crearEstudiante(['user_id' => $alumno->id]);
        $ajeno = $this->crearEstudiante();
        $requisito = DocumentRequirement::query()->where('nombre', 'Identificación oficial')->firstOrFail();

        $this->actingAs($alumno)
            ->post(route('documents.store', $ajeno), [
                'document_requirement_id' => $requisito->id,
                'archivo' => UploadedFile::fake()->create('ine.pdf', 100, 'application/pdf'),
            ])
            ->assertForbidden();

        $this->assertSame(0, StudentDocument::count());
    }

    public function test_el_docente_no_puede_validar_documentos(): void
    {
        $docente = $this->crearUsuario('docente');
        $estudiante = $this->crearEstudiante();
        $requisito = DocumentRequirement::query()->where('nombre', 'Identificación oficial')->firstOrFail();

        $documento = StudentDocument::create([
            'student_id' => $estudiante->id,
            'document_requirement_id' => $requisito->id,
            'nombre_original' => 'ine.pdf',
            'ruta' => "student-documents/{$estudiante->id}/ine.pdf",
            'mime' => 'application/pdf',
            'tamano_bytes' => 100,
            'estatus' => 'entregado',
        ]);

        $this->actingAs($docente)
            ->patch(route('documents.validate', $documento), [
                'estatus' => 'validado',
            ])
            ->assertForbidden();

        $this->assertSame('entregado', $documento->fresh()->estatus);
    }
}
