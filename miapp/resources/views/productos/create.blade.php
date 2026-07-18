{{-- Vista: resources/views/productos/create.blade.php --}}
@extends('layouts.app')
@section('contenido')
<a href="{{ route('productos.index') }}">Lista de productos</a>
<form method="POST" action="{{ route('productos.store') }}">
    {{-- Nos evita que falsifiquen el formulario hace que el backend mediante el token
    detecte si es realmente de nuestra página el formulario--}}
    
    @csrf  {{-- token obligatorio en todo POST --}}
    <label>Nombre</label>
    <input type="text" name="nombre" value="{{ old('nombre') }}">
    <label>Precio</label>
    <input type="number" name="precio" value="{{ old('precio') }}">
    <button type="submit">Guardar</button>
</form>
@endsection
