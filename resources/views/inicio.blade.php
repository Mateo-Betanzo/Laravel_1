<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
</head>
<body>

    @extends('layouts.app')

    @section('titulo', 'Inicio')

    @section('contenido')
        <h1>Bienvenido, {{ $nombre }}</h1>
        @if ($isAdmin)
            <p>Tienes permisos de edicion.</p>
        @else
            <p>Modo solo lectura .</p>
        @endif
    @endsection

</body>
</html>