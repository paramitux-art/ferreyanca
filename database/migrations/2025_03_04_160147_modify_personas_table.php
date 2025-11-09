<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            // Eliminar llave foránea y columna documento_id
            $table->dropForeign(['documento_id']);
            $table->dropColumn('documento_id');
        });

        Schema::table('personas', function (Blueprint $table) {
            // Crear nueva llave foránea documento_id después de estado
            $table->foreignId('documento_id')->after('estado')->constrained('documentos')->onDelete('cascade');
        });

        Schema::table('personas', function (Blueprint $table) {
            // Crear el campo numero_documento después de documento_id
            $table->string('numero_documento', 20)->after('documento_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            // Revertir los cambios (opcional)
            $table->dropColumn('numero_documento');
            $table->dropForeign(['documento_id']);
            $table->dropColumn('documento_id');
            $table->foreignId('documento_id')->unique()->constrained('documentos')->onDelete('cascade');
        });
    }
};