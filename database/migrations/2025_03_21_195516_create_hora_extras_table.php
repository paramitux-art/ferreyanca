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
        Schema::create('horas_extras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained()->comment('Empleado que trabajó');
            $table->date('fecha')->comment('Fecha de las horas extras');
            $table->decimal('horas', 5, 2)->comment('Cantidad de horas extras');
            $table->decimal('tarifa_hora_extra', 10, 2)->comment('Tarifa por hora extra');
            $table->decimal('monto', 10, 2)->comment('Monto total por horas extras');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hora_extras');
    }
};
