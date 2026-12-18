<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $subject = $this->route('subject');

        return [
            'clave' => [
                'required',
                'string',
                'max:20',
                Rule::unique('subjects', 'clave')->ignore($subject?->id),
            ],
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'creditos' => ['required', 'integer', 'between:0,20'],
            'activo' => ['sometimes', 'boolean'],
        ];
    }
}
