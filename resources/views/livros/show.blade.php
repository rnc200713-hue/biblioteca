@extends('layouts.app')

@section('titulo', $livro->titulo)

@section('conteudo')
    <h1>{{ $livro->titulo }}</h1>

    @if ($livro->emprestado)
        <x-alerta tipo="aviso">Este livro está emprestado de momento.</x-alerta>
    @endif

    <p>Autor: {{ $livro->autor }}</p>
    <p>Género: {{ ucfirst($livro->genero) }}</p>
    <p>Ano de publicação: {{ $livro->ano }}</p>
    @if ($livro->data_entrada)
        <p>Na biblioteca desde: {{ $livro->data_entrada->format('d/m/Y') }}</p>
    @endif
    @if ($livro->descricao)
        <p>{{ $livro->descricao }}</p>
    @endif

    @if ($livro->biblioteca)
        <p>Biblioteca:
            <a href="{{ route('bibliotecas.show', $livro->biblioteca) }}">{{ $livro->biblioteca->nome }}</a>
            ({{ $livro->biblioteca->cidade }})
        </p>
    @endif

    <p><a href="{{ route('livros.index') }}">Voltar aos livros</a></p>
@endsection
