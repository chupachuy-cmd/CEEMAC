<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ValidateStudentDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('validate', $this->route('document')) ?? false;
    }

    public function rules(): array
    {
        return [
            'estatus' => ['required', Rule::in(['pendiente', 'entregado', 'validado'])],
            'observaciones' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
