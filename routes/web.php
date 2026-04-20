<?php

use Illuminate\Support\Facades\Route;

Route::get('/inicio', function ($alumno = 'Mateo', $isAdmin = TRUE) {
    return view('inicio', [
            'nombre' => $alumno,
            'isAdmin' => $isAdmin
        ]
    );
})->name('inicio');

Route::get('/catalogo', function () {
    $productos = [
        ['nombre' => 'Arduino Uno',  'precio' => 3500],
        ['nombre' => 'Estaño',       'precio' => 850],
        ['nombre' => 'Protoboard',   'precio' => 1200],
        ['nombre' => 'Resistencias', 'precio' => 150],
    ];

    return view('catalogo', compact('productos'));
})->name('catalogo');

Route::get('/insumo/{id}', function ($id) {
    return view('detalle', ['id'  => $id]);
})->name('detalle');