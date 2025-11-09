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
        Schema::create('stock', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('producto_id');
            $table->unsignedBigInteger('tienda_id'); // Relación con la tabla tiendas (si la tienes)
            $table->integer('cantidad_tienda')->default(0);
            $table->integer('cantidad_deposito')->default(0);
            $table->timestamps();

            $table->foreign('producto_id')->references('id')->on('productos');
            // $table->foreign('tienda_id')->references('id')->on('tiendas'); // Si tienes la tabla tiendas
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock');
    }
};
