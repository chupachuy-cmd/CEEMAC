<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubjectRequest;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(): View
    {
        return view('subjects.index', [
            'subjects' => Subject::query()->orderBy('nombre')->get(),
        ]);
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['activo'] = $request->boolean('activo');

        Subject::create($data);

        return back()->with('status', 'Materia creada.');
    }

    public function edit(Subject $subject): View
    {
        return view('subjects.edit', ['subject' => $subject]);
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse
    {
        $data = $request->validated();
        $data['activo'] = $request->boolean('activo');

        $subject->update($data);

        return redirect()->route('subjects.index')->with('status', 'Materia actualizada.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        if ($subject->courses()->exists()) {
            return back()->withErrors(['materia' => 'No se puede eliminar una materia con cursos asociados.']);
        }

        $subject->delete();

        return redirect()->route('subjects.index')->with('status', 'Materia eliminada.');
    }
}
