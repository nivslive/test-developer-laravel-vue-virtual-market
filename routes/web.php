<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\FornecedorProdutoController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('api')->group(function () {
    Route::apiResource('fornecedores', FornecedorController::class)->parameters([
        'fornecedores' => 'fornecedor'
    ]);
    Route::apiResource('produtos', ProdutoController::class)->parameters([
        'produtos' => 'produto'
    ]);
    
    // Rota para vínculo em massa
    Route::post('fornecedores/vincular-produtos', [FornecedorProdutoController::class, 'store']);
});
