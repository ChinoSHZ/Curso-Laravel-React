<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Productos</title>
</head>
<body>
    <h1>Lista de Productos</h1>
    <hr>
    <!-- isset() vertifica si la variable existe y si esta vacia -->
    @isset($producto1)
        <!-- Al colocar doble llave sabe que es una variable de php -->

        <!-- Imprime el html sin escaparlo -->
        <p>Producto 1: {!! $producto1 !!}</p>
    @endisset

    <!-- Imprime el html escapando -->
    <p>Producto 2: {{ $producto2 }}</p>

    <hr>
    <p>Usando empty</p>
    <!-- empty() verifica si la variable esta vacia -->
    @empty($producto3)
        <p>Producto 3: No hay producto 3</p>
    @else
        <p>Producto 3: {{ $producto3 }}</p>
    @endempty

    <hr>
    <p>Usando If</p>
    @if ($producto3)
        <p>Producto 3: {{ $producto3 }}</p>
    @else
        <p>Producto 3: No hay producto 3</p>
    @endif
</body>
</html>
