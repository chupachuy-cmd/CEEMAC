<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGradesRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(Course $course): View
    {
        $this->authorize('view', $course);

        $course->load(['subject', 'group.period', 'teacher']);

        $enrollments = $course->enrollments()
            ->with(['student', 'grades'])
            ->get()
            ->sortBy(fn (Enrollment $enrollment) => $enrollment->student->apellidos.' '.$enrollment->student->nombres)
            ->values();

        $alumnosDisponibles = Student::query()
            ->whereNotIn('id', $enrollments->pluck('student_id'))
            ->orderBy('apellidos')
            ->get();

        return view('grades.index', [
            'course' => $course,
            'enrollments' => $enrollments,
            'alumnosDisponibles' => $alumnosDisponibles,
        ]);
    }

    public function store(StoreGradesRequest $request, Course $course): RedirectResponse
    {
        $grades = $request->validated('grades');

        DB::transaction(function () use ($course, $grades): void {
            $enrollments = $course->enrollments()->get()->keyBy('id');

            foreach ($grades as $enrollmentId => $slots) {
                $enrollment = $enrollments->get((int) $enrollmentId);

                if ($enrollment === null) {
                    continue;
                }

                foreach (['p1' => 1, 'p2' => 2, 'p3' => 3] as $campo => $numero) {
                    $this->guardarOlimpiar($enrollment, 'parcial', $numero, $slots[$campo] ?? null);
                }

                $this->guardarOlimpiar($enrollment, 'final', 0, $slots['final'] ?? null);

                $enrollment->unsetRelation('grades');
                $enrollment->recalcularPromedio();
            }
        });

        return back()->with('status', 'Calificaciones guardadas y promedios recalculados.');
    }

    private function guardarOlimpiar(Enrollment $enrollment, string $tipo, int $parcial, mixed $valor): void
    {
        if ($valor === null || $valor === '') {
            $enrollment->grades()
                ->where('tipo', $tipo)
                ->where('parcial', $parcial)
                ->delete();

            return;
        }

        $enrollment->grades()->updateOrCreate(
            ['tipo' => $tipo, 'parcial' => $parcial],
            [
                'calificacion' => $valor,
                'ponderacion' => 100,
                'registrado_por' => Auth::id(),
            ],
        );
    }
}
