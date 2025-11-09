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
        Schema::table('gastos', function (Blueprint $table) {
            $table->string('metodo_pago')->nullable()->after('monto');
            $table->string('numero_documento')->nullable()->after('metodo_pago');
            $table->foreignId('tienda_id')->constrained()->after('numero_documento');
            $table->foreignId('user_id')->nullable()->constrained()->after('tienda_id');
            $table->string('estado')->default('pagado')->after('user_id');
        });
    }

    public function down()
    {
        Schema::table('gastos', function (Blueprint $table) {
            $table->dropForeign(['tienda_id']);
            $table->dropForeign(['user_id']);
            $table->dropColumn(['metodo_pago', 'numero_documento', 'tienda_id', 'user_id', 'estado']);
        });
    }
};
