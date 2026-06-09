<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contacto</title>
</head>
<body>
    <h1>Contactos</h1>
    <a href="/productos">Ir a Productos</a>
    <!-- Usando route ya que en web.php se creo la ruta con name('productos') -->
    <a href="{{ route('productos') }}">Productos con route</a>
</body>
</html>

