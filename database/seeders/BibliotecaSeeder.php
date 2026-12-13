<?php

namespace Database\Seeders;

use App\Models\Biblioteca;
use Illuminate\Database\Seeder;

class BibliotecaSeeder extends Seeder
{
    public function run(): void
    {
        Biblioteca::create([
            'nome' => 'Biblioteca Municipal de Gaia',
            'slug' => 'municipal-de-gaia',
            'cidade' => 'Vila Nova de Gaia',
            'telefone' => '220000001',
        ]);

        Biblioteca::create([
            'nome' => 'Biblioteca Almeida Garrett',
            'slug' => 'almeida-garrett',
            'cidade' => 'Porto',
            'telefone' => '220000002',
        ]);

        Biblioteca::create([
            'nome' => 'Biblioteca de Santa Maria da Feira',
            'slug' => 'santa-maria-da-feira',
            'cidade' => 'Santa Maria da Feira',
            'telefone' => null,
        ]);
    }
}
