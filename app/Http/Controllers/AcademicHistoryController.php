<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AcademicHistoryController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAlumno() && ! $user->hasAnyRole(['admin', 'docente'])) {
            $student = $user->student;

            abort_if($student === null, 403, 'No tienes un expediente vinculado.');

            return redirect()->route('history.show', $student);
        }

        $this->authorize('viewAny', Student::class);

        $query = Student::query()->buscar($request->query('q'));

        if ($user->hasRole('docente') && ! $user->isAdmin()) {
            $query->delDocente($user->id);
        }

        $students = $query
            ->orderBy('apellidos')
            ->limit(25)
            ->get();

        return view('history.index', [
            'students' => $students,
            'q' => (string) $request->query('q'),
        ]);
    }

    public function show(Student $student): View
    {
        $this->authorize('viewKardex', $student);

        $student->load([
            'documents.requirement',
            'documents.validador',
            'enrollments.course.subject',
            'enrollments.course.group.period',
            'enrollments.grades',
        ]);

        return view('history.show', [
            'student' => $student,
            'promedio' => $student->promedioGeneral(),
        ]);
    }

    public function pdf(Student $student): Response
    {
        $this->authorize('viewKardex', $student);

        $student->load([
            'documents.requirement',
            'enrollments.course.subject',
            'enrollments.course.group.period',
            'enrollments.grades',
        ]);

        $pdf = Pdf::loadView('pdf.kardex', [
            'student' => $student,
            'promedio' => $student->promedioGeneral(),
        ])->setPaper('letter');

        return $pdf->download("kardex-{$student->matricula}.pdf");
    }
}
