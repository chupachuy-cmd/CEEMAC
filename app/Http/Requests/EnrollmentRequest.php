<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manageGrades', $this->route('course')) ?? false;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'integer', 'exists:students,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Selecciona un alumno para inscribir.',
            'student_id.exists' => 'El alumno seleccionado no existe.',
        ];
    }
}
