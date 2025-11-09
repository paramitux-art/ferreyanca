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
        Schema::create('abonos_cxc', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cuenta_por_cobrar_id');
            $table->decimal('monto', 10, 2);
            $table->date('fecha');
            $table->string('metodo_pago');
            $table->text('notas')->nullable();
            $table->timestamps();
            $table->foreign('cuenta_por_cobrar_id')->references('id')->on('cuentas_por_cobrar')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abonos_cxc');
    }
};
