<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnrollmentRequest;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;

class EnrollmentController extends Controller
{
    public function store(EnrollmentRequest $request, Course $course): RedirectResponse
    {
        Enrollment::query()->firstOrCreate(
            [
                'student_id' => $request->integer('student_id'),
                'course_id' => $course->id,
            ],
            ['estatus' => 'inscrito'],
        );

        return back()->with('status', 'Alumno inscrito en el curso.');
    }

    public function destroy(Course $course, Enrollment $enrollment): RedirectResponse
    {
        $this->authorize('manageGrades', $course);

        abort_unless((int) $enrollment->course_id === (int) $course->id, 404);

        $enrollment->delete();

        return back()->with('status', 'Inscripción eliminada.');
    }
}
