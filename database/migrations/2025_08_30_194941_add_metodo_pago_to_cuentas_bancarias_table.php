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
        if (!Schema::hasColumn('cuentas_bancarias', 'metodo_pago')) {
            $table->string('metodo_pago')->nullable();
        }
    });
}

public function down(): void
{
    Schema::table('cuentas_bancarias', function (Blueprint $table) {
        $table->dropColumn('metodo_pago');
    });
}
};
