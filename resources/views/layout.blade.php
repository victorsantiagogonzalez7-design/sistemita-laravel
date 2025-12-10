<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
    <nav>
        <a href="{{ route('students.index') }}">🏠 Inicio </a> | 
        <a href="{{ route('students.create') }}"> Agregar</a>
    </nav>
    <hr>
    
    @yield('content')

</body>
</html>