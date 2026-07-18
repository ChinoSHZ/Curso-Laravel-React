{{-- Se puede tener tantos layouts como quiera --}}

{{-- Se importa app desde la carpeta layouts el app.blade.php --}}
@extends('layouts.app')

{{-- Se le inserta el título Productos en este caso --}}
@section('titulo', 'Productos')

{{-- Este sería el contenido que se coloca dentro de la etiqueta <main> --}}
@section('contenido')
    <h1>Lista de Productos</h1>

    <a href="{{ route('productos.create') }}">Crear nuevo producto</a>

    {{-- En el layout (mostrar mensajes): --}}

    {{-- Mostrar mensajes en el Layout --}}
    @if (session('exito'))
        <div class="alerta exito">
            ✓ {{ session('exito') }}
        </div>
    @endif

    {{-- Probando la variable $loop --}}
    @forelse ($productos as $p)
        <div class="tarjeta">
            <h2>{{ $p['nombre'] }} - {{ $p['precio'] }}</h2>

        </div>
    @empty
        <p>No hay productos registrados todavia.</p>
    @endforelse

@endsection
