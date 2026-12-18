<?php

namespace Tests\Feature\Concerns;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\SchoolPeriod;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

trait CreatesAcademicData
{
    protected function crearUsuario(string $rol, array $overrides = []): User
    {
        Role::findOrCreate($rol, 'web');

        $user = User::factory()->create($overrides);
        $user->assignRole($rol);

        return $user;
    }

    protected function crearEstudiante(array $overrides = []): Student
    {
        return Student::create(array_merge([
            'nombres' => 'Alumno',
            'apellidos' => 'Prueba',
            'fecha_nacimiento' => '2006-01-01',
            'tutor_nombre' => 'Tutor de Prueba',
            'tutor_telefono' => '555-000-0000',
            'estatus' => 'activo',
        ], $overrides));
    }

    protected function crearPeriodo(array $overrides = []): SchoolPeriod
    {
        $codigo = 'P-'.Str::upper(Str::random(6));

        return SchoolPeriod::create(array_merge([
            'codigo' => $codigo,
            'nombre' => 'Periodo '.$codigo,
            'fecha_inicio' => '2026-01-12',
            'fecha_fin' => '2026-06-30',
            'activo' => true,
        ], $overrides));
    }

    protected function crearMateria(array $overrides = []): Subject
    {
        $clave = 'S-'.Str::upper(Str::random(6));

        return Subject::create(array_merge([
            'clave' => $clave,
            'nombre' => 'Materia '.$clave,
            'creditos' => 8,
            'activo' => true,
        ], $overrides));
    }

    protected function crearGrupo(SchoolPeriod $period, array $overrides = []): Group
    {
        return Group::create(array_merge([
            'school_period_id' => $period->id,
            'nombre' => 'G-'.Str::upper(Str::random(5)),
            'capacidad' => 30,
        ], $overrides));
    }

    protected function crearCurso(Group $group, Subject $subject, ?User $teacher = null): Course
    {
        return Course::create([
            'group_id' => $group->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher?->id,
        ]);
    }

    protected function crearInscripcion(Student $student, Course $course): Enrollment
    {
        return Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'estatus' => 'inscrito',
        ]);
    }
}
