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
        Schema::create('stock_ajustes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained(); // Relación con productos
            $table->integer('cantidad_ajustada'); // Positivo o negativo
            $table->string('motivo')->nullable(); // Razón del ajuste
            $table->foreignId('usuario_id')->nullable()->constrained('users'); // Quién hizo el ajuste
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_ajustes');
    }
};
