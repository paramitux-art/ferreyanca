<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropAbonosCuentasPorPagarTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('abonos_cuentas_por_pagar');
    }

    public function down()
    {
        Schema::create('abonos_cuentas_por_pagar', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cuentas_por_pagar_id');
            $table->date('fecha_abono');
            $table->decimal('monto_abono', 10, 2);
            $table->timestamps();

            $table->foreign('cuentas_por_pagar_id')->references('id')->on('cuentas_por_pagar')->onDelete('cascade');
        });
    }
}
