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
        $table->string('detalle')->nullable()->after('tipo');
    });
}

public function down()
{
    Schema::table('movimientos_bancarios', function (Blueprint $table) {
        $table->dropColumn('detalle');
    });
}

};
