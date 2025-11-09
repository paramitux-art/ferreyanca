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
    Schema::table('cuentas_bancarias', function (Blueprint $table) {
        $table->decimal('deposito_efectivo', 15, 2)->default(0);
        $table->decimal('ach', 15, 2)->default(0);
        $table->decimal('yapy', 15, 2)->default(0);
    });
}

public function down()
{
    Schema::table('cuentas_bancarias', function (Blueprint $table) {
        $table->dropColumn(['deposito_efectivo', 'ach', 'yapy']);
    });
}
};
