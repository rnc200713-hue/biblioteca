<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'slug', 'cidade', 'telefone'])]
class Biblioteca extends Model
{
    public function livros(): HasMany
    {
        return $this->hasMany(Livro::class);
    }
}
