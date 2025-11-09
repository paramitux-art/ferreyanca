<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('nomina', function (Blueprint $table) {
            $table->renameColumn('fecha', 'fecha_fin');
            $table->date('fecha_inicio')->before('fecha_fin')->nullable()->comment('Inicio del período');
            $table->decimal('salario_base', 10, 2)->after('fecha_fin')->nullable()->comment('Salario base del período');
            $table->decimal('horas_extras', 10, 2)->default(0)->after('salario_base')->comment('Monto por horas extras');
            $table->renameColumn('monto', 'total_pagado')->comment('Total pagado');
            $table->foreignId('tienda_id')->after('total_pagado')->constrained()->comment('Tienda asociada');
            $table->foreignId('user_id')->nullable()->after('tienda_id')->constrained()->comment('Usuario que registró');
        });
    }

    public function down()
    {
        Schema::table('nomina', function (Blueprint $table) {
            $table->dropForeign(['tienda_id', 'user_id']);
            $table->dropColumn(['fecha_inicio', 'salario_base', 'horas_extras', 'tienda_id', 'user_id']);
            $table->renameColumn('total_pagado', 'monto');
            $table->renameColumn('fecha_fin', 'fecha');
        });
    }
};
