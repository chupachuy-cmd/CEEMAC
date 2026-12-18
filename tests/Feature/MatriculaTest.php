<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesAcademicData;
use Tests\TestCase;

class MatriculaTest extends TestCase
{
    use CreatesAcademicData, RefreshDatabase;

    public function test_genera_matriculas_secuenciales_con_formato_correcto(): void
    {
        $primero = $this->crearEstudiante(['nombres' => 'Primero']);
        $segundo = $this->crearEstudiante(['nombres' => 'Segundo']);

        $anio = now()->format('Y');

        $this->assertSame("IE-{$anio}-0001", $primero->matricula);
        $this->assertSame("IE-{$anio}-0002", $segundo->matricula);
        $this->assertMatchesRegularExpression('/^IE-\d{4}-\d{4}$/', $primero->matricula);
        $this->assertNotSame($primero->matricula, $segundo->matricula);
    }

    public function test_la_matricula_es_unica_en_base_de_datos(): void
    {
        $existente = $this->crearEstudiante();

        $this->expectException(QueryException::class);

        Student::create([
            'matricula' => $existente->matricula,
            'nombres' => 'Duplicado',
            'apellidos' => 'Prueba',
            'fecha_nacimiento' => '2006-01-01',
            'tutor_nombre' => 'Tutor',
            'tutor_telefono' => '555-000-0000',
            'estatus' => 'activo',
        ]);
    }
}
