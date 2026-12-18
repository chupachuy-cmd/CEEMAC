<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('matricula', 20)->unique();
            $table->string('nombres', 120);
            $table->string('apellidos', 120);
            $table->date('fecha_nacimiento');
            $table->string('curp', 18)->nullable()->unique();
            $table->string('telefono', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('tutor_nombre', 150);
            $table->string('tutor_telefono', 30);
            $table->string('tutor_email', 150)->nullable();
            $table->string('tutor_parentesco', 50)->nullable();
            $table->enum('estatus', ['activo', 'inactivo', 'egresado'])->default('activo');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['apellidos', 'nombres']);
            $table->index('estatus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
