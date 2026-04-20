<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo</title>
</head>
<body> 

    @extends('layouts.app')

    @section('titulo', 'Catálogo')

    @section('contenido')
        <h1>Catálogo de productos</h1>
        @forelse ($productos as $producto)
            <p>{{ $loop->iteration }}. {{ $producto['nombre'] }} — $ {{ $producto['precio'] }}
                <a href="{{ route('detalle', ['id' => $loop->iteration]) }}">Ver detalle</a>
            </p>
        @empty
            <p>No hay insumos cargados en el sistema.</p>
        @endforelse
    @endsection
    
</body>
</html>