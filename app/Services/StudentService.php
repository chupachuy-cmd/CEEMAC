<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class StudentService
{
    /**
     * Crea un estudiante generando su matrícula de forma segura. Si ocurre
     * una colisión con el índice único (caso extremo de concurrencia), se
     * reintenta la operación con una nueva secuencia.
     */
    public function create(array $data): Student
    {
        $maxIntentos = 5;

        for ($intento = 1; $intento <= $maxIntentos; $intento++) {
            try {
                return DB::transaction(fn (): Student => Student::create($data));
            } catch (QueryException $exception) {
                if ($intento === $maxIntentos || ! $this->esMatriculaDuplicada($exception)) {
                    throw $exception;
                }
            }
        }

        throw new RuntimeException('No fue posible generar una matrícula única.');
    }

    public function update(Student $student, array $data): Student
    {
        unset($data['matricula']);

        $student->fill($data);
        $student->save();

        return $student->refresh();
    }

    private function esMatriculaDuplicada(QueryException $exception): bool
    {
        $message = $exception->getMessage();

        return str_contains($message, 'students_matricula_unique')
            || (str_contains($message, 'Duplicate entry') && str_contains($message, 'matricula'));
    }
}
