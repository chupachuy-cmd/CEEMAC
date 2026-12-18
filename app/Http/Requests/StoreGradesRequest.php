<?php

namespace App\Http\Requests;

use App\Models\Enrollment;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StoreGradesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manageGrades', $this->route('course')) ?? false;
    }

    public function rules(): array
    {
        return [
            'grades' => ['required', 'array', 'min:1'],
            'grades.*' => ['array'],
            'grades.*.p1' => ['nullable', 'numeric', 'between:0,10'],
            'grades.*.p2' => ['nullable', 'numeric', 'between:0,10'],
            'grades.*.p3' => ['nullable', 'numeric', 'between:0,10'],
            'grades.*.final' => ['nullable', 'numeric', 'between:0,10'],
        ];
    }

    public function messages(): array
    {
        return [
            'grades.required' => 'No se recibieron calificaciones para guardar.',
            'grades.*.p1.between' => 'La calificación del parcial 1 debe estar entre 0 y 10.',
            'grades.*.p2.between' => 'La calificación del parcial 2 debe estar entre 0 y 10.',
            'grades.*.p3.between' => 'La calificación del parcial 3 debe estar entre 0 y 10.',
            'grades.*.final.between' => 'La calificación final debe estar entre 0 y 10.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $course = $this->route('course');
                $grades = (array) $this->input('grades', []);

                $ids = collect(array_keys($grades))
                    ->map(fn ($id) => (int) $id)
                    ->filter(fn (int $id) => $id > 0)
                    ->unique();

                if ($ids->isEmpty()) {
                    return;
                }

                $validos = Enrollment::query()
                    ->where('course_id', $course->id)
                    ->whereIn('id', $ids)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id);

                if ($validos->count() !== $ids->count()) {
                    $validator->errors()->add('grades', 'Una o más inscripciones no pertenecen al curso seleccionado.');
                }

                $alguna = collect($grades)->contains(
                    fn (array $slots) => collect(['p1', 'p2', 'p3', 'final'])
                        ->contains(fn (string $campo) => ($slots[$campo] ?? null) !== null && $slots[$campo] !== '')
                );

                if (! $alguna) {
                    $validator->errors()->add('grades', 'Captura al menos una calificación.');
                }
            },
        ];
    }
}
