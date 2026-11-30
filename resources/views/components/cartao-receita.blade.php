@props(['receita'])

<article {{ $attributes->merge(['class' => 'cartao']) }}>
    <h2>
        <a href="{{ route('receitas.show', $receita) }}">{{ $receita->titulo }}</a>
    </h2>
    <p class="meta">
        {{ $receita->dificuldade }} · {{ $receita->tempo_preparacao }} min · {{ $receita->porcoes }} porções
    </p>
    @if ($receita->categoria)
        <p>
            <a href="{{ route('categorias.show', $receita->categoria) }}">{{ $receita->categoria->nome }}</a>
        </p>
    @endif
</article>
