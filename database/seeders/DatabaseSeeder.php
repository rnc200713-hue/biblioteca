<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Primeiro o lado «um»: os livros precisam dos ids das bibliotecas
        $this->call([
            BibliotecaSeeder::class,
            LivroSeeder::class,
        ]);
    }
}
