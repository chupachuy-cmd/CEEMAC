<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['school_period_id', 'nombre', 'capacidad'])]
class Group extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'capacidad' => 'integer',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(SchoolPeriod::class, 'school_period_id');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'enrollments')
            ->withPivot(['estatus', 'promedio'])
            ->withTimestamps();
    }
}
