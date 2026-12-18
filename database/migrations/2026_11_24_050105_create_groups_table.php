<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_period_id')->constrained()->cascadeOnDelete();
            $table->string('nombre', 50);
            $table->unsignedSmallInteger('capacidad')->nullable();
            $table->timestamps();

            $table->unique(['school_period_id', 'nombre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
