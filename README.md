# Biblioteca

Trabalho Prático 01 de Programação Web - Servidor I (CTeSP DWDM, ISLA).

- **Tema:** biblioteca (livros e bibliotecas)
- **Autor:** Tiago Reis, número a22507469
- **Tecnologias:** Laravel 13, PHP 8.5, SQLite, Blade

Site público com a listagem de livros (filtro por género), o detalhe de cada livro
e a página de cada biblioteca com os seus livros. Relação 1:N: uma biblioteca tem muitos livros.

## Como correr a partir de um clone

```
git clone <url-do-repositorio>
cd <pasta-do-projeto>
composer install
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Abrir http://127.0.0.1:8000.

O ficheiro da base de dados (`database.sqlite`) e o `.env` não estão no repositório:
criam-se com os comandos acima.
