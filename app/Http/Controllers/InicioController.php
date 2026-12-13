<?php

namespace App\Http\Controllers;

use App\Models\Biblioteca;
use App\Models\Livro;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(): View
    {
        return view('inicio', [
            'bibliotecas' => Biblioteca::withCount('livros')->orderBy('nome')->get(),
            'recentes' => Livro::with('biblioteca')
                ->where('emprestado', false)
                ->latest()
                ->limit(3)
                ->get(),
        ]);
    }
}
