<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cuentas_bancarias', function (Blueprint $table) {
            if (!Schema::hasColumn('cuentas_bancarias', 'moneda')) {
                $table->string('moneda')->default('USD');
            }

            if (Schema::hasColumn('cuentas_bancarias', 'saldo_inicial')) {
                $table->renameColumn('saldo_inicial', 'saldo_actual');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cuentas_bancarias', function (Blueprint $table) {
            if (Schema::hasColumn('cuentas_bancarias', 'moneda')) {
                $table->dropColumn('moneda');
            }

            if (Schema::hasColumn('cuentas_bancarias', 'saldo_actual')) {
                $table->renameColumn('saldo_actual', 'saldo_inicial');
            }
        });
    }
};
