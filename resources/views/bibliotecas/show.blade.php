@extends('layouts.app')

@section('titulo', $biblioteca->nome)

@section('conteudo')
    <h1>{{ $biblioteca->nome }}</h1>
    <p>{{ $biblioteca->cidade }}
        @if ($biblioteca->telefone) · Tel. {{ $biblioteca->telefone }} @endif
    </p>

    <h2>Livros desta biblioteca</h2>
    <div class="grelha">
        @forelse ($livros as $livro)
            <x-cartao-livro :livro="$livro->setRelation('biblioteca', $biblioteca)" />
        @empty
            <x-alerta>Esta biblioteca não tem livros registados.</x-alerta>
        @endforelse
    </div>
@endsection
