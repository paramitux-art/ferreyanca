<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModificarEgresosTable extends Migration
{
    public function up()
    {
        Schema::table('egresos', function (Blueprint $table) {
            $table->foreignId('compra_id')->nullable()->constrained('compras')->after('monto')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('egresos', function (Blueprint $table) {
            $table->dropForeign(['egresos_compra_id_foreign']);
            $table->dropColumn('compra_id');
        });
    }
}