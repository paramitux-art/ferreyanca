<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AgregarSaldoPendienteACuentasPorPagar extends Migration
{
    public function up()
    {
        Schema::table('cuentas_por_pagar', function (Blueprint $table) {
            $table->decimal('saldo_pendiente', 10, 2)->after('proveedor_id');
        });
    }

    public function down()
    {
        Schema::table('cuentas_por_pagar', function (Blueprint $table) {
            $table->dropColumn('saldo_pendiente');
        });
    }
}