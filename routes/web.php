<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use Illuminate\Support\Facades\DB;

Route::get('/insertar', function () {
    DB::table('alumnos')->insert([
        'nombre' => 'Juan Pérez',
        'email' => 'juan@test.com'
    ]);

    return "Alumno insertado";
});
