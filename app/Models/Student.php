<?php

namespace App\Models;

use App\Services\MatriculaGenerator;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'matricula',
    'nombres',
    'apellidos',
    'fecha_nacimiento',
    'curp',
    'telefono',
    'email',
    'direccion',
    'tutor_nombre',
    'tutor_telefono',
    'tutor_email',
    'tutor_parentesco',
    'estatus',
])]
class Student extends Model
{
    use HasFactory, SoftDeletes;

    public const ESTATUS = ['activo', 'inactivo', 'egresado'];

    protected static function booted(): void
    {
        static::creating(function (Student $student): void {
            if (blank($student->matricula)) {
                $student->matricula = app(MatriculaGenerator::class)->next();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot(['estatus', 'promedio'])
            ->withTimestamps();
    }

    public function scopeActivos($query)
    {
        return $query->where('estatus', 'activo');
    }

    public function scopeBuscar($query, ?string $termino)
    {
        $termino = trim((string) $termino);

        if ($termino === '') {
            return $query;
        }

        return $query->where(function ($query) use ($termino) {
            $query->where('matricula', 'like', "%{$termino}%")
                ->orWhere('nombres', 'like', "%{$termino}%")
                ->orWhere('apellidos', 'like', "%{$termino}%");
        });
    }

    public function nombreCompleto(): string
    {
        return trim("{$this->nombres} {$this->apellidos}");
    }

    public function estaValidado(int $documentRequirementId): bool
    {
        return $this->documents()
            ->where('document_requirement_id', $documentRequirementId)
            ->where('estatus', 'validado')
            ->exists();
    }

    public function scopeDelDocente($query, int $teacherId)
    {
        return $query->whereHas('enrollments.course', function ($query) use ($teacherId): void {
            $query->where('teacher_id', $teacherId);
        });
    }

    public function esAlumnoDeDocente(User $teacher): bool
    {
        return $this->enrollments()
            ->whereHas('course', function ($query) use ($teacher): void {
                $query->where('teacher_id', $teacher->id);
            })
            ->exists();
    }

    /**
     * Promedio general acumulado, ponderado por los créditos de cada materia.
     */
    public function promedioGeneral(): ?float
    {
        $enrollments = $this->relationLoaded('enrollments')
            ? $this->enrollments
            : $this->enrollments()->with('course.subject')->get();

        $acumulado = 0.0;
        $creditos = 0;

        foreach ($enrollments as $enrollment) {
            if ($enrollment->promedio === null) {
                continue;
            }

            $creditoMateria = (int) ($enrollment->course?->subject?->creditos ?? 0);
            $creditoMateria = $creditoMateria > 0 ? $creditoMateria : 1;

            $acumulado += (float) $enrollment->promedio * $creditoMateria;
            $creditos += $creditoMateria;
        }

        return $creditos > 0 ? round($acumulado / $creditos, 2) : null;
    }

    public function getPromedioGeneralAttribute(): ?float
    {
        return $this->promedioGeneral();
    }
}
