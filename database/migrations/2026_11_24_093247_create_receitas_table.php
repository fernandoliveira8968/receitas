<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('receitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->nullable()->constrained()->nullOnDelete();
            $table->string('titulo', 150);
            $table->string('dificuldade', 20);
            $table->unsignedSmallInteger('tempo_preparacao');
            $table->unsignedTinyInteger('porcoes');
            $table->date('data_publicacao');
            $table->text('ingredientes');
            $table->text('modo_preparo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receitas');
    }
};

