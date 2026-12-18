<?php

namespace Tests\Feature;

use App\Models\DocumentRequirement;
use App\Models\StudentDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Concerns\CreatesAcademicData;
use Tests\TestCase;

class DocumentRequirementTest extends TestCase
{
    use CreatesAcademicData, RefreshDatabase;

    public function test_el_admin_gestiona_documentos_requeridos_y_otros_roles_no(): void
    {
        $admin = $this->crearUsuario('admin');
        $alumno = $this->crearUsuario('alumno');
        $docente = $this->crearUsuario('docente');

        $this->actingAs($admin)
            ->get(route('document-requirements.index'))
            ->assertOk()
            ->assertSee('Acta de nacimiento');

        $this->actingAs($admin)
            ->post(route('document-requirements.store'), [
                'nombre' => 'Carta de buena conducta',
                'descripcion' => 'Emitida por la escuela de procedencia.',
                'obligatorio' => '1',
                'activo' => '1',
            ])
            ->assertRedirect();

        $requisito = DocumentRequirement::query()->where('nombre', 'Carta de buena conducta')->firstOrFail();
        $this->assertTrue($requisito->obligatorio);
        $this->assertTrue($requisito->activo);

        $this->actingAs($admin)
            ->put(route('document-requirements.update', $requisito), [
                'nombre' => 'Carta de conducta',
                'descripcion' => 'Actualizada.',
            ])
            ->assertRedirect(route('document-requirements.index'));

        $requisito->refresh();
        $this->assertSame('Carta de conducta', $requisito->nombre);
        $this->assertFalse($requisito->obligatorio);
        $this->assertFalse($requisito->activo);

        $this->actingAs($admin)
            ->delete(route('document-requirements.destroy', $requisito))
            ->assertRedirect(route('document-requirements.index'));

        $this->assertDatabaseMissing('document_requirements', ['id' => $requisito->id]);

        $this->actingAs($alumno)
            ->get(route('document-requirements.index'))
            ->assertForbidden();

        $this->actingAs($docente)
            ->post(route('document-requirements.store'), ['nombre' => 'Otro'])
            ->assertForbidden();
    }

    public function test_el_alumno_ve_solo_requisitos_activos_en_su_checklist(): void
    {
        $alumno = $this->crearUsuario('alumno');
        $estudiante = $this->crearEstudiante(['user_id' => $alumno->id]);

        $activo = DocumentRequirement::query()->where('nombre', 'Acta de nacimiento')->firstOrFail();
        $inactivo = DocumentRequirement::create([
            'nombre' => 'Documento desactivado',
            'obligatorio' => true,
            'activo' => false,
        ]);

        $this->actingAs($alumno)
            ->get(route('students.show', $estudiante))
            ->assertOk()
            ->assertSee($activo->nombre)
            ->assertDontSee($inactivo->nombre)
            ->assertSee('data-dropzone', false)
            ->assertSee('data-upload-form', false)
            ->assertSee('aria-live="polite"', false);
    }

    public function test_el_alumno_sube_y_reemplaza_su_documento_requerido(): void
    {
        Storage::fake('local');

        $alumno = $this->crearUsuario('alumno');
        $estudiante = $this->crearEstudiante(['user_id' => $alumno->id]);
        $requisito = DocumentRequirement::query()->where('nombre', 'Acta de nacimiento')->firstOrFail();

        $this->actingAs($alumno)
            ->post(route('documents.store', $estudiante), [
                'document_requirement_id' => $requisito->id,
                'archivo' => UploadedFile::fake()->create('acta-v1.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $documento = StudentDocument::query()->firstOrFail();
        $primerRuta = $documento->ruta;

        $this->assertSame($requisito->id, $documento->document_requirement_id);
        $this->assertSame('entregado', $documento->estatus);
        Storage::disk('local')->assertExists($primerRuta);

        $documento->update([
            'estatus' => 'validado',
            'validado_por' => $this->crearUsuario('admin')->id,
            'validado_at' => now(),
        ]);

        $this->actingAs($alumno)
            ->post(route('documents.store', $estudiante), [
                'document_requirement_id' => $requisito->id,
                'archivo' => UploadedFile::fake()->create('acta-v2.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect();

        $this->assertSame(1, StudentDocument::query()->count());

        $documento->refresh();
        $this->assertNotSame($primerRuta, $documento->ruta);
        $this->assertSame('acta-v2.pdf', $documento->nombre_original);
        $this->assertSame('entregado', $documento->estatus);
        $this->assertNull($documento->validado_por);
        $this->assertNull($documento->validado_at);
        Storage::disk('local')->assertMissing($primerRuta);
        Storage::disk('local')->assertExists($documento->ruta);
    }

    public function test_no_permite_subir_a_un_requisito_inactivo(): void
    {
        Storage::fake('local');

        $alumno = $this->crearUsuario('alumno');
        $estudiante = $this->crearEstudiante(['user_id' => $alumno->id]);
        $inactivo = DocumentRequirement::create([
            'nombre' => 'Inactivo',
            'obligatorio' => false,
            'activo' => false,
        ]);

        $this->actingAs($alumno)
            ->post(route('documents.store', $estudiante), [
                'document_requirement_id' => $inactivo->id,
                'archivo' => UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('document_requirement_id');

        $this->assertSame(0, StudentDocument::count());
    }

    public function test_no_elimina_requisito_con_documentos_y_se_puede_desactivar(): void
    {
        $admin = $this->crearUsuario('admin');
        $estudiante = $this->crearEstudiante();
        $requisito = DocumentRequirement::query()->where('nombre', 'Acta de nacimiento')->firstOrFail();

        StudentDocument::create([
            'student_id' => $estudiante->id,
            'document_requirement_id' => $requisito->id,
            'nombre_original' => 'acta.pdf',
            'ruta' => "student-documents/{$estudiante->id}/acta.pdf",
            'mime' => 'application/pdf',
            'tamano_bytes' => 100,
            'estatus' => 'entregado',
        ]);

        $this->actingAs($admin)
            ->delete(route('document-requirements.destroy', $requisito))
            ->assertSessionHasErrors('documento');

        $this->assertDatabaseHas('document_requirements', ['id' => $requisito->id]);

        $this->actingAs($admin)
            ->put(route('document-requirements.update', $requisito), [
                'nombre' => $requisito->nombre,
                'descripcion' => $requisito->descripcion,
            ])
            ->assertRedirect(route('document-requirements.index'));

        $this->assertFalse($requisito->fresh()->activo);
    }
}
