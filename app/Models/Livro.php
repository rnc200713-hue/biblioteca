<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['titulo', 'autor', 'genero', 'ano', 'data_entrada', 'descricao', 'emprestado', 'biblioteca_id'])]
class Livro extends Model
{
    protected function casts(): array
    {
        return [
            'emprestado' => 'boolean',
            'data_entrada' => 'date',
        ];
    }

    public function biblioteca(): BelongsTo
    {
        return $this->belongsTo(Biblioteca::class);
    }
}
