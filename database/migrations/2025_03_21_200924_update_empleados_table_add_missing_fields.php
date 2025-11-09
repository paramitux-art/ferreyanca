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
        Schema::table('empleados', function (Blueprint $table) {
            $table->string('cedula')->unique()->after('nombre')->nullable()->comment('Cédula o identificación única');
            $table->string('cargo')->after('cedula')->nullable()->comment('Puesto o rol');
            $table->renameColumn('salario', 'salario_base')->comment('Salario mensual base');
            $table->foreignId('tienda_id')->after('salario_base')->constrained()->comment('Tienda donde trabaja');
            $table->date('fecha_contratacion')->after('tienda_id')->nullable()->comment('Fecha de inicio');
            $table->string('estado')->default('activo')->after('fecha_contratacion')->comment('activo, inactivo');
        });
    }

    public function down()
    {
        Schema::table('empleados', function (Blueprint $table) {
            $table->dropForeign(['tienda_id']);
            $table->dropColumn(['cedula', 'cargo', 'tienda_id', 'fecha_contratacion', 'estado']);
            $table->renameColumn('salario_base', 'salario');
        });
    }
};
