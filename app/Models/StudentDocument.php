<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'student_id',
    'document_requirement_id',
    'nombre_original',
    'ruta',
    'mime',
    'tamano_bytes',
    'estatus',
    'validado_por',
    'validado_at',
    'observaciones',
])]
class StudentDocument extends Model
{
    use HasFactory, SoftDeletes;

    public const ESTATUS = ['pendiente', 'entregado', 'validado'];

    protected function casts(): array
    {
        return [
            'tamano_bytes' => 'integer',
            'validado_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(DocumentRequirement::class, 'document_requirement_id');
    }

    public function validador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validado_por');
    }

    public function getTamanoLegibleAttribute(): string
    {
        $bytes = (int) $this->tamano_bytes;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2).' KB';
        }

        return $bytes.' B';
    }

    public function getTipoLegibleAttribute(): string
    {
        return $this->requirement?->nombre ?? '—';
    }

    public function estaValidado(): bool
    {
        return $this->estatus === 'validado';
    }
}
