<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\DocumentRequirement;
use App\Models\Student;
use App\Models\User;
use App\Services\StudentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Student::class);

        $query = Student::query()
            ->buscar($request->query('q'))
            ->withCount('documents');

        if ($request->user()->hasRole('docente') && ! $request->user()->isAdmin()) {
            $query->delDocente($request->user()->id);
        }

        $students = $query
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(15)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'q' => (string) $request->query('q'),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Student::class);

        return view('students.create', [
            'student' => new Student,
            'users' => User::query()->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function store(StoreStudentRequest $request, StudentService $service): RedirectResponse
    {
        $student = $service->create($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('status', "Alumno registrado con matrícula {$student->matricula}.");
    }

    public function show(Student $student): View
    {
        $this->authorize('view', $student);

        $student->load([
            'user',
            'documents.requirement',
            'documents.validador',
            'enrollments.course.subject',
            'enrollments.course.group.period',
        ]);

        return view('students.show', [
            'student' => $student,
            'promedio' => $student->promedioGeneral(),
            'requirements' => DocumentRequirement::query()->activos()->orderBy('nombre')->get(),
            'documentsPorRequisito' => $student->documents->keyBy('document_requirement_id'),
        ]);
    }

    public function edit(Student $student): View
    {
        $this->authorize('update', $student);

        return view('students.edit', [
            'student' => $student,
            'users' => User::query()->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student, StudentService $service): RedirectResponse
    {
        $service->update($student, $request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('status', 'Datos del alumno actualizados.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->authorize('delete', $student);

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('status', 'Alumno dado de baja correctamente.');
    }
}
