<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manageDocuments', $this->route('student')) ?? false;
    }

    public function rules(): array
    {
        return [
            'document_requirement_id' => [
                'required',
                'integer',
                Rule::exists('document_requirements', 'id')->where('activo', true),
            ],
            'archivo' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:3072'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'document_requirement_id.required' => 'Selecciona el documento requerido.',
            'document_requirement_id.exists' => 'El documento requerido no existe o no está activo.',
            'archivo.required' => 'Debes adjuntar un archivo.',
            'archivo.mimes' => 'Solo se permiten archivos PDF, JPG, JPEG o PNG.',
            'archivo.max' => 'El archivo no debe superar los 3 MB (3072 KB).',
        ];
    }
}
