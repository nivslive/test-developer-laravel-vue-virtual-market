<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Produto;

class ProdutoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pode_listar_produtos(): void
    {
        Produto::factory()->count(5)->create();

        $response = $this->getJson('/api/produtos');

        $response->assertStatus(200)
                 ->assertJsonCount(5, 'data');
    }

    public function test_pode_criar_produto(): void
    {
        $dados = [
            'nome' => 'Produto Teste',
            'codigo' => 'PROD-123',
            'preco' => 99.90,
            'quantidade_estoque' => 10,
            'ativo' => true
        ];

        $response = $this->postJson('/api/produtos', $dados);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nome' => 'Produto Teste']);

        $this->assertDatabaseHas('produtos', ['codigo' => 'PROD-123']);
    }

    public function test_nao_pode_criar_produto_com_codigo_duplicado(): void
    {
        Produto::factory()->create(['codigo' => 'DUPLICADO']);

        $dados = [
            'nome' => 'Outro Produto',
            'codigo' => 'DUPLICADO',
            'preco' => 50.00,
            'quantidade_estoque' => 5,
            'ativo' => true
        ];

        $response = $this->postJson('/api/produtos', $dados);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['codigo']);
    }

    public function test_pode_atualizar_produto(): void
    {
        $produto = Produto::factory()->create();

        $dadosAtualizados = [
            'nome' => 'Nome Alterado',
            'preco' => 150.00
        ];

        $response = $this->putJson("/api/produtos/{$produto->id}", $dadosAtualizados);

        $response->assertStatus(200)
                 ->assertJsonFragment(['nome' => 'Nome Alterado', 'preco' => '150.00']);

        $this->assertDatabaseHas('produtos', ['id' => $produto->id, 'nome' => 'Nome Alterado']);
    }

    public function test_pode_deletar_produto(): void
    {
        $produto = Produto::factory()->create();

        $response = $this->deleteJson("/api/produtos/{$produto->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('produtos', ['id' => $produto->id]);
    }
}
