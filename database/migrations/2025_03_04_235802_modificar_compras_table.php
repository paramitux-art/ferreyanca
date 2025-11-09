<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModificarComprasTable extends Migration
{
    public function up()
    {
        Schema::table('compras', function (Blueprint $table) {
            $table->dropUnique(['impuesto']); // Elimina el índice único de 'impuesto'
            $table->decimal('impuesto', 8, 2)->change(); // Permite valores no únicos en 'impuesto'
            $table->enum('tipo_pago', ['efectivo', 'credito'])->after('estado');
            $table->foreignId('tienda_id')->constrained('tiendas')->after('proveedore_id');
            $table->foreignId('egreso_id')->nullable()->constrained('egresos')->after('tienda_id');
            $table->foreignId('cuentas_por_pagar_id')->nullable()->constrained('cuentas_por_pagar')->after('egreso_id');
        });
    }

    public function down()
    {
        Schema::table('compras', function (Blueprint $table) {
            $table->unique('impuesto'); // Reestablece el índice único de 'impuesto'
            $table->decimal('impuesto', 8, 2)->unique()->change(); // Reestablece el índice único de 'impuesto'
            $table->dropColumn('tipo_pago');
            $table->dropForeign(['tienda_id']);
            $table->dropColumn('tienda_id');
            $table->dropForeign(['egreso_id']);
            $table->dropColumn('egreso_id');
            $table->dropForeign(['cuentas_por_pagar_id']);
            $table->dropColumn('cuentas_por_pagar_id');
        });
    }
}