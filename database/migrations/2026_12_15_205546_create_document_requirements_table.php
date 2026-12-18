<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_requirements', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->boolean('obligatorio')->default(true);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        $now = now();

        DB::table('document_requirements')->insert([
            [
                'nombre' => 'Acta de nacimiento',
                'descripcion' => 'Copia legible del acta de nacimiento del alumno.',
                'obligatorio' => true,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre' => 'Identificación oficial',
                'descripcion' => 'Identificación oficial vigente del alumno o tutor.',
                'obligatorio' => true,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre' => 'Certificado',
                'descripcion' => 'Certificado de estudios previos.',
                'obligatorio' => false,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nombre' => 'Otro',
                'descripcion' => 'Documento adicional solicitado por Control Escolar.',
                'obligatorio' => false,
                'activo' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('document_requirements');
    }
};
