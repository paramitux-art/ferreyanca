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
        Schema::table('stock_movimientos', function (Blueprint $table) {
            $table->foreign('producto_id')->references('id')->on('productos');
            $table->foreign('tienda_id')->references('id')->on('tiendas');
        });
    }

    public function down()
    {
        Schema::table('stock_movimientos', function (Blueprint $table) {
            $table->dropForeign(['producto_id']);
            $table->dropForeign(['tienda_id']);
        });
    }
};
