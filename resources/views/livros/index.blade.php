@extends('layouts.app')

@section('titulo', 'Livros')

@section('conteudo')
    <h1>Livros @if ($genero) ({{ $genero }}) @endif</h1>

    <p class="filtros">
        <a href="{{ route('livros.index') }}">todos</a>
        @foreach ($generos as $g)
            · <a href="{{ route('livros.index', ['genero' => $g]) }}">{{ $g }}</a>
        @endforeach
    </p>

    <div class="grelha">
        @forelse ($livros as $livro)
            <x-cartao-livro :livro="$livro" />
        @empty
            <x-alerta tipo="aviso">Não há livros para mostrar.</x-alerta>
        @endforelse
    </div>
@endsection
