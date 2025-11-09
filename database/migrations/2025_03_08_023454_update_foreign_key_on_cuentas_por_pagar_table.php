<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateForeignKeyOnCuentasPorPagarTable extends Migration
{
    public function up()
    {
        // Eliminar la clave foránea existente
        Schema::table('cuentas_por_pagar', function (Blueprint $table) {
            $table->dropForeign('cuentas_por_pagar_proveedor_id_foreign');
        });

        // Añadir la clave foránea con ON DELETE CASCADE
        Schema::table('cuentas_por_pagar', function (Blueprint $table) {
            $table->foreign('proveedor_id', 'cuentas_por_pagar_proveedor_id_foreign')
                  ->references('id')
                  ->on('proveedores')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        // Revertir: eliminar la nueva clave y restaurar la original sin CASCADE
        Schema::table('cuentas_por_pagar', function (Blueprint $table) {
            $table->dropForeign('cuentas_por_pagar_proveedor_id_foreign');
        });

        Schema::table('cuentas_por_pagar', function (Blueprint $table) {
            $table->foreign('proveedor_id', 'cuentas_por_pagar_proveedor_id_foreign')
                  ->references('id')
                  ->on('proveedores');
        });
    }
}