<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CrearTablaAbonosCuentasPorPagar extends Migration
{
    public function up()
    {
        Schema::create('abonos_cuentas_por_pagar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cuentas_por_pagar_id')->constrained('cuentas_por_pagar')->onDelete('cascade');
            $table->date('fecha_abono');
            $table->decimal('monto_abono', 10, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('abonos_cuentas_por_pagar');
    }
}