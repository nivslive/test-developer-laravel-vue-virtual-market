<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use Illuminate\Http\JsonResponse;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $produtos = Produto::latest()->paginate(10);
        return response()->json($produtos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProdutoRequest $request): JsonResponse
    {
        $produto = Produto::create($request->validated());

        return response()->json([
            'message' => 'Produto criado com sucesso!',
            'data' => $produto
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Produto $produto): JsonResponse
    {
        return response()->json($produto);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProdutoRequest $request, Produto $produto): JsonResponse
    {
        $produto->update($request->validated());

        return response()->json([
            'message' => 'Produto atualizado com sucesso!',
            'data' => $produto
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produto $produto): JsonResponse
    {
        $produto->delete();

        return response()->json([
            'message' => 'Produto removido com sucesso!'
        ], 204);
    }
}
