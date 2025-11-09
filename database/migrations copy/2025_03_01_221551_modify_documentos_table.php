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
        Schema::table('documentos', function (Blueprint $table) {
            $table->string('tipo_documento', 30)->after('id');
            $table->string('numero_documento', 20)->after('tipo_documento');
            $table->dropColumn('nombre'); // Elimina la columna 'nombre' existente
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documentos', function (Blueprint $table) {
            $table->dropColumn(['tipo_documento', 'numero_documento']);
            $table->string('nombre'); // Restaura la columna 'nombre'
        });
    }
};
