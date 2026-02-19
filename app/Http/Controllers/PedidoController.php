<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Services\PedidoService;
use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use App\Http\Resources\PedidoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PedidoController extends Controller
{
    protected PedidoService $pedidoService;

    public function __construct(PedidoService $pedidoService)
    {
        $this->pedidoService = $pedidoService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $pedidos = Pedido::with('fornecedor', 'itens.produto')->latest()->paginate(10);
        return PedidoResource::collection($pedidos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePedidoRequest $request): JsonResponse|PedidoResource
    {
        try {
            $pedido = $this->pedidoService->criarPedido($request->validated());

            return PedidoResource::make($pedido)
                ->additional(['message' => 'Pedido criado com sucesso!'])
                ->response()
                ->setStatusCode(201);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pedido $pedido): PedidoResource
    {
        return new PedidoResource($pedido->load('fornecedor', 'itens.produto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePedidoRequest $request, Pedido $pedido): PedidoResource
    {
        $pedido->update($request->validated());

        return PedidoResource::make($pedido)
            ->additional(['message' => 'Pedido atualizado com sucesso!']);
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
