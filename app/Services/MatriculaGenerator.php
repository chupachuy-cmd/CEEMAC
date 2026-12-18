<?php

namespace App\Services;

use App\Models\MatriculaCounter;
use Illuminate\Support\Facades\DB;

class MatriculaGenerator
{
    /**
     * Genera una matrícula única con formato IE-{AÑO}-{SECUENCIA}.
     *
     * El contador por año se bloquea dentro de una transacción, por lo que
     * las peticiones concurrentes se serializan y nunca reciben el mismo
     * número de secuencia.
     */
    public function next(?int $year = null): string
    {
        $year ??= (int) now()->format('Y');

        return DB::transaction(function () use ($year): string {
            $counter = MatriculaCounter::query()
                ->where('year', $year)
                ->lockForUpdate()
                ->first();

            if ($counter === null) {
                MatriculaCounter::query()->insertOrIgnore([
                    'year' => $year,
                    'last_sequence' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $counter = MatriculaCounter::query()
                    ->where('year', $year)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $counter->last_sequence = (int) $counter->last_sequence + 1;
            $counter->save();

            return sprintf('IE-%d-%04d', $year, $counter->last_sequence);
        });
    }
}
