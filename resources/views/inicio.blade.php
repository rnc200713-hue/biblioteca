@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <h1>Biblioteca</h1>
    <p>Encontra o teu próximo livro nas bibliotecas da região.</p>

    <h2>Livros disponíveis</h2>
    <div class="grelha">
        @forelse ($recentes as $livro)
            <x-cartao-livro :livro="$livro" />
        @empty
            <x-alerta>Não há livros disponíveis neste momento.</x-alerta>
        @endforelse
    </div>
    <p><a href="{{ route('livros.index') }}" class="botao">Ver todos os livros</a></p>

    <h2>Bibliotecas</h2>
    <ul>
        @foreach ($bibliotecas as $biblioteca)
            <li>
                <a href="{{ route('bibliotecas.show', $biblioteca) }}">{{ $biblioteca->nome }}</a>
                ({{ $biblioteca->livros_count }}
                {{ $biblioteca->livros_count == 1 ? 'livro' : 'livros' }})
            </li>
        @endforeach
    </ul>
@endsection
