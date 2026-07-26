{{-- Se puede tener tantos layouts como quiera --}}

{{-- Se importa app desde la carpeta layouts el app.blade.php --}}
@extends('layouts.app')

{{-- Se le inserta el título Productos en este caso --}}
@section('titulo', 'Productos')

{{-- Este sería el contenido que se coloca dentro de la etiqueta <main> --}}
@section('contenido')

    <h1>Lista de Productos</h1>

    <div class="row">
        {{-- 
        se coloca col-12 para que ocupe todo el ancho de la pantalla 
        y text-end para que se coloque al lado derecho del final de la pantalla 
        --}}
        <div class="col-12 text-end">
            <a class="btn btn-success" href="{{ route('productos.create') }}">Crear nuevo producto</a>
        </div>
    </div>


    {{-- En el layout (mostrar mensajes): --}}

    {{-- Mostrar mensajes en el Layout --}}
    @if (session('exito'))
        <div class="alerta exito">
            ✓ {{ session('exito') }}
        </div>
    @endif

    <table class="table table-striped table-hover">
        <tr>
            <th class="text-center">ID</th>
            <th>Nombre</th>
            <th class="text-center">Categoría</th>
            <th class="text-center">Precio</th>
            <th class="text-center">Acciones</th>
        </tr>

        {{-- Probando la variable $loop --}}
        @forelse ($productos as $p)
        <tr>
            {{-- Ahora lo cambiamos a una colección de productos
            <td class="text-center">{{ $p['id'] }}</td>
            <td>{{ $p['nombre'] }}</td>
            
            Insertando la llave foranea del producto
            <td>{{ $p['categoria'] }}</td>
            <td class="text-center">$ {{ $p['precio'] }}</td>
            
            colocamos la ruta segun el nombre que pusimos en web.php en ->name()
            <td class="text-center">
                <a class="btn btn-primary" href="{{ route('productos.edit', $p['id']) }}">Editar</a>

                Para el caso de delete se debe de hacer uso de un formulario
                <form method="POST" action="{{ route('productos.update', $p['id']) }}">
                    @method('DELETE')
                    @csrf
                    <button class="btn btn-danger" type="submit">Eliminar</button>
                </form>
            </td>
            --}}

            <td class="text-center">{{ $p->id }}</td>
            <td>{{ $p->nombre }}</td>
            {{--Insertando la llave foranea del producto --}}
            <td class="text-center">{{ $p->categoria ? $p->categoria->nombre : '' }}</td>
            <td class="text-center">$ {{ $p->precio }}</td>
            {{--colocamos la ruta segun el nombre que pusimos en web.php en ->name() --}}
            <td class="text-center">
                <a class="btn btn-primary" href="{{ route('productos.edit', $p['id']) }}">Editar</a>
                {{-- Para el caso de delete se debe de hacer uso de un formulario --}}
                <form method="POST" action="{{ route('productos.update', $p['id']) }}">
                    @method('DELETE')
                    @csrf
                    <button class="btn btn-danger" type="submit">Eliminar</button>
                </form>
            </td>

        </tr>
        @empty
            <p>No hay productos registrados todavia.</p>
        @endforelse
        </tr>
    </table>

@endsection
