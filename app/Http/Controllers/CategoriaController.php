<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function show(Categoria $categoria): View
    {
        return view('categorias.show', [
            'categoria' => $categoria,
            'receitas' => $categoria -> receitas() -> with('categoria') -> orderBy('data_publicacao', 'desc') -> get(),
        ]);
    }
}
