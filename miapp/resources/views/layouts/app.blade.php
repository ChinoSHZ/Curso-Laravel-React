{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <title>@yield('titulo', 'Mi App')</title>
</head>
<body>
    <nav><!-- menú de navegación --></nav>
    <main>
        @yield('contenido')
    </main>
    <footer>© 2026</footer>
</body>
</html>
