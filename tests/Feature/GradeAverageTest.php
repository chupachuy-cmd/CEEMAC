<?php

namespace Tests\Feature;

use App\Models\Grade;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesAcademicData;
use Tests\TestCase;

class GradeAverageTest extends TestCase
{
    use CreatesAcademicData, RefreshDatabase;

    public function test_calcula_promedio_ponderado_y_estatus_de_aprobacion(): void
    {
        $docente = $this->crearUsuario('docente');
        $estudiante = $this->crearEstudiante();
        $periodo = $this->crearPeriodo();
        $materia = $this->crearMateria(['creditos' => 8]);
        $grupo = $this->crearGrupo($periodo);
        $curso = $this->crearCurso($grupo, $materia, $docente);
        $inscripcion = $this->crearInscripcion($estudiante, $curso);

        foreach ([1 => [8.0, 20], 2 => [6.0, 30], 3 => [10.0, 50]] as $parcial => [$valor, $ponderacion]) {
            Grade::create([
                'enrollment_id' => $inscripcion->id,
                'tipo' => 'parcial',
                'parcial' => $parcial,
                'calificacion' => $valor,
                'ponderacion' => $ponderacion,
                'registrado_por' => $docente->id,
            ]);
        }

        $inscripcion->load('grades');
        $promedio = $inscripcion->recalcularPromedio();

        $this->assertSame(8.4, $promedio);
        $this->assertSame(8.4, $inscripcion->fresh()->promedio);
        $this->assertSame('acreditado', $inscripcion->fresh()->estatus);
        $this->assertTrue($inscripcion->fresh()->aprobado);
    }

    public function test_la_calificacion_final_prevalece_sobre_los_parciales(): void
    {
        $docente = $this->crearUsuario('docente');
        $estudiante = $this->crearEstudiante();
        $periodo = $this->crearPeriodo();
        $materia = $this->crearMateria();
        $grupo = $this->crearGrupo($periodo);
        $curso = $this->crearCurso($grupo, $materia, $docente);
        $inscripcion = $this->crearInscripcion($estudiante, $curso);

        Grade::create([
            'enrollment_id' => $inscripcion->id,
            'tipo' => 'parcial',
            'parcial' => 1,
            'calificacion' => 9.0,
            'ponderacion' => 100,
            'registrado_por' => $docente->id,
        ]);

        Grade::create([
            'enrollment_id' => $inscripcion->id,
            'tipo' => 'final',
            'parcial' => 0,
            'calificacion' => 5.0,
            'ponderacion' => 100,
            'registrado_por' => $docente->id,
        ]);

        $inscripcion->load('grades');
        $inscripcion->recalcularPromedio();

        $this->assertSame(5.0, $inscripcion->fresh()->promedio);
        $this->assertSame('no_acreditado', $inscripcion->fresh()->estatus);
        $this->assertFalse($inscripcion->fresh()->aprobado);
    }

    public function test_guarda_calificaciones_desde_el_controlador_y_recalcula(): void
    {
        $docente = $this->crearUsuario('docente');
        $estudiante = $this->crearEstudiante();
        $periodo = $this->crearPeriodo();
        $materia = $this->crearMateria();
        $grupo = $this->crearGrupo($periodo);
        $curso = $this->crearCurso($grupo, $materia, $docente);
        $inscripcion = $this->crearInscripcion($estudiante, $curso);

        $this->actingAs($docente)
            ->post(route('grades.store', $curso), [
                'grades' => [
                    $inscripcion->id => ['p1' => 7, 'p2' => 8, 'p3' => 9, 'final' => null],
                ],
            ])
            ->assertRedirect();

        $this->assertSame(8.0, $inscripcion->fresh()->promedio);
        $this->assertSame(3, $inscripcion->fresh()->grades()->count());
    }
}
