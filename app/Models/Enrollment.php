<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['student_id', 'course_id', 'estatus', 'promedio'])]
class Enrollment extends Model
{
    use HasFactory;

    public const MIN_APROBATORIO = 6.0;

    protected function casts(): array
    {
        return [
            'promedio' => 'float',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function getAprobadoAttribute(): bool
    {
        return $this->promedio !== null && (float) $this->promedio >= self::MIN_APROBATORIO;
    }

    /**
     * Recalcula el promedio ponderado a partir de las calificaciones capturadas.
     * Si existe una calificación final, esta prevalece sobre los parciales.
     */
    public function recalcularPromedio(): ?float
    {
        $this->loadMissing('grades');

        $final = $this->grades->firstWhere('tipo', 'final');
        $parciales = $this->grades->where('tipo', 'parcial');

        if ($final !== null) {
            $promedio = (float) $final->calificacion;
        } elseif ($parciales->isNotEmpty()) {
            $pesoTotal = (float) $parciales->sum('ponderacion');

            $promedio = $pesoTotal > 0
                ? (float) $parciales->sum(fn (Grade $grade) => (float) $grade->calificacion * (float) $grade->ponderacion) / $pesoTotal
                : (float) $parciales->avg('calificacion');
        } else {
            $promedio = null;
        }

        $this->promedio = $promedio === null ? null : round($promedio, 2);

        if ($this->promedio !== null && $this->estatus !== 'baja') {
            $this->estatus = $this->promedio >= self::MIN_APROBATORIO ? 'acreditado' : 'no_acreditado';
        }

        $this->save();

        return $this->promedio;
    }
}
