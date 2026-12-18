<?php

namespace Tests\Feature;

use App\Models\DocumentRequirement;
use App\Models\StudentDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Concerns\CreatesAcademicData;
use Tests\TestCase;

class DocumentSecurityTest extends TestCase
{
    use CreatesAcademicData, RefreshDatabase;

    public function test_solo_el_dueno_el_docente_y_el_admin_pueden_ver_documentos(): void
    {
        Storage::fake('local');

        $admin = $this->crearUsuario('admin');
        $docente = $this->crearUsuario('docente');
        $docenteAjeno = $this->crearUsuario('docente');
        $propietario = $this->crearUsuario('alumno');
        $intruso = $this->crearUsuario('alumno');

        $estudiante = $this->crearEstudiante(['user_id' => $propietario->id]);
        $otroEstudiante = $this->crearEstudiante(['user_id' => $intruso->id]);

        $periodo = $this->crearPeriodo();
        $materia = $this->crearMateria();
        $grupo = $this->crearGrupo($periodo);
        $curso = $this->crearCurso($grupo, $materia, $docente);
        $this->crearInscripcion($estudiante, $curso);

        Storage::disk('local')->put("student-documents/{$estudiante->id}/acta.pdf", '%PDF-1.4 demo');
        Storage::disk('local')->put("student-documents/{$otroEstudiante->id}/acta.pdf", '%PDF-1.4 demo');

        $requisito = DocumentRequirement::query()->where('nombre', 'Acta de nacimiento')->firstOrFail();

        $documento = StudentDocument::create([
            'student_id' => $estudiante->id,
            'document_requirement_id' => $requisito->id,
            'nombre_original' => 'acta.pdf',
            'ruta' => "student-documents/{$estudiante->id}/acta.pdf",
            'mime' => 'application/pdf',
            'tamano_bytes' => 100,
            'estatus' => 'entregado',
        ]);

        $this->actingAs($propietario)
            ->get(route('documents.download', $documento))
            ->assertOk();

        $this->actingAs($docente)
            ->get(route('documents.view', $documento))
            ->assertOk();

        $this->actingAs($docenteAjeno)
            ->get(route('documents.view', $documento))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('documents.download', $documento))
            ->assertOk();

        $this->actingAs($intruso)
            ->get(route('documents.download', $documento))
            ->assertForbidden();

        $this->actingAs($intruso)
            ->get(route('documents.view', $documento))
            ->assertForbidden();
    }

    public function test_valida_mime_y_tamano_maximo_al_subir_documentos(): void
    {
        Storage::fake('local');

        $admin = $this->crearUsuario('admin');
        $estudiante = $this->crearEstudiante();
        $requisito = DocumentRequirement::query()->where('nombre', 'Acta de nacimiento')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('documents.store', $estudiante), [
                'document_requirement_id' => $requisito->id,
                'archivo' => UploadedFile::fake()->create('acta.exe', 100, 'application/x-msdownload'),
            ])
            ->assertSessionHasErrors('archivo');

        $this->actingAs($admin)
            ->post(route('documents.store', $estudiante), [
                'document_requirement_id' => $requisito->id,
                'archivo' => UploadedFile::fake()->create('acta.pdf', 4000, 'application/pdf'),
            ])
            ->assertSessionHasErrors('archivo');

        $this->assertSame(0, StudentDocument::count());
    }

    public function test_sube_documento_valido_al_disco_privado(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $admin = $this->crearUsuario('admin');
        $estudiante = $this->crearEstudiante();
        $requisito = DocumentRequirement::query()->where('nombre', 'Identificación oficial')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('documents.store', $estudiante), [
                'document_requirement_id' => $requisito->id,
                'archivo' => UploadedFile::fake()->create('ine.pdf', 200, 'application/pdf'),
            ])
            ->assertRedirect();

        $documento = StudentDocument::query()->firstOrFail();

        $this->assertSame($estudiante->id, $documento->student_id);
        $this->assertSame($requisito->id, $documento->document_requirement_id);
        $this->assertSame('entregado', $documento->estatus);
        $this->assertSame('application/pdf', $documento->mime);
        $this->assertStringStartsWith("student-documents/{$estudiante->id}/", $documento->ruta);
        Storage::disk('local')->assertExists($documento->ruta);
        Storage::disk('public')->assertMissing($documento->ruta);
    }
}
