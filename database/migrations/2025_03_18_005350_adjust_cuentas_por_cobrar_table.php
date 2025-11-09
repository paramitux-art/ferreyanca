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
        Schema::table('cuentas_por_cobrar', function (Blueprint $table) {
            $table->unsignedBigInteger('venta_id')->after('id')->nullable();
            $table->foreign('venta_id')->references('id')->on('ventas')->onDelete('cascade');
            $table->renameColumn('monto', 'saldo_pendiente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
