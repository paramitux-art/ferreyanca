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
    Schema::table('productos', function (Blueprint $table) {
        $table->decimal('costo', 10, 2)->default(0)->after('nombre');
        $table->decimal('precio_1', 10, 2)->default(0)->after('costo');
        $table->decimal('precio_2', 10, 2)->default(0)->after('precio_1');
        $table->decimal('precio_3', 10, 2)->default(0)->after('precio_2');
        $table->tinyInteger('precio_predeterminado')->default(2)->after('precio_3'); // 1, 2 o 3
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            //
        });
    }
};
