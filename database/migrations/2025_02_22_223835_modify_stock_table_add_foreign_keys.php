<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stock', function (Blueprint $table) {
            // Eliminar claves foráneas existentes (si existen)
            DB::statement('ALTER TABLE stock DROP FOREIGN KEY IF EXISTS stock_producto_id_foreign');
            DB::statement('ALTER TABLE stock DROP FOREIGN KEY IF EXISTS stock_tienda_id_foreign');

            // Agregar claves foráneas
            $table->foreign('producto_id')->references('id')->on('productos');
            $table->foreign('tienda_id')->references('id')->on('tiendas');

            //Modificar columnas
            $table->renameColumn('cantidad_tienda', 'cantidad');
            $table->dropColumn('cantidad_deposito');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock', function (Blueprint $table) {
            $table->dropForeign(['producto_id']);
            $table->dropForeign(['tienda_id']);
            $table->renameColumn('cantidad', 'cantidad_tienda');
            $table->integer('cantidad_deposito')->default(0);
        });
    }
};
