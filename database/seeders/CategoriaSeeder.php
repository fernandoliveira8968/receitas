<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::create(['nome' => 'Sopas', 'slug' => 'sopas']);
        Categoria::create(['nome' => 'Pratos Principais', 'slug' => 'pratos-principais']);
        Categoria::create(['nome' => 'Sobremesas', 'slug' => 'sobremesas']);
    }
}

