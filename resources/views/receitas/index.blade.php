@extends('layouts.app')

@section('titulo', 'Receitas')

@section('conteudo')
    <h1>Receitas</h1>

    <form method="GET" action="{{ route('receitas.index') }}" class="filtro">
        <label for="dificuldade">Dificuldade</label>
        <select id="dificuldade" name="dificuldade" onchange="this.form.submit()">
            <option value="">Todas</option>
            @foreach (['facil' => 'Fácil', 'media' => 'Média', 'dificil' => 'Difícil'] as $valor => $texto)
                <option value="{{ $valor }}" @selected($dificuldade === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        <noscript><button type="submit">Filtrar</button></noscript>
    </form>

    @forelse ($receitas as $receita)
        <x-cartao-receita :receita="$receita" />
    @empty
        <x-alerta tipo="aviso">Não há receitas com esta dificuldade.</x-alerta>
    @endforelse
@endsection
