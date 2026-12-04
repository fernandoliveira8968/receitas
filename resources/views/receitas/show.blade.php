@extends('layouts.app')

@section('titulo', $receita->titulo)

@section('conteudo')
    <h1>{{ $receita->titulo }}</h1>

    <p class="meta">
        {{ $receita->dificuldade }} · {{ $receita->tempo_preparacao }} min ·
        {{ $receita->porcoes }} porções ·
        {{ $receita->data_publicacao->format('d/m/Y') }}
    </p>

    @if ($receita->categoria)
        <p>Categoria:
            <a href="{{ route('categorias.show', $receita->categoria) }}">{{ $receita->categoria->nome }}</a>
        </p>
    @endif

    <h2>Ingredientes</h2>
    <ul>
        @foreach (explode("\n", $receita->ingredientes) as $ingrediente)
            <li>{{ $ingrediente }}</li>
        @endforeach
    </ul>

    <h2>Modo de preparo</h2>
    <p>{{ $receita->modo_preparo }}</p>

    <p><a href="{{ route('receitas.index') }}">← Voltar às receitas</a></p>
@endsection
