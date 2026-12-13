<header class="topo">
    <strong>{{ config('app.name') }}</strong>
    <nav>
        <a href="{{ route('inicio') }}"
           @if (request()->routeIs('inicio')) aria-current="page" @endif>Início</a>
        <a href="{{ route('livros.index') }}"
           @if (request()->routeIs('livros.*')) aria-current="page" @endif>Livros</a>
    </nav>
</header>
