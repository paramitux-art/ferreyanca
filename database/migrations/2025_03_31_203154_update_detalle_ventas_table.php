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
        Schema::table('detalle_ventas', function (Blueprint $table) {
            // Agregar columnas solo si no existen
            if (!Schema::hasColumn('detalle_ventas', 'precio_venta')) {
                $table->decimal('precio_venta', 10, 2)->after('cantidad');
            }
            if (!Schema::hasColumn('detalle_ventas', 'impuesto')) {
                $table->decimal('impuesto', 8, 4)->after('precio_venta');
            }
            if (!Schema::hasColumn('detalle_ventas', 'descuento')) {
                $table->decimal('descuento', 8, 2)->default(0)->after('impuesto');
            }
            // Agregar claves foráneas si no existen
            if (!Schema::hasColumn('detalle_ventas', 'venta_id')) {
                $table->unsignedBigInteger('venta_id')->after('id');
                $table->foreign('venta_id')->references('id')->on('ventas')->onDelete('cascade');
            }
            if (!Schema::hasColumn('detalle_ventas', 'producto_id')) {
                $table->unsignedBigInteger('producto_id')->after('venta_id');
                $table->foreign('producto_id')->references('id')->on('productos')->onDelete('restrict');
            }
        });
    }

    public function down()
    {
        Schema::table('detalle_ventas', function (Blueprint $table) {
            $table->dropForeign(['venta_id']);
            $table->dropForeign(['producto_id']);
            $table->dropColumn(['precio_venta', 'impuesto', 'descuento']);
        });
    }
};
