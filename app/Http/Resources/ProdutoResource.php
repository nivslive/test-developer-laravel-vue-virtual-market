<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdutoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'codigo' => $this->codigo,
            'preco' => (float) $this->preco,
            'preco_formatado' => 'R$ ' . number_format($this->preco, 2, ',', '.'),
            'quantidade_estoque' => (int) $this->quantidade_estoque,
            'ativo' => $this->ativo,
            'status_label' => $this->ativo ? 'Ativo' : 'Inativo',
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
