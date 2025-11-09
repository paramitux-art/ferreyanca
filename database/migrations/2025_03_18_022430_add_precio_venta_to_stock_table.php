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
        Schema::table('stock', function (Blueprint $table) {
            $table->decimal('precio_venta', 10, 2)->nullable()->after('cantidad');
        });
    }

    public function down()
    {
        Schema::table('stock', function (Blueprint $table) {
            $table->dropColumn('precio_venta');
        });
    }
};
