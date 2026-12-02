<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

#[Fillable(['nome', 'slug'])]
class Categoria extends Model
{
    public function receitas(): HasMany 
    {
        return $this->hasMany(Receita::class);
    }

    #[Override]
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

