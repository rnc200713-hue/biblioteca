<?php

namespace Database\Seeders;

use App\Models\Biblioteca;
use App\Models\Livro;
use Illuminate\Database\Seeder;

class LivroSeeder extends Seeder
{
    public function run(): void
    {
        $bibliotecas = Biblioteca::pluck('id', 'slug');

        $livros = [
            ['Os Maias', 'Eça de Queirós', 'romance', 1888, '2026-03-10', 'Crónica da decadência de uma família da alta burguesia lisboeta.', false, 'municipal-de-gaia'],
            ['Mensagem', 'Fernando Pessoa', 'poesia', 1934, '2026-05-22', 'Único livro de poesia em português publicado em vida por Pessoa.', false, 'municipal-de-gaia'],
            ['Memorial do Convento', 'José Saramago', 'romance', 1982, '2025-11-03', 'Amor, utopia e a construção do convento de Mafra.', false, 'municipal-de-gaia'],
            ['O Principezinho', 'Antoine de Saint-Exupéry', 'infantil', 1943, '2026-09-15', 'Um piloto perdido no deserto encontra um pequeno príncipe.', false, 'municipal-de-gaia'],
            ['Ensaio sobre a Cegueira', 'José Saramago', 'romance', 1995, '2026-08-01', 'Uma epidemia de cegueira branca abala a sociedade.', false, 'almeida-garrett'],
            ['Livro do Desassossego', 'Fernando Pessoa', 'prosa', 1982, '2026-01-18', null, true, 'almeida-garrett'],
            ['Viagens na Minha Terra', 'Almeida Garrett', 'prosa', 1846, '2026-04-27', 'Relato de uma viagem a Santarém, entre memória e ironia.', false, 'almeida-garrett'],
            ['A Cidade e as Serras', 'Eça de Queirós', 'romance', 1901, '2026-06-09', 'Jacinto troca Paris pela simplicidade da vida no campo.', false, 'almeida-garrett'],
            ['Sinais de Fogo', 'Jorge de Sena', 'romance', 1979, '2026-07-12', 'Romance de formação passado nos anos da guerra civil espanhola.', false, 'santa-maria-da-feira'],
            ['Os Lusíadas', 'Luís de Camões', 'poesia', 1572, '2026-10-05', 'A epopeia da viagem de Vasco da Gama à Índia.', false, 'santa-maria-da-feira'],
            ['Amor de Perdição', 'Camilo Castelo Branco', 'romance', 1862, '2025-12-20', 'A história trágica de Simão Botelho e Teresa de Albuquerque.', true, 'santa-maria-da-feira'],
            ['A Menina do Mar', 'Sophia de Mello Breyner', 'infantil', 1958, '2026-11-02', 'Conto sobre uma menina que vive no fundo do oceano.', false, 'santa-maria-da-feira'],
        ];

        foreach ($livros as [$titulo, $autor, $genero, $ano, $entrada, $descricao, $emprestado, $biblioteca]) {
            Livro::create([
                'titulo' => $titulo,
                'autor' => $autor,
                'genero' => $genero,
                'ano' => $ano,
                'data_entrada' => $entrada,
                'descricao' => $descricao,
                'emprestado' => $emprestado,
                'biblioteca_id' => $bibliotecas[$biblioteca],
            ]);
        }
    }
}
