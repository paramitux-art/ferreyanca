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
    Schema::create('movimientos_bancarios', function (Blueprint $table) {
        $table->id();
        $table->foreignId('cuenta_bancaria_id')->constrained('cuentas_bancarias')->onDelete('cascade');

        $table->enum('tipo', ['ingreso', 'egreso', 'transferencia']);
        $table->decimal('monto', 12, 2);
        $table->string('descripcion')->nullable();
        $table->date('fecha');
        $table->foreignId('cuenta_destino_id')->nullable()->constrained('cuentas_bancarias')->nullOnDelete();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_bancarios');
    }
};
