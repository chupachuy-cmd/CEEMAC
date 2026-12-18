<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\SchoolPeriod;
use App\Models\Student;
use App\Models\StudentDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAlumno() && ! $user->hasAnyRole(['admin', 'docente'])) {
            $student = $user->student;

            if ($student !== null) {
                return redirect()->route('history.show', $student);
            }

            return view('dashboard', ['sinExpediente' => true]);
        }

        $esDocente = $user->hasRole('docente') && ! $user->isAdmin();

        $estudiantes = function () use ($user, $esDocente) {
            $query = Student::query();

            return $esDocente ? $query->delDocente($user->id) : $query;
        };

        return view('dashboard', [
            'sinExpediente' => false,
            'totalAlumnos' => $estudiantes()->count(),
            'alumnosActivos' => $estudiantes()->where('estatus', 'activo')->count(),
            'documentosPendientes' => StudentDocument::query()
                ->where('estatus', '!=', 'validado')
                ->when($esDocente, fn ($query) => $query->whereHas(
                    'student',
                    fn ($student) => $student->delDocente($user->id),
                ))
                ->count(),
            'periodoActivo' => SchoolPeriod::query()->where('activo', true)->latest('fecha_inicio')->first(),
            'inscripciones' => Enrollment::query()
                ->when($esDocente, fn ($query) => $query->whereHas(
                    'student',
                    fn ($student) => $student->delDocente($user->id),
                ))
                ->count(),
            'alumnosRecientes' => $estudiantes()->latest()->limit(5)->get(),
            'cursosDocente' => $user->hasRole('docente')
                ? $user->courses()->with('subject', 'group.period')->get()
                : collect(),
        ]);
    }
}
