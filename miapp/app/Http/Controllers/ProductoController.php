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

    public function create() {
        return view('productos.create');
    }

    public function store(Request $request) {

        // dd($request->all());

        // Leer y limpiar datos
        $nombre = trim($request->input('nombre'));
        $precio = (float) $request->input('precio', 0);

        // Por ahora: guardar en sesion y redirigir
        session()->flash('exito',
            "Producto '$nombre' guardado.");
        
        // Redirecciona a la página de productos
        return redirect()->route('productos.index');
    }
}
