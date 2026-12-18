<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\Group;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('courses.index', [
            'courses' => Course::query()
                ->with(['group.period', 'subject', 'teacher'])
                ->withCount('enrollments')
                ->get(),
            'groups' => Group::query()->with('period')->orderBy('nombre')->get(),
            'subjects' => Subject::query()->orderBy('nombre')->get(),
            'teachers' => User::role('docente')->orderBy('name')->get(),
        ]);
    }

    public function store(CourseRequest $request): RedirectResponse
    {
        Course::create($request->validated());

        return back()->with('status', 'Curso creado.');
    }

    public function edit(Course $course): View
    {
        return view('courses.edit', [
            'course' => $course,
            'groups' => Group::query()->with('period')->orderBy('nombre')->get(),
            'subjects' => Subject::query()->orderBy('nombre')->get(),
            'teachers' => User::role('docente')->orderBy('name')->get(),
        ]);
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $course->update($request->validated());

        return redirect()->route('courses.index')->with('status', 'Curso actualizado.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('courses.index')->with('status', 'Curso eliminado.');
    }
}
