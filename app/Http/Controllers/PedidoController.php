<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Fornecedor;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $pedidos = Pedido::with('fornecedor', 'itens.produto')->latest()->paginate(10);
        return response()->json($pedidos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePedidoRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Verificar se fornecedor existe
        $fornecedor = Fornecedor::findOrFail($validated['fornecedor_id']);

        try {
            DB::beginTransaction();

            $pedido = Pedido::create([
                'fornecedor_id' => $fornecedor->id,
                'status' => 'pendente',
                'total' => 0
            ]);

            $totalPedido = 0;

            foreach ($validated['itens'] as $item) {
                $produto = Produto::findOrFail($item['produto_id']);

                // Validar se produto está ativo
                if (!$produto->ativo) {
                    throw new \Exception("Produto {$produto->nome} está inativo e não pode ser adicionado.");
                }

                // Validar vínculo com fornecedor
                if (!$fornecedor->produtos()->where('produtos.id', $produto->id)->exists()) {
                    throw new \Exception("Produto {$produto->nome} não pertence ao fornecedor selecionado.");
                }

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

            DB::commit();

            return response()->json([
                'message' => 'Pedido criado com sucesso!',
                'data' => $pedido->load('itens')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pedido $pedido): JsonResponse
    {
        return response()->json($pedido->load('fornecedor', 'itens.produto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePedidoRequest $request, Pedido $pedido): JsonResponse
    {
        $pedido->update($request->validated());

        return response()->json([
            'message' => 'Pedido atualizado com sucesso!',
            'data' => $pedido
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pedido $pedido): JsonResponse
    {
        $pedido->delete();

        return response()->json([
            'message' => 'Pedido removido com sucesso!'
        ], 204);
    }
}
