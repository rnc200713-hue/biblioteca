<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LivroController extends Controller
{
    public function index(Request $request): View
    {
        $genero = $request->query('genero');

        $livros = Livro::with('biblioteca')
            ->when($genero, fn ($q) => $q->where('genero', $genero))
            ->orderBy('titulo')
            ->get();

        return view('livros.index', [
            'livros' => $livros,
            'genero' => $genero,
            'generos' => Livro::distinct()->orderBy('genero')->pluck('genero'),
        ]);
    }

    public function show(Livro $livro): View
    {
        return view('livros.show', ['livro' => $livro->load('biblioteca')]);
    }
}
