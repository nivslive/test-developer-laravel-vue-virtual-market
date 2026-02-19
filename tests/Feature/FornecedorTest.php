<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Fornecedor;

class FornecedorTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Teste para listar fornecedores.
     */
    public function test_pode_listar_fornecedores(): void
    {
        Fornecedor::factory()->count(3)->create();

        $response = $this->getJson('/api/fornecedores');

        $response->assertStatus(200)
                 ->assertJsonCount(3, 'data');
    }

    /**
     * Teste para criar um fornecedor.
     */
    public function test_pode_criar_fornecedor(): void
    {
        $dados = [
            'nome' => 'Fornecedor Teste',
            'email' => 'teste@fornecedor.com',
            'cnpj' => '12.345.678/0001-99',
            'ativo' => true
        ];

        $response = $this->postJson('/api/fornecedores', $dados);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nome' => 'Fornecedor Teste']);

        $this->assertDatabaseHas('fornecedores', ['email' => 'teste@fornecedor.com']);
    }

    /**
     * Teste validação ao criar fornecedor.
     */
    public function test_nao_pode_criar_fornecedor_sem_campos_obrigatorios(): void
    {
        $response = $this->postJson('/api/fornecedores', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['nome', 'email', 'cnpj']);
    }

    /**
     * Teste para atualizar fornecedor.
     */
    public function test_pode_atualizar_fornecedor(): void
    {
        $fornecedor = Fornecedor::factory()->create();

        $dadosAtualizados = [
            'nome' => 'Nome Atualizado',
            'ativo' => false
        ];

        $response = $this->putJson("/api/fornecedores/{$fornecedor->id}", $dadosAtualizados);

        $response->assertStatus(200)
                 ->assertJsonFragment(['nome' => 'Nome Atualizado', 'ativo' => false]);

        $this->assertDatabaseHas('fornecedores', ['id' => $fornecedor->id, 'nome' => 'Nome Atualizado']);
    }

    /**
     * Teste para deletar fornecedor.
     */
    public function test_pode_deletar_fornecedor(): void
    {
        $fornecedor = Fornecedor::factory()->create();

        $response = $this->deleteJson("/api/fornecedores/{$fornecedor->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('fornecedores', ['id' => $fornecedor->id]);
    }
}
