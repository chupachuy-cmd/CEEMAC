<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesAcademicData;
use Tests\TestCase;

class DashboardScopeTest extends TestCase
{
    use CreatesAcademicData, RefreshDatabase;

    public function test_el_docente_solo_ve_alumnos_de_sus_cursos_en_el_panel(): void
    {
        $docente = $this->crearUsuario('docente');
        $otroDocente = $this->crearUsuario('docente');

        $periodo = $this->crearPeriodo();
        $grupo = $this->crearGrupo($periodo);
        $cursoPropio = $this->crearCurso($grupo, $this->crearMateria(), $docente);
        $cursoAjeno = $this->crearCurso($grupo, $this->crearMateria(), $otroDocente);

        $propio = $this->crearEstudiante(['nombres' => 'Propio', 'apellidos' => 'Alumno']);
        $ajeno = $this->crearEstudiante(['nombres' => 'Ajeno', 'apellidos' => 'Alumno']);
        $this->crearInscripcion($propio, $cursoPropio);
        $this->crearInscripcion($ajeno, $cursoAjeno);

        $this->actingAs($docente)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($propio->matricula)
            ->assertDontSee($ajeno->matricula);
    }
}
