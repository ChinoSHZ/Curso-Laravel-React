<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index() {
        $productos = [
            [
                'nombre' => 'Pan Bimbo',
                'precio' => '25.00'
            ],
            [
                'nombre' => 'Sabritas',
                'precio' => '15.00'
            ]
        ];

        // compact() permite enviar el valor de la variable a la vista como arreglo
        //return view('productos', compact('producto'));

        // compact() permite enviar varios productos
        return view('productos', compact('productos'));

        // otra opción es:
        // return view('productos', ['producto' => $producto]);

        
    }
}
