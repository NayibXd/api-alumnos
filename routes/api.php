<?php

use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return "API funcionando";
});

use App\Http\Controllers\AlumnoController;

Route::get('/alumnos', [AlumnoController::class, 'index']);
Route::post('/alumnos', [AlumnoController::class,'store']);
Route::delete('/alumnos/{id}', [AlumnoController::class,'destroy']);
Route::post('/login', function (Illuminate\Http\Request $request) {

    if($request->email == "admin@test.com" && $request->password == "1234"){
        return response()->json(["success"=>true]);
    }

    return response()->json(["success"=>false]);
});