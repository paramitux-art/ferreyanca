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
    Schema::table('abonoscpp', function (Blueprint $table) {
        if (!Schema::hasColumn('abonoscpp', 'cuenta_bancaria_id')) {
            $table->unsignedBigInteger('cuenta_bancaria_id')->nullable()->after('metodo_pago');
        }
    });
}

public function down(): void
{
    Schema::table('abonoscpp', function (Blueprint $table) {
        $table->dropColumn('cuenta_bancaria_id');
    });
}
};
