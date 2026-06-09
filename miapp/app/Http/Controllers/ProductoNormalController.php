<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductoNormalController extends Controller
{
    public function index() {
        $producto1 = '<h1>Pan Bimbo</h1>';
        $producto2 = 'Sabritas';
        $producto3 = '';

        // compact() permite enviar el valor de la variable a la vista como arreglo
        //return view('productos', compact('producto'));

        // compact() permite enviar varios productos
        return view('productosnormal', compact('producto1', 'producto2', 'producto3'));

        // otra opción es:
        // return view('productos', ['producto' => $producto]);
        
    }
}
