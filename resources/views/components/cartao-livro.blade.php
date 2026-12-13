@props(['livro'])

<article {{ $attributes->merge(['class' => 'cartao']) }}>
    <span class="etiqueta">{{ ucfirst($livro->genero) }}</span>
    @if ($livro->emprestado)
        <span class="etiqueta etiqueta-emprestado">Emprestado</span>
    @endif
    <h3><a href="{{ route('livros.show', $livro) }}">{{ $livro->titulo }}</a></h3>
    <p>
        {{ $livro->autor }}, {{ $livro->ano }}
        @if ($livro->biblioteca)
            · <a href="{{ route('bibliotecas.show', $livro->biblioteca) }}">{{ $livro->biblioteca->nome }}</a>
        @endif
    </p>
</article>
