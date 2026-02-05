<?php

use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return "API funcionando";
});

use App\Http\Controllers\AlumnoController;

Route::get('/alumnos', [AlumnoController::class, 'index']);
