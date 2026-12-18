<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'enrollment_id',
    'tipo',
    'parcial',
    'calificacion',
    'ponderacion',
    'registrado_por',
    'observaciones',
])]
class Grade extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'parcial' => 'integer',
            'calificacion' => 'float',
            'ponderacion' => 'float',
        ];
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function registradoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
