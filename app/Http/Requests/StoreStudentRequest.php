<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Student::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'nombres' => ['required', 'string', 'max:120'],
            'apellidos' => ['required', 'string', 'max:120'],
            'fecha_nacimiento' => ['required', 'date', 'after:1900-01-01', 'before:today'],
            'curp' => ['nullable', 'string', 'size:18', 'alpha_num', 'unique:students,curp'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'tutor_nombre' => ['required', 'string', 'max:150'],
            'tutor_telefono' => ['required', 'string', 'max:30'],
            'tutor_email' => ['nullable', 'email', 'max:150'],
            'tutor_parentesco' => ['nullable', 'string', 'max:50'],
            'estatus' => ['required', Rule::in(Student::ESTATUS)],
            'user_id' => ['nullable', 'integer', 'exists:users,id', 'unique:students,user_id'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.required' => 'Los nombres del alumno son obligatorios.',
            'apellidos.required' => 'Los apellidos del alumno son obligatorios.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'curp.size' => 'La CURP debe tener exactamente 18 caracteres.',
            'curp.unique' => 'Ya existe un alumno registrado con esa CURP.',
            'tutor_nombre.required' => 'El nombre del tutor es obligatorio.',
            'tutor_telefono.required' => 'El teléfono del tutor es obligatorio.',
        ];
    }
}
