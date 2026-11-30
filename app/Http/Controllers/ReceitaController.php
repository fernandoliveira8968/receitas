<?php

namespace App\Http\Controllers;

use App\Models\Receita;
use Illuminate\Http\Request;
use Illuminate\View\View;


class ReceitaController extends Controller
{
    public function index(Request $request): View
    {
        $dificuldade = $request->query('dificuldade');
        $receitas = Receita::with('categoria')
        ->when($dificuldade, fn ($q) => $q -> where('dificuldade', $dificuldade))
        ->orderBy('data_publicacao', 'desc')
        ->get(); 

        return view('receitas.index', [
            'receitas' => $receitas,
            'dificuldade' => $dificuldade,
        ]);
    }

    public function show(Receita $receita): View
    {
        return view('receitas.show', [
            'receita' => $receita -> load('categoria')
        ]);
    }
}
