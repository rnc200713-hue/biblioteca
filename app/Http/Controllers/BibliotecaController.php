<?php

namespace App\Http\Controllers;

use App\Models\Biblioteca;
use Illuminate\View\View;

class BibliotecaController extends Controller
{
    public function show(Biblioteca $biblioteca): View
    {
        return view('bibliotecas.show', [
            'biblioteca' => $biblioteca,
            'livros' => $biblioteca->livros()->orderBy('titulo')->get(),
        ]);
    }
}
