<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        Schema::table('stock_movimientos', function (Blueprint $table) {
            // Obtener nombres de claves foráneas para evitar errores
            $foreignKeys = DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE 
                                       WHERE TABLE_NAME = 'stock_movimientos' 
                                       AND CONSTRAINT_SCHEMA = DATABASE()");

            $foreignKeyNames = array_column($foreignKeys, 'CONSTRAINT_NAME');

            // Verificar y eliminar claves foráneas si existen
            if (in_array('stock_movimientos_producto_id_foreign', $foreignKeyNames)) {
                $table->dropForeign('stock_movimientos_producto_id_foreign');
            }
            if (in_array('stock_movimientos_tienda_id_foreign', $foreignKeyNames)) {
                $table->dropForeign('stock_movimientos_tienda_id_foreign');
            }

            // Asegurar columnas antes de añadir claves foráneas
            if (!Schema::hasColumn('stock_movimientos', 'producto_id')) {
                $table->unsignedBigInteger('producto_id')->after('id');
            }
            if (!Schema::hasColumn('stock_movimientos', 'tienda_id')) {
                $table->unsignedBigInteger('tienda_id')->after('producto_id');
            }

            // Crear claves foráneas con nombres personalizados
            $table->foreign('producto_id', 'fk_stock_movimientos_producto')
                ->references('id')->on('productos')->onDelete('cascade');
            $table->foreign('tienda_id', 'fk_stock_movimientos_tienda')
                ->references('id')->on('tiendas')->onDelete('cascade');

            // Agregar campo fecha_movimiento si no existe
            if (!Schema::hasColumn('stock_movimientos', 'fecha_movimiento')) {
                $table->dateTime('fecha_movimiento')->nullable()->after('descripcion');
            }
        });
    }

    public function down()
    {
        Schema::table('stock_movimientos', function (Blueprint $table) {
            // Obtener nombres de claves foráneas para evitar errores
            $foreignKeys = DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE 
                                       WHERE TABLE_NAME = 'stock_movimientos' 
                                       AND CONSTRAINT_SCHEMA = DATABASE()");

            $foreignKeyNames = array_column($foreignKeys, 'CONSTRAINT_NAME');

            // Eliminar claves foráneas solo si existen
            if (in_array('fk_stock_movimientos_producto', $foreignKeyNames)) {
                $table->dropForeign('fk_stock_movimientos_producto');
            }
            if (in_array('fk_stock_movimientos_tienda', $foreignKeyNames)) {
                $table->dropForeign('fk_stock_movimientos_tienda');
            }

            // Eliminar columnas si existen
            if (Schema::hasColumn('stock_movimientos', 'producto_id')) {
                $table->dropColumn('producto_id');
            }
            if (Schema::hasColumn('stock_movimientos', 'tienda_id')) {
                $table->dropColumn('tienda_id');
            }
            if (Schema::hasColumn('stock_movimientos', 'fecha_movimiento')) {
                $table->dropColumn('fecha_movimiento');
            }
        });
    }
};
