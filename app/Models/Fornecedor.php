<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fornecedor extends Model
{
    use HasFactory;

    protected $table = 'fornecedores';

    protected $fillable = [
        'nome',
        'email',
        'cnpj',
        'ativo'
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];
}
