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
    DB::statement("ALTER TABLE compras MODIFY COLUMN tipo_pago ENUM('deposito_efectivo','yapy','ach','credito') DEFAULT NULL");
}

public function down()
{
    DB::statement("ALTER TABLE compras MODIFY COLUMN tipo_pago ENUM('efectivo','tarjeta','transferencia','deposito_efectivo') DEFAULT NULL");
}
};
