{{-- Se puede tener tantos layouts como quiera --}}

{{-- Se importa app desde la carpeta layouts el app.blade.php --}}
@extends('layouts.app')

{{-- Se le inserta el título Productos en este caso --}}
@section('titulo', 'Productos')

{{-- Este sería el contenido que se coloca dentro de la etiqueta <main> --}}
@section('contenido')
    <h1>Lista de Productos</h1>

    {{-- -------------------------------------------------------------- --}}
    {{-- Componente de Partials alerta --}}
    @include('partials.alerta', ['tipo' => 'exito'])

    {{-- Se puede incluir lo que nosotros querramos al mensaje --}}
    @include('partials.alerta', ['tipo' => 'exito', 'mensaje' => 'Mensaje enviado personalizado'])
    <hr>
    {{-- -------------------------------------------------------------- --}}
    {{-- Componente de components alerta --}}
    {{-- Se le pone x-nombre para que Laravel sepa que es un componente --}}
    <x-alerta tipo="exito">
        Producto guardado correctamente.
    </x-alerta>
    
    {{-- -------------------------------------------------------------- --}}
    {{-- Mostrar mensajes en el Layout --}}
    @if (session('exito'))
        <div class="alerta exito">
            ✓ {{ session('exito') }}
        </div>
    @endif

    {{--
    @if (session('error'))
        <div class="alerta error">
            ❌ {{ session('error') }}
        </div>
    @endif
    --}}

    {{-- -------------------------------------------------------------- --}}
    {{-- Probando la variable $loop --}}
    @forelse ($productos as $p)
        <div class="tarjeta {{ $loop->even ? 'par' : 'impar' }}">
            <span>{{ $loop->even ? 'Par' : 'Impar' }}</span>
            <span>{{ $loop->iteration }} de {{ $loop->count }}</span>
            <h2>{{ $p['nombre'] }}</h2>
            @if ($loop->first)
                <span class="badge">NUEVO</span>
            @endif
            @if ($loop->last)
                <hr><!-- separador al final -->
            @endif
        </div>
    @empty
        <p>No hay productos registrados todavia.</p>
    @endforelse


    {{-- -------------------------------------------------------------- --}}
    {{-- Si se hiciera con un @foreach --}}
    @if(count($productos) == 0)
        <p>No hay productos registrados todavia.</p>
    @else
        @foreach ($productos as $p)
            <div>
                <span>{{ $loop->even ? 'Par' : 'Impar' }}</span>
                <span>{{ $loop->iteration }} de {{ $loop->count }}</span>
                <h2>{{ $p['nombre'] }} - {{ $p['precio'] }}</h2>
            </div>
        @endforeach
    @endif            

    {{-- -------------------------------------------------------------- --}}
    <hr>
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
