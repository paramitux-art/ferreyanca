<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    DB::table('cuentas_bancarias')
        ->where('metodo_pago', 'Efectivo')
        ->update(['metodo_pago' => 'ACH']);
}

public function down(): void
{
    // Lógica para revertir el cambio, si es necesario.
    // Esto podría ser complicado.
}
};
