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
        Schema::create('etiqueta_producto', function (Blueprint $table) {
            $table->unsignedBigInteger('producto_id');
            $table->unsignedBigInteger('etiqueta_id');

            $table->foreign('producto_id')->references('id')->on('productos');
            $table->foreign('etiqueta_id')->references('id')->on('etiquetas');
            // Para que no se puedan repetir los registros
            $table->unique('producto_id', 'etiqueta_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etiqueta_producto');
    }
};
