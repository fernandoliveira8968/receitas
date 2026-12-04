@extends('layouts.app')

@section('titulo', $categoria->nome)

@section('conteudo')
    <h1>{{ $categoria->nome }}</h1>

    @forelse ($receitas as $receita)
        <x-cartao-receita :receita="$receita" />
    @empty
        <x-alerta tipo="aviso">Ainda não há receitas nesta categoria.</x-alerta>
    @endforelse

    <p><a href="{{ route('receitas.index') }}">← Voltar às receitas</a></p>
@endsection
