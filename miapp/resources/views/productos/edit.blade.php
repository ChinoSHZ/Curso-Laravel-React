@extends('layouts.app')
@section('contenido')
    <form method="POST" action="{{ route('productos.update', $producto->id) }}">
        
        {{-- 
            genera un input adicional donde pondrá una variable llamada _method
            para que laravel los reconozca como put en vez de post 
        --}}
        @method('PUT')
        @csrf 

        <label>Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $producto->nombre) }}">
    
        <label>Precio</label>
        <input type="number" name="precio" value="{{ old('precio', $producto->precio) }}">

        <button class="btn btn-success">Guardar cambios</button>
        <a class="btn btn-secondary" href="{{ route('productos.index') }}">Cancelar</a>
    </form>
@endsection
