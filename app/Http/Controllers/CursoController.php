<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CursoController extends Controller
{

    public function index(){
        return "Bienvenido a la pagina de cursos";
    }
    public function create(){
        return "Aqui podras crear nuevos cursos";        
    }
    public function show($curso){
        return "Bienvenido a la pagina del curso: $curso";
    }
}
