{{-- Se puede tener tantos layouts como quiera --}}

{{-- Se importa app desde la carpeta layouts el app.blade.php --}}
@extends('layouts.app')

{{-- Se le inserta el título Contacto en este caso --}}
@section('titulo', 'Contacto')

{{-- Este sería el contenido que se coloca dentro de la etiqueta <main> --}}
@section('contenido')
    <h1>Contactos</h1>
    <a href="/productos">Ir a Productos</a>
    <!-- Usando route ya que en web.php se creo la ruta con name('productos') -->
    <a href="{{ route('productos') }}">Productos con route</a>
@endsection