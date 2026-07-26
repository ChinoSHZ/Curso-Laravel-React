<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // $fillable indica que campos se van a llenar
    protected $fillable = [
        'nombre',
        'precio',
        'descripcion',
        'activo',
    ];

    // en esta parte se castean los campos
    // las fechas normalmente siempre se debe castear ya que no se reconoce como una fecha por el formato
    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
    ];

    // para que no se muestre un dato en los formularios
    // protected $guarded = ['id'];

    // Un producto pertenece a una categoría
    public function categoria()    {
        return $this->belongsTo(Categoria::class);
    }

    // Un producto tiene muchas etiquetas
    public function etiquetas()    {
        return $this->belongsToMany(Etiqueta::class);
    }
}
