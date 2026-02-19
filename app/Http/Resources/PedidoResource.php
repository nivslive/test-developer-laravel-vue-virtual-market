<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PedidoResource extends JsonResource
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
            'fornecedor' => new FornecedorResource($this->whenLoaded('fornecedor')),
            'total' => (float) $this->total,
            'total_formatado' => 'R$ ' . number_format($this->total, 2, ',', '.'),
            'status' => $this->status,
            'status_label' => ucfirst($this->status),
            'itens' => PedidoItemResource::collection($this->whenLoaded('itens')),
            'itens_count' => $this->itens_count ?? $this->itens->count(),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
