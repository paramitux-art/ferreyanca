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
            $table->unsignedBigInteger('tienda_id')->after('producto_id');
        });
    }

    public function down()
    {
        Schema::table('stock_movimientos', function (Blueprint $table) {
            $table->dropColumn('tienda_id');
        });
    }
};
