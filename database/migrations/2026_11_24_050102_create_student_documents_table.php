<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->enum('tipo', ['acta_nacimiento', 'identificacion', 'certificado', 'otro']);
            $table->string('nombre_original');
            $table->string('ruta', 500);
            $table->string('mime', 100);
            $table->unsignedBigInteger('tamano_bytes');
            $table->enum('estatus', ['pendiente', 'entregado', 'validado'])->default('entregado');
            $table->foreignId('validado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validado_at')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['student_id', 'tipo']);
            $table->index(['student_id', 'estatus']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_documents');
    }
};
