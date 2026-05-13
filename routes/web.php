<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function() {

   /*  return view('welcome'); */
return "Bienvenido a la pagina principal";
});

Route::get('cursos', function() {

return "Bienvenido a la pagina cursos";
});

Route::get('cursos/create', function() {

return "En esta pagina podras crear un curso";
});

Route::get('cursos/{curso}/{categoria?}', function($curso, $categoria = null) {
    
    if($categoria){
        return "Bienvenido al curso $curso, de la categoria $categoria";
    }else{
        return "Bienvenido al curso $curso";
    }
});