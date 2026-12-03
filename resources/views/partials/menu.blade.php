<nav class="menu">
    <a href="{{ route('receitas.index') }}"
       class="{{ request()->routeIs('receitas.*') ? 'ativo' : '' }}">Receitas</a>

    @foreach (\App\Models\Categoria::orderBy('nome')->get() as $c)
        <a href="{{ route('categorias.show', $c) }}"
           class="{{ request()->is('categorias/' . $c->slug) ? 'ativo' : '' }}">{{ $c->nome }}</a>
    @endforeach
</nav>
