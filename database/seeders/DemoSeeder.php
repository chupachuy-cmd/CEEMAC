<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\DocumentRequirement;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\Group;
use App\Models\SchoolPeriod;
use App\Models\Student;
use App\Models\StudentDocument;
use App\Models\Subject;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $docente = User::query()->where('email', 'docente@ceemac.mx')->firstOrFail();

        $period = SchoolPeriod::query()->firstOrCreate(
            ['codigo' => '2026-A'],
            [
                'nombre' => 'Ciclo 2026-A',
                'fecha_inicio' => '2026-01-12',
                'fecha_fin' => '2026-06-30',
                'activo' => true,
            ],
        );

        $subjectsData = [
            ['clave' => 'MAT-01', 'nombre' => 'Matemáticas', 'creditos' => 8],
            ['clave' => 'ESP-01', 'nombre' => 'Español', 'creditos' => 6],
            ['clave' => 'CIE-01', 'nombre' => 'Ciencias Naturales', 'creditos' => 7],
            ['clave' => 'HIS-01', 'nombre' => 'Historia', 'creditos' => 5],
        ];

        $subjects = collect($subjectsData)->map(fn (array $data) => Subject::query()->firstOrCreate(
            ['clave' => $data['clave']],
            ['nombre' => $data['nombre'], 'creditos' => $data['creditos'], 'activo' => true],
        ));

        $group = Group::query()->firstOrCreate(
            ['school_period_id' => $period->id, 'nombre' => 'A'],
            ['capacidad' => 30],
        );

        $courses = $subjects->map(fn (Subject $subject) => Course::query()->firstOrCreate(
            ['group_id' => $group->id, 'subject_id' => $subject->id],
            ['teacher_id' => $docente->id],
        ));

        $studentsData = [
            ['nombres' => 'María Fernanda', 'apellidos' => 'López Ramírez', 'curp' => 'AAML060101HDFRRA01', 'email' => 'maria.lopez@ceemac.mx'],
            ['nombres' => 'José Antonio', 'apellidos' => 'Hernández Cruz', 'curp' => 'HECJ070215HDFRRS02', 'email' => 'jose.hernandez@ceemac.mx'],
            ['nombres' => 'Ana Sofía', 'apellidos' => 'García Torres', 'curp' => 'GATA080320MDFRRR03', 'email' => 'ana.garcia@ceemac.mx'],
        ];

        $calificaciones = [
            [[9.0, 8.5, 9.5], [8.0, 8.5, 9.0], [9.5, 9.0, 10.0], [8.5, 9.0, 9.5]],
            [[5.0, 6.0, 5.5], [7.0, 7.5, 8.0], [6.0, 6.5, 7.0], [8.0, 7.5, 8.5]],
            [[10.0, 9.5, 10.0], [9.0, 9.5, 9.0], [8.5, 8.0, 8.5], [9.0, 9.5, 9.0]],
        ];

        foreach ($studentsData as $index => $data) {
            $user = User::query()->firstOrCreate(
                ['email' => $data['email']],
                ['name' => "{$data['nombres']} {$data['apellidos']}", 'password' => 'Alumno1234!'],
            );
            $user->assignRole('alumno');

            $student = Student::query()->firstOrCreate(
                ['curp' => $data['curp']],
                [
                    'user_id' => $user->id,
                    'nombres' => $data['nombres'],
                    'apellidos' => $data['apellidos'],
                    'fecha_nacimiento' => '2006-01-01',
                    'telefono' => '555-100-2000',
                    'email' => $data['email'],
                    'direccion' => 'Av. Reforma 100, CDMX',
                    'tutor_nombre' => 'Tutor de '.$data['nombres'],
                    'tutor_telefono' => '555-300-4000',
                    'tutor_email' => 'tutor'.$index.'@ceemac.mx',
                    'tutor_parentesco' => 'Madre/Padre',
                    'estatus' => 'activo',
                ],
            );

            if ($index === 0) {
                $this->crearDocumentoDemo($student);
            }

            foreach ($courses as $courseIndex => $course) {
                $enrollment = Enrollment::query()->firstOrCreate(
                    ['student_id' => $student->id, 'course_id' => $course->id],
                    ['estatus' => 'inscrito'],
                );

                foreach ($calificaciones[$index][$courseIndex] as $parcial => $valor) {
                    Grade::query()->updateOrCreate(
                        [
                            'enrollment_id' => $enrollment->id,
                            'tipo' => 'parcial',
                            'parcial' => $parcial + 1,
                        ],
                        [
                            'calificacion' => $valor,
                            'ponderacion' => 100,
                            'registrado_por' => $docente->id,
                        ],
                    );
                }

                $enrollment->load('grades');
                $enrollment->recalcularPromedio();
            }
        }
    }

    private function crearDocumentoDemo(Student $student): void
    {
        $ruta = "student-documents/{$student->id}/acta-demo.pdf";

        if (! Storage::disk('local')->exists($ruta)) {
            $pdf = Pdf::loadHtml(
                '<h1>Acta de nacimiento (documento de demostración)</h1>'
                .'<p>Alumno: '.e($student->nombreCompleto()).'</p>'
            )->output();

            Storage::disk('local')->put($ruta, $pdf);
        }

        $requisito = DocumentRequirement::query()->firstOrCreate(
            ['nombre' => 'Acta de nacimiento'],
            [
                'descripcion' => 'Copia legible del acta de nacimiento del alumno.',
                'obligatorio' => true,
                'activo' => true,
            ],
        );

        StudentDocument::query()->firstOrCreate(
            ['student_id' => $student->id, 'document_requirement_id' => $requisito->id],
            [
                'nombre_original' => 'acta-demo.pdf',
                'ruta' => $ruta,
                'mime' => 'application/pdf',
                'tamano_bytes' => Storage::disk('local')->size($ruta),
                'estatus' => 'validado',
                'validado_por' => User::query()->where('email', 'admin@ceemac.mx')->value('id'),
                'validado_at' => now(),
            ],
        );
    }
}
