<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index() {
    
        /*
        // Para obtener todos los productos que pertenecen a una categoría
        $c = Categoria::find(1);
        // get() obtiene todos los registros como query
        // se pone productos() para que sepa que es una relación entre modelos
        dd($c->productos()->get());
        */

        /*
        // Para ver las relaciones de productos y etiquetas
        $p = Producto::find(1);
        dd($p->etiquetas);
        */

        /*
        $productos = Producto::all();
        foreach ($productos as $p) {
            echo $p->categoria->nombre;
            // 1 query extra por cada producto
        }

        // Solución: Eager loading (2 queries)
        $productos = Producto::with('categoria')->get();
        foreach ($productos as $p) {
            echo $p->categoria->nombre;
            // 1 query extra por cada producto
        }

        // Para más de una relación con Eager loading
        $productos = Producto::with(['categoria', 'etiquetas'])->get();
        foreach ($productos as $p) {
            echo $p->categoria->nombre;
            // 1 query extra por cada producto
        }

        // Para hacer que se haga con paginación de 10 en 10
        $productos = Producto::with(['categoria', 'etiquetas'])->paginate(10);
        foreach ($productos as $p) {
            echo $p->categoria->nombre;
            // 1 query extra por cada producto
        }

        // Para contar cuanto tiene de cada categoría se haría con withCount()
        $productos = Producto::withCount('categoria')->get();
        foreach ($productos as $p) {
            echo $p->categoria->nombre;
            // 1 query extra por cada producto
        }

        // Para ordenar los registros de productos por el nombre
        $productos = Producto::withCount(['categoria', 'etiquetas'])->orderby('nombre')->get();
        foreach ($productos as $p) {
            echo $p->categoria->nombre;
            // 1 query extra por cada producto
        }

        // Para ordenar los registros de productos por el precio de manera descendente
        $productos = Producto::withCount(['categoria', 'etiquetas'])->orderby('precio', 'DESC')->get();
        foreach ($productos as $p) {
            echo $p->categoria->nombre;
            // 1 query extra por cada producto
        }

        // para detenerlo aquí y ver y entender como funciona
        dd($productos);
        */

        $productos = Producto::all();
        return view('productos', compact('productos'));

    }

    public function create() {
        return view('productos.create');
    }

    // store() hace que se guarde el formulario en la base de datos
    public function store(Request $request) {

        // se le pasa en forma de arreglo los valores de los campos
        $p = Producto::create([
            'nombre' => trim($request->input('nombre')),
            'precio' => $request->input('precio', 0),
            'descripcion' => $request->descripcion,
        ]);

        // Por ahora: guardar en sesion y redirigir
        session()->flash('exito', "Producto '$p->nombre' guardado.");
        
        // Redirecciona a la página de productos
        return redirect()->route('productos.index');
    }

    public function edit($id) {
        $producto = Producto::findOrFail($id);
        return view('productos.edit', compact('producto'));
    }

    // Función para editar un registro que ya esta dado de alta en la base de datos
    // update() es como el store(), es donde va a caer el request y el id
    public function update(Request $request, $id) {

        // Se obtiene el producto que se va a actualizar, lo colocamos en la instancia $p
        $p = Producto::findOrFail($id);
        $p->update([
            'nombre' => trim($request->nombre),
            'precio' => (float)$request->precio,
            'descripcion' => $request->descripcion,
        ]);
        return redirect()
            ->route('productos.index')
            ->with('exito', 'Actualizado.');
    }
    
    public function destroy($id) {
        Producto::findOrFail($id)->delete();
        return redirect()
            ->route('productos.index')
            ->with('exito', 'Eliminado.');
    }

}
