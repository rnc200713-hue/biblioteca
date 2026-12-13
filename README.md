Biblioteca

Trabalho Prático 01 · Programação Web - Servidor I · CTeSP DWDM, ISLA



| | |

|---|---|

| Autor | Rodrigo Costa (a22506054) |

| Tema | Biblioteca: livros e bibliotecas |

| Tecnologias | Laravel 13, PHP 8.5, SQLite, Blade |



Sobre o projeto

Site público para consultar o catálogo de várias bibliotecas. Cada livro tem título, autor, género, ano de publicação, data de entrada e estado (disponível ou emprestado).



A base de dados tem uma relação 1:N: uma biblioteca tem muitos livros.



Páginas

| Rota | O que mostra |

|---|---|

| / | Página inicial com livros disponíveis e lista de bibliotecas |

| /livros | Todos os livros, com filtro por género (/livros?genero=romance) |

| /livros/{id} | Detalhe de um livro |

| /bibliotecas/{slug} | Dados de uma biblioteca e os seus livros |



Requisitos

PHP 8.3 ou superior, com as extensões fileinfo, pdo\_sqlite, sqlite3, mbstring, openssl, curl e zip

Composer

Node.js e npm (só para o npm run build)



Como instalar e correr

git clone https://github.com/rnc200713-hue/biblioteca.git

cd biblioteca

composer install

copy .env.example .env

php artisan key:generate

New-Item database\\database.sqlite -ItemType File

php artisan migrate:fresh --seed

npm install

npm run build

php artisan serve





Depois abrir http://127.0.0.1:8000/.



O .env e o ficheiro database.sqlite não estão no repositório. Criam-se com os comandos acima.



Estrutura

app/Models: modelos Biblioteca e Livro

app/Http/Controllers: controladores das páginas

database/migrations e database/seeders: tabelas e dados de exemplo (3 bibliotecas, 12 livros)

resources/views: páginas Blade, com o componente cartao-livro reutilizado nas listagens

public/css/app.css: estilos do site

