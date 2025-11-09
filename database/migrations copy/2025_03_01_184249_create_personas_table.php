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
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            $table->string('razon_social');
            $table->string('direccion');
            $table->enum('tipo_persona', ['cliente', 'proveedor']);
            $table->boolean('estado')->default(true);
            $table->unsignedBigInteger('documento_id');
            $table->string('numero_documento');
            $table->timestamps();

            $table->foreign('documento_id')->references('id')->on('documentos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
