<?php

namespace App\Services;

use App\Models\Pedido;
use App\Models\Fornecedor;
use App\Models\Produto;
use Illuminate\Support\Facades\DB;
use Exception;

class PedidoService
{
    /**
     * Cria um novo pedido com seus itens.
     *
     * @param array $dados
     * @return Pedido
     * @throws Exception
     */
    public function criarPedido(array $dados): Pedido
    {
        return DB::transaction(function () use ($dados) {
            $fornecedor = Fornecedor::findOrFail($dados['fornecedor_id']);

            $pedido = Pedido::create([
                'fornecedor_id' => $fornecedor->id,
                'status' => 'pendente',
                'total' => 0 // Será atualizado após inserir itens
            ]);

            $totalPedido = 0;

            foreach ($dados['itens'] as $item) {
                $produto = Produto::findOrFail($item['produto_id']);
                
                $this->validarProdutoParaPedido($produto, $fornecedor);

                $totalItem = $produto->preco * $item['quantidade'];
                $totalPedido += $totalItem;

                $pedido->itens()->create([
                    'produto_id' => $produto->id,
                    'quantidade' => $item['quantidade'],
                    'preco_unitario' => $produto->preco,
                    'total' => $totalItem
                ]);
            }

            $pedido->update(['total' => $totalPedido]);

            return $pedido->load('itens.produto', 'fornecedor');
        });
    }

    /**
     * Valida se o produto pode ser adicionado ao pedido deste fornecedor.
     *
     * @param Produto $produto
     * @param Fornecedor $fornecedor
     * @throws Exception
     */
    private function validarProdutoParaPedido(Produto $produto, Fornecedor $fornecedor): void
    {
        if (!$produto->ativo) {
            throw new Exception("O produto '{$produto->nome}' está inativo e não pode ser vendido.");
        }

        // Verifica se existe o vínculo na tabela pivô
        $vinculoExiste = $fornecedor->produtos()
            ->where('produtos.id', $produto->id)
            ->exists();

        if (!$vinculoExiste) {
            throw new Exception("O produto '{$produto->nome}' não é fornecido pelo fornecedor selecionado.");
        }
    }
}
