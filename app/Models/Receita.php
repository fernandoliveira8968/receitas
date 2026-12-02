<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'categoria_id',
    'titulo',
    'dificuldade',
    'tempo_preparacao',
    'porcoes',
    'data_publicacao',
    'ingredientes',
    'modo_preparo',
])]
class Receita extends Model
{
    protected function casts(): array
    {
        return [
            'data_publicacao' => 'date'
        ];
    }

    public function categoria(): BelongsTo 
    {
        return $this->belongsTo(Categoria::class);
    }
}

