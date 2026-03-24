
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalificacionesController;
use App\Models\Categoria;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('listacategorias', CalificacionesController::class);

/*
Route::get('/calificaciones', [CalificacionesController::class, 'index'])->name('calificaciones.index');

Route::get('/calificaciones/crear', [CalificacionesController::class, 'create'])->name('calificaciones.crear');

Route::get('/calificaciones/{id}/editar', [CalificacionesController::class, 'edit'])
->whereNumber('id')->name('calificaciones.editar');


Route::get('/saludo', [CalificacionesController::class, 'saludo'])->name('saludo');
*/

/*
Route::get('/saludo', function (){
    return "Hola Mundo, Soy Jonas Peredo Soliz";
});

Route::get('/inicio', function(){
    return view('calificaciones.index');
});

Route::get('/crear', function(){
    return view('calificaciones.crear');
});

Route::get('/editar', function(){
    return view('calificaciones.editar');
});
*/
