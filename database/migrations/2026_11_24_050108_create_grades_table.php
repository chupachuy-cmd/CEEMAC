<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->enum('tipo', ['parcial', 'final'])->default('parcial');
            $table->unsignedTinyInteger('parcial')->default(0);
            $table->decimal('calificacion', 4, 2);
            $table->decimal('ponderacion', 5, 2)->default(100);
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->string('observaciones')->nullable();
            $table->timestamps();

            $table->unique(['enrollment_id', 'tipo', 'parcial']);
            $table->index('enrollment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
