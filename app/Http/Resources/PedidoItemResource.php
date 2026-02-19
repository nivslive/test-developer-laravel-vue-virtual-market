<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PedidoItemResource extends JsonResource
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
            'produto' => new ProdutoResource($this->whenLoaded('produto')),
            'quantidade' => (int) $this->quantidade,
            'preco_unitario' => (float) $this->preco_unitario,
            'preco_unitario_formatado' => 'R$ ' . number_format($this->preco_unitario, 2, ',', '.'),
            'total' => (float) $this->total,
            'total_formatado' => 'R$ ' . number_format($this->total, 2, ',', '.'),
        ];
    }
}
