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
        Schema::table('productos', function (Blueprint $table) {
            // Se añadirá un nuevo campo llamado categoria_id el cual es una llave foránea
            $table->foreignId('categoria_id')
                // para decirle en que posición debe aparecer esta nueva columna 
                // en este caso después del id de producto
                // si no se pone se coloca por default hasta el final de la tabla
                ->after('id')
                //puede ser nulo, es decir, ir vacío
                ->nullable()
                // se mantiene sin que se elimine la categoria
                ->constrained()
                // cuando se elimine se pone nulo
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropForeign('categoria_id');
        });
    }
};
