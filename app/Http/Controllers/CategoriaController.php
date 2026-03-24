<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    //

     //
    public function index(){

        $categorias=Categoria::all();
        return view('listacategorias', compact('categorias'));

    }

    //solo devuelve la vista categorias 'createCategorias' con el formulario vacio
    public function create(){

        return view('crearCategorias');
    }

    //recibe los datos del formulario, crea una categoria con 'Categoria::create($request->all())' y redirige a la lista de categorias con un mensaje de éxito
    public function store(Request $request){
        Categoria::create($request->all());
        return redirect()->route('listacategorias.index')->with('success', 'Categoría creada exitosamente.');
    }

    // laravel busca la categoria por ID 'Route model binding' y le envia a la vista 'editcategorias' para mostrar el formulario con los datos de la categoria a editar

    public function edit(Categoria $listaCategoria){
        return view('editcategorias', compact('listaCategoria'));
    }

    //'update(Request $request, Categoria $listaCategoria)' recibe los datos del formulario y la categoria a actualizar, actualiza la categoria con '$listaCategoria->update($request->all())' y redirige a la lista de categorias con un mensaje de éxito
    public function update(Request $request, Categoria $listaCategoria){
        $listaCategoria->update($request->all());
        return redirect()->route('listacategorias.index')->with('success', 'Categoría actualizada exitosamente.');
    }

    // elimina la categoria de la vase de datos y vuelve a la lista con un mensaje de confirmacion
    public function destroy(Categoria $listaCategoria){

        $listaCategoria->delete();
        return redirect()->route('listacategorias.index')->with('success', 'Categoría eliminada exitosamente.');
    }
}
