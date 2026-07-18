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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            // Se puede establecer que un campo puede ser opcional con nullable()
            $table->string('nombre'); // ->nullable();

            /* el 2 es para decir cuantos números de decimales debe tener
               tambien puede ser float, double pero pueden causar problemas de redondeo
               al hacerlo con decimal automaticamente lo redondea a 2 decimales como se le ha establecido
               el número 10 significa la cantidad de enteros, si no se coloca por automático toma 2 enteros

               default(0) es para que se si no se llena el campo, coloque 0 por predeterminado
            */
            $table->decimal('precio', 10, 2)->default(0);
            $table->text('descripcion')->nullable();
            $table->BOolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
