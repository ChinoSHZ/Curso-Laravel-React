<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index() {
        
        $productos = Producto::all();

        // usamos dd() para verificar algo de protected g$uarded en el modelo del producto
        // dd($productos);

        //------------------------------------------------------------------------------
        // comprobando como funcionan los metodos del crud con Eloquent
        //------------------------------------------------------------------------------
        // Busca un registro en específico y i no lo encuentra regresa un nulo
        // $p = Producto::find(3);

        // Busca un registro en específico y si no lo encuentra lanza una excepcion 404 Not Found
        // $p = Producto::findOrFail(3);

        // Haciendo filtro con un campo en específico y el valor que debe tener
        // $p = Producto::where('activo', true)->get();

        // Haciendo filtro con una condición en un campo
        // first() es para traer el primer registro
        
        // $p = Producto::where('precio', '<', 5000)->first();

        // Haciendo filtro con un rango de precio
        // get() es para traer todos los registros
        // $p = Producto::whereBetween('precio', [1, 50])->get();

        // Trae de 10 productos en 10 productos
        // $p = Producto::paginate(10);

        // dd($p);

        return view('productos', compact('productos'));

    }

    public function create() {
        return view('productos.create');
    }

    // store() hace que se guarde el formulario en la base de datos
    public function store(Request $request) {

        // usamos el modelo
        // $productos = producto::all(); // esto es equivalente a SELECT * FROM productos;

        // para ver si funciona:
        // dd($productos);

        // dd($request->all());

        // Forma 1: creando el producto, es la forma más compacta con el método create()
        // se le pasa en forma de arreglo los valores de los campos
        $p = Producto::create([
            'nombre' => trim($request->input('nombre')),
            'precio' => $request->input('precio', 0),
        ]);


        // la segunda forma es creando el objeto
        /*
        $p = new Producto();
        $p->nombre = trim($request->input('nombre'));
        $p->precio = $request->input('precio', 0);
        $p->save();
        */

        // Los modelos vienen a sustituir para que
        // ya no hayan este tipo de queriess en el proyecto
        /// $query = 'INSERT INTO productos (nombre, precio) VALUES (Pizza, 199.0)';

        // ------------------------------------------------------------------------------------
        // Leer y limpiar datos
        // $nombre = trim($request->input('nombre'));
        // $precio = (float) $request->input('precio', 0);

        // Por ahora: guardar en sesion y redirigir
        session()->flash('exito', "Producto '$p->nombre' guardado.");
        
        // Redirecciona a la página de productos
        return redirect()->route('productos.index');
    }

    // Función para editar un registro que ya esta dado de alta en la base de datos
    public function update(Request $request, $id) {

    }
}
