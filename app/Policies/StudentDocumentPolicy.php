<?php

namespace App\Policies;

use App\Models\StudentDocument;
use App\Models\User;

class StudentDocumentPolicy
{
    public function view(User $user, StudentDocument $document): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($document->student === null) {
            return false;
        }

        if ((int) $document->student->user_id === (int) $user->id) {
            return true;
        }

        return $user->hasRole('docente') && $document->student->esAlumnoDeDocente($user);
    }

    public function download(User $user, StudentDocument $document): bool
    {
        return $this->view($user, $document);
    }

    public function validate(User $user, StudentDocument $document): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, StudentDocument $document): bool
    {
        return $user->isAdmin();
    }
}
