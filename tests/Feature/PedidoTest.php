<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Fornecedor;
use App\Models\Produto;
use App\Models\Pedido;

class PedidoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pode_criar_pedido_com_itens_validos(): void
    {
        $fornecedor = Fornecedor::factory()->create();
        $produto = Produto::factory()->create(['preco' => 100.00, 'ativo' => true]);
        
        // Vincular produto ao fornecedor
        $fornecedor->produtos()->attach($produto->id);

        $dados = [
            'fornecedor_id' => $fornecedor->id,
            'itens' => [
                [
                    'produto_id' => $produto->id,
                    'quantidade' => 2
                ]
            ]
        ];

        $response = $this->postJson('/api/pedidos', $dados);

        // O total pode vir como string "200.00" ou float 200.00, dependendo do cast
        // Como o JSON retorna "200.00" (string) e testamos com float, pode dar erro no assertJsonFragment estrito
        $response->assertStatus(201)
                 ->assertJsonFragment(['total' => '200.00']); 

        $this->assertDatabaseHas('pedidos', ['fornecedor_id' => $fornecedor->id, 'total' => 200.00]);
        $this->assertDatabaseHas('pedido_items', ['produto_id' => $produto->id, 'quantidade' => 2]);
    }

    public function test_nao_pode_criar_pedido_com_produto_nao_vinculado(): void
    {
        $fornecedor = Fornecedor::factory()->create();
        $produto = Produto::factory()->create(['ativo' => true]);
        
        // Produto NÃO vinculado ao fornecedor

        $dados = [
            'fornecedor_id' => $fornecedor->id,
            'itens' => [
                [
                    'produto_id' => $produto->id,
                    'quantidade' => 1
                ]
            ]
        ];

        $response = $this->postJson('/api/pedidos', $dados);

        $response->assertStatus(422);
    }

    public function test_nao_pode_criar_pedido_com_produto_inativo(): void
    {
        $fornecedor = Fornecedor::factory()->create();
        $produto = Produto::factory()->create(['ativo' => false]);
        
        $fornecedor->produtos()->attach($produto->id);

        $dados = [
            'fornecedor_id' => $fornecedor->id,
            'itens' => [
                [
                    'produto_id' => $produto->id,
                    'quantidade' => 1
                ]
            ]
        ];

        $response = $this->postJson('/api/pedidos', $dados);

        $response->assertStatus(422);
    }
}
