<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModificarDetalleComprasTableV3 extends Migration
{
    public function up()
    {
        Schema::table('detalle_compras', function (Blueprint $table) {
            // Eliminar las claves foraneas existentes
            $table->dropForeign(['compra_id']); // O usa el nombre exacto, ej. 'detalle_compras_compra_id_foreign'
            $table->dropForeign(['producto_id']); // O 'detalle_compras_producto_id_foreign'

            // Eliminar las columnas
            $table->dropColumn('compra_id');
            $table->dropColumn('producto_id');

            // Volver a crear las columnas con claves foraneas
            $table->foreignId('compra_id')->constrained('compras')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos');
        });
    }

    public function down()
    {
        Schema::table('detalle_compras', function (Blueprint $table) {
            // Eliminar las nuevas claves foraneas
            $table->dropForeign(['compra_id']);
            $table->dropForeign(['producto_id']);

            // Eliminar las columnas creadas
            $table->dropColumn('compra_id');
            $table->dropColumn('producto_id');

            // Restaurar las columnas originales
            $table->unsignedBigInteger('compra_id');
            $table->unsignedBigInteger('producto_id');

            $table->foreign('compra_id')->references('id')->on('compras');
            $table->foreign('producto_id')->references('id')->on('productos');
        });
    }
}