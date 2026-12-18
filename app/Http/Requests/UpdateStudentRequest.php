<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('student')) ?? false;
    }

    public function rules(): array
    {
        /** @var Student $student */
        $student = $this->route('student');

        return [
            'nombres' => ['required', 'string', 'max:120'],
            'apellidos' => ['required', 'string', 'max:120'],
            'fecha_nacimiento' => ['required', 'date', 'after:1900-01-01', 'before:today'],
            'curp' => [
                'nullable',
                'string',
                'size:18',
                'alpha_num',
                Rule::unique('students', 'curp')->ignore($student->id),
            ],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'tutor_nombre' => ['required', 'string', 'max:150'],
            'tutor_telefono' => ['required', 'string', 'max:30'],
            'tutor_email' => ['nullable', 'email', 'max:150'],
            'tutor_parentesco' => ['nullable', 'string', 'max:50'],
            'estatus' => ['required', Rule::in(Student::ESTATUS)],
            'user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
                Rule::unique('students', 'user_id')->ignore($student->id),
            ],
        ];
    }
}
