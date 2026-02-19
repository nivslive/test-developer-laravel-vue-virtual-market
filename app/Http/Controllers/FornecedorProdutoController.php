<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFornecedorProdutoRequest;
use App\Jobs\ProcessarVinculoProdutosFornecedor;
use Illuminate\Http\JsonResponse;

class FornecedorProdutoController extends Controller
{
    /**
     * Inicia o processo de vinculo em massa.
     */
    public function store(StoreFornecedorProdutoRequest $request): JsonResponse
    {
        $validated = $request->validated();
        
        ProcessarVinculoProdutosFornecedor::dispatch(
            $validated['fornecedor_id'],
            $validated['produtos'],
            'vincular'
        );

        return response()->json([
            'message' => 'Processo de vínculo iniciado. Isso será processado em segundo plano.',
        ], 202);
    }
}
