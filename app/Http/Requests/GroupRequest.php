<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $group = $this->route('group');

        return [
            'school_period_id' => ['required', 'integer', 'exists:school_periods,id'],
            'nombre' => [
                'required',
                'string',
                'max:50',
                Rule::unique('groups', 'nombre')
                    ->where(fn ($query) => $query->where('school_period_id', $this->input('school_period_id')))
                    ->ignore($group?->id),
            ],
            'capacidad' => ['nullable', 'integer', 'between:1,999'],
        ];
    }
}
