<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ReceitaController;

Route::redirect('/', 'receitas')
    ->name('inicio');
Route::get('/receitas', [ReceitaController::class, 'index'])
    -> name('receitas.index');
Route::get('/receitas/{receita}', [ReceitaController::class, 'show'])
    ->whereNumber('receita')
    ->name('receitas.show');
    
    Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])
    
    ->name('categorias.show');

Route::view('/arquitetura', 'arquitetura')
    ->name('arquitetura');


Route::fallback(fn () => response()->view('errors.404', [], 404));

