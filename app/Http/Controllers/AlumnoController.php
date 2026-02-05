<?php

namespace App\Http\Controllers;

use App\Models\Alumno;

class AlumnoController extends Controller
{
    public function index()
    {
        return Alumno::all();
    }
}