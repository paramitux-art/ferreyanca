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
        Schema::table('ingresos', function (Blueprint $table) {
            $table->string('concepto')->default('Sin concepto')->change(); // Agrega un valor por defecto
        });
    }

    public function down()
    {
        Schema::table('ingresos', function (Blueprint $table) {
            $table->string('concepto')->change(); // Revierte el cambio
        });
    }
};
