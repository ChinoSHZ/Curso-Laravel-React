<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etiqueta extends Model
{
    // Campos del modelo de Etiqueta
    protected $fillable = [
        'nombre',
    ];

    // Una etiqueta tiene muchos productos
    // Relación en forma de función en el modelo de Etiqueta
    public function productos()    {
        return $this->belongsToMany(Producto::class);
    }

}
