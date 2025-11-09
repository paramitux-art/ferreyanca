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
    Schema::table('movimientos_bancarios', function (Blueprint $table) {
        $table->unsignedBigInteger('egreso_id')->nullable()->after('monto');
        $table->foreign('egreso_id')->references('id')->on('egresos')->onDelete('set null');
    });
}

public function down()
{
    Schema::table('movimientos_bancarios', function (Blueprint $table) {
        $table->dropForeign(['egreso_id']);
        $table->dropColumn('egreso_id');
    });
}

};
