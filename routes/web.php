<?php

use Illuminate\Support\Facades\Route;

// Ruta de Inicio
Route::get('/', function () {
    return view('home');
});

// Listado del Catálogo
Route::get('/catalog', function () {
    return view('catalog.index');
});

// Detalle de una Película (con ID dinámico)
Route::get('/catalog/show/{id}', function ($id) {
    return view('catalog.show', ['id' => $id]);
});

// Formulario para Crear Película
Route::get('/catalog/create', function () {
    return view('catalog.create');
});

// Formulario para Editar Película
Route::get('/catalog/edit/{id}', function ($id) {
    return view('catalog.edit', ['id' => $id]);
});