<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'docente']);
    }

    public function view(User $user, Course $course): bool
    {
        return $course->esDocente($user);
    }

    public function manageGrades(User $user, Course $course): bool
    {
        return $course->esDocente($user);
    }
}
