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
    Schema::create('cuentas_bancarias', function (Blueprint $table) {
        $table->id();
        $table->string('nombre_banco');
        $table->string('numero_cuenta');
        $table->string('tipo_cuenta')->default('Corriente');
        $table->decimal('saldo_actual', 12, 2)->default(0);
        $table->string('moneda')->default('USD');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuentas_bancarias');
    }
};
