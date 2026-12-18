<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'docente']);
    }

    public function view(User $user, Student $student): bool
    {
        return $this->esPropietario($user, $student) || $this->docenteDelAlumno($user, $student);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Student $student): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Student $student): bool
    {
        return $user->isAdmin();
    }

    public function viewKardex(User $user, Student $student): bool
    {
        return $this->esPropietario($user, $student) || $this->docenteDelAlumno($user, $student);
    }

    public function manageDocuments(User $user, Student $student): bool
    {
        return $user->isAdmin() || $this->esPropietario($user, $student);
    }

    private function esPropietario(User $user, Student $student): bool
    {
        return $student->user_id !== null && (int) $student->user_id === (int) $user->id;
    }

    private function docenteDelAlumno(User $user, Student $student): bool
    {
        return $user->hasRole('docente') && $student->esAlumnoDeDocente($user);
    }
}
