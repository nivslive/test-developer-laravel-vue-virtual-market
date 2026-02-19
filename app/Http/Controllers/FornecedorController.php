<?php

namespace App\Http\Controllers;

use App\Models\Fornecedor;
use App\Http\Requests\StoreFornecedorRequest;
use App\Http\Requests\UpdateFornecedorRequest;
use Illuminate\Http\JsonResponse;

class FornecedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $fornecedores = Fornecedor::latest()->paginate(10);
        return response()->json($fornecedores);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFornecedorRequest $request): JsonResponse
    {
        $fornecedor = Fornecedor::create($request->validated());

        return response()->json([
            'message' => 'Fornecedor criado com sucesso!',
            'data' => $fornecedor
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Fornecedor $fornecedor): JsonResponse
    {
        return response()->json($fornecedor);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFornecedorRequest $request, Fornecedor $fornecedor): JsonResponse
    {
        $fornecedor->update($request->validated());

        return response()->json([
            'message' => 'Fornecedor atualizado com sucesso!',
            'data' => $fornecedor
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fornecedor $fornecedor): JsonResponse
    {
        $fornecedor->delete();

        return response()->json([
            'message' => 'Fornecedor removido com sucesso!'
        ], 204); // 204 No Content é padrão, mas se quisermos msg json, melhor 200
    }
}
