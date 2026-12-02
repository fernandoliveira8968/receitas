<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Receita;
use Illuminate\Database\Seeder;

class ReceitaSeeder extends Seeder
{
    public function run(): void
    {
        $c = Categoria::pluck('id', 'slug');

        $receitas = [['sopas', 'Caldo verde', 'facil', 40, 4, '2026-10-01', "Batatas\nCouve galega\nChouriço\nAzeite\nSal", 'Cozer as batatas, triturar, juntar a couve e o chouriço.'],
            ['sopas', 'Sopa de legumes', 'facil', 35, 4, '2026-10-05', "Cenoura\nBatata\nAbóbora\nCebola\nAzeite", 'Cozer os legumes e triturar.'],
            ['sopas', 'Creme de abóbora', 'facil', 30, 4, '2026-10-12', "Abóbora\nCebola\nAlho\nAzeite", 'Refogar, cozer e triturar.'],
            ['pratos-principais', 'Bacalhau com natas', 'media', 60, 4, '2026-10-15', "Bacalhau\nBatata\nNatas\nCebola\nQueijo", 'Montar em camadas e levar ao forno.'],
            ['pratos-principais', 'Arroz de pato', 'dificil', 120, 6, '2026-10-20', "Pato\nArroz\nChouriço\nCebola\nLouro", 'Cozer o pato, desfiar e levar o arroz ao forno.'],
            ['pratos-principais', 'Bifes de frango grelhados', 'facil', 25, 2, '2026-10-25', "Frango\nAlho\nLimão\nSal", 'Marinar e grelhar.'],
            ['pratos-principais', 'Lasanha de carne', 'media', 90, 6, '2026-11-02', "Massa\nCarne picada\nMolho de tomate\nBechamel\nQueijo", 'Montar as camadas e cozer no forno.'],
            ['sobremesas', 'Pudim flan', 'media', 75, 8, '2026-11-08', "Ovos\nLeite\nAçúcar\nBaunilha", 'Fazer o caramelo, juntar a massa e cozer em banho-maria.'],
            ['sobremesas', 'Mousse de chocolate', 'facil', 30, 6, '2026-11-14', "Chocolate\nOvos\nAçúcar", 'Derreter o chocolate e juntar as claras em castelo.'],
            ['sobremesas', 'Pastéis de nata', 'dificil', 90, 12, '2026-11-20', "Massa folhada\nLeite\nGemas\nAçúcar\nCanela", 'Forrar as formas, encher com creme e cozer em forno bem quente.'],
        ];

        foreach($receitas as [$cat, $titulo, $dif, $tempo, $porc, $data, $ing, $modo]) 
        {
            Receita::create([
                'categoria_id' => $c[$cat],
                'titulo' => $titulo,
                'dificuldade' => $dif,
                'tempo_preparacao' => $tempo,
                'porcoes' => $porc,
                'data_publicacao' => $data,
                'ingredientes' => $ing,
                'modo_preparo' => $modo,
            ]);
        }
    }
}

