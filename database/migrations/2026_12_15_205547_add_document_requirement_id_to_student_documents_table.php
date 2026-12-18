<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const MAPA_TIPOS = [
        'acta_nacimiento' => 'Acta de nacimiento',
        'identificacion' => 'Identificación oficial',
        'certificado' => 'Certificado',
        'otro' => 'Otro',
    ];

    public function up(): void
    {
        Schema::table('student_documents', function (Blueprint $table) {
            $table->foreignId('document_requirement_id')
                ->nullable()
                ->after('student_id')
                ->constrained('document_requirements')
                ->restrictOnDelete();
        });

        $requisitos = DB::table('document_requirements')->pluck('id', 'nombre');

        foreach (self::MAPA_TIPOS as $tipo => $nombre) {
            if (isset($requisitos[$nombre])) {
                DB::table('student_documents')
                    ->where('tipo', $tipo)
                    ->update(['document_requirement_id' => $requisitos[$nombre]]);
            }
        }

        $respaldo = $requisitos['Otro'] ?? DB::table('document_requirements')->insertGetId([
            'nombre' => 'Otro',
            'descripcion' => 'Documento adicional solicitado por Control Escolar.',
            'obligatorio' => false,
            'activo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('student_documents')
            ->whereNull('document_requirement_id')
            ->update(['document_requirement_id' => $respaldo]);

        Schema::table('student_documents', function (Blueprint $table) {
            $table->dropIndex(['student_id', 'tipo']);
            $table->dropColumn('tipo');
        });

        Schema::table('student_documents', function (Blueprint $table) {
            $table->unsignedBigInteger('document_requirement_id')->nullable(false)->change();
            $table->unique(['student_id', 'document_requirement_id']);
        });
    }

    public function down(): void
    {
        Schema::table('student_documents', function (Blueprint $table) {
            $table->enum('tipo', array_keys(self::MAPA_TIPOS))->default('otro');
        });

        $requisitos = DB::table('document_requirements')->pluck('nombre', 'id');

        foreach (self::MAPA_TIPOS as $tipo => $nombre) {
            $ids = collect($requisitos)->filter(fn ($nombreRequisito) => $nombreRequisito === $nombre)->keys();

            if ($ids->isNotEmpty()) {
                DB::table('student_documents')
                    ->whereIn('document_requirement_id', $ids)
                    ->update(['tipo' => $tipo]);
            }
        }

        Schema::table('student_documents', function (Blueprint $table) {
            $table->dropUnique(['student_id', 'document_requirement_id']);
            $table->dropConstrainedForeignId('document_requirement_id');
            $table->index(['student_id', 'tipo']);
        });
    }
};
