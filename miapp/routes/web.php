<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

/*
// El CRUD seria dado a través de estas 7 rutas
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');
Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');

// colocamos los nombres segun el nombre del método en ProductoController.php
Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('productos.update');
Route::get('/productos/{id}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
// colocamos la ruta de eliminar

// NOTA: si no específicamos que tipo de metodo es (get, put, delete) se ira a get por defecto
// Por eso colocamos un formulario interior en productos.blade.php para el delete

// Para los métodos put y delete se debe específicar en el formulario su @method()

Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('productos.destroy');
// Ruta con parámetro
Route::get('/producto/{id}', function ($id) {
    return "Producto: $id";
});
*/


/*
Todas estas anteriores 7 rutas se pueden cambiar por esta única línea de código

NOTA: Al usar resource se debe tener los métodos con el nombre estándar en inglés ya que esta configurado
para buscarlos asi: index, create, store, show, edit, update, destroy
*/
Route::resource('productos', ProductoController::class);


// NOTA: En Laravel es importante en el orden en el que se le ingresen las rutas para que las muestre
// Ruta todos
Route::get('/productos/todos', function () {
    return "Todos los productos";
});

// Ruta con nombre
Route::get('/contacto', function () {
    return view('contacto');
// Esta linea simplifica la forma de referenciar la vista
})->name('contacto');




// Agrupar rutas con prefijo y middleware

// para entrar se usaría la ruta: /admin/dashboard
Route::prefix('admin')
    // al colocar el middleware auth se solicita que se identifique el usuario
    //->middleware('auth')
    ->group(function () {

    Route::get('/dashboard', function () { return 'Estoy en el Dashboard'; });          //[AdminController::class, 'index']);
    Route::get('/usuarios',   function () { return 'Estoy en el Usuarios'; });          // [AdminController::class, 'usuarios']);
    Route::delete('/usuarios/{id}',  function () { return 'Borrando Usuario'; });       // [AdminController::class, 'destroy']);
});
// Todas las rutas anteriores quedan como:
// /admin/dashboard  /admin/usuarios  etc.




