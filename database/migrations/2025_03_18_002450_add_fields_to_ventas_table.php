<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToVentasTable extends Migration
{
    public function up()
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->string('tipo_pago')->after('numero_comprobante'); // 'contado' o 'credito'
            $table->foreignId('tienda_id')->after('tipo_pago')->constrained('tiendas')->onDelete('restrict');
            $table->decimal('monto_pagado', 8, 2, true)->default(0)->after('total');
        });
    }

    public function down()
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn('tipo_pago');
            $table->dropForeign(['tienda_id']);
            $table->dropColumn('tienda_id');
            $table->dropColumn('monto_pagado');
        });
    }
}