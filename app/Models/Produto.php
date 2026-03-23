<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    // Informa qual entidade do banco este modelo deve representar
    protected $table = 'produtos';

    // Define os campos que podem ser manipulados com segurança
    protected $fillable = [
        'nome',
        'categoria',
        'quantidade',
        'preco'
    ];
}