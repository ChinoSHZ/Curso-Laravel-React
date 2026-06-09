<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

//------------------------------------------------------------------
// Sesión 2. Ejercicios de rutas sencillas
// Ruta básica
/*
Route::get('/productos', function (){
    return 'Lista de productos';
});
*/


// @ es para indicarle el metodo que debe arrojar

// Antigua forma:
// Route::get('/productos', 'App\Http\Controllers\ProductoController@index')->name('productos');

// Esta forma tambien es válida, es la que usan en las nuevas versiones
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');

Route::get('/productos/create', [ProductoController::class, 'create']);

// A pesar que tenga la misma ruta al ser post es diferente de get por lo que si el formulario
// es de tipo post ira con esta ruta en vez de la de get

// NOTA: El index y el store siempre van con la misma ruta
Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');

// NOTA: En Laravel es importante en el orden en el que se le ingresen las rutas para que las muestre
// Ruta todos
Route::get('/productos/todos', function () {
    return "Todos los productos";
});

// Ruta con parámetro
Route::get('/producto/{id}', function ($id) {
    return "Producto: $id";
});

// Ruta con nombre
Route::get('/contacto', function () {
    return view('contacto');
// Esta linea simplifica la forma de referenciar la vista
})->name('contacto');



// Versión 1:
/*
// Agrupar rutas con prefijo y middleware
Route::prefix('admin')
   ->middleware('auth')
   ->group(function () {
   
   Route::get('/dashboard', [AdminController::class, 'index']);
   Route::get('/usuarios', [AdminController::class, 'usuarios']);
   Route::delete('/usuarios/{id}', [AdminController::class, 'destroy']);
});
// Todas las rutas anteriores quedan como:
// /admin/dashboard  /admin/usuarios  etc.
*/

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




