<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;

class AlumnoController extends Controller
{
    public function index()
    {
        return Alumno::all();
    }
    public function store(Request $request)
{
    return Alumno::create([
        'nombre' => $request->nombre,
        'email' => $request->email
    ]);
}
public function destroy($id)
{
    $alumno = Alumno::find($id);
    $alumno->delete();

    return response()->json(["mensaje" => "Alumno eliminado"]);
}


}


