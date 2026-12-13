<?php

use App\Http\Controllers\BibliotecaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\LivroController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InicioController::class, 'index'])->name('inicio');

Route::get('/livros', [LivroController::class, 'index'])
    ->name('livros.index');
Route::get('/livros/{livro}', [LivroController::class, 'show'])
    ->whereNumber('livro')
    ->name('livros.show');

Route::get('/bibliotecas/{biblioteca:slug}', [BibliotecaController::class, 'show'])
    ->name('bibliotecas.show');

Route::fallback(fn () => response()->view('errors.404', [], 404));
