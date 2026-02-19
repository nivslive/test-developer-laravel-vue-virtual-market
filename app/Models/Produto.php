<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Produto extends Model
{
    use HasFactory;

    protected $table = 'produtos';

    protected $fillable = [
        'nome',
        'codigo',
        'preco',
        'quantidade_estoque',
        'ativo'
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'quantidade_estoque' => 'integer',
        'ativo' => 'boolean',
    ];

    public function fornecedores(): BelongsToMany
    {
        return $this->belongsToMany(Fornecedor::class, 'fornecedor_produto');
    }
}
