@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>404</h1>
    <x-alerta tipo="aviso">Esta página não existe.</x-alerta>
    <p><a href="{{ route('receitas.index') }}">← Voltar às receitas</a></p>
@endsection
