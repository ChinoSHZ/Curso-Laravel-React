{{-- Se puede tener tantos layouts como quiera --}}

{{-- Se importa app desde la carpeta layouts el app.blade.php --}}
@extends('layouts.app')

{{-- Se le inserta el título Productos en este caso --}}
@section('titulo', 'Productos')

{{-- Este sería el contenido que se coloca dentro de la etiqueta <main> --}}
@section('contenido')
    <h1>Lista de Productos</h1>

    @foreach ($productos as $p)
        <div>
            {{-- Así funciona como una colección al tener el apuntador -> --}}
            {{--
            <h2>{{ $p->nombre }}</h2>
            <p>Precio: ${{ $p->precio }}</p>
            --}}

            {{-- Como lo pasamos como arreglo se ponen corchetes y el valor que se quiere jalar--}}
            <h2>{{ $p['nombre'] }} - {{ $p['precio'] }}</h2>
        </div>
    @endforeach
@endsection
