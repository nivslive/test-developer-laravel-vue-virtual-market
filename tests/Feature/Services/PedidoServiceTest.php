<?php

namespace Tests\Feature\Services;

use App\Models\Fornecedor;
use App\Models\Pedido;
use App\Models\Produto;
use App\Services\PedidoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Exception;

class PedidoServiceTest extends TestCase
{
    use RefreshDatabase;

    private PedidoService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(PedidoService::class);
    }

    public function test_deve_criar_pedido_com_sucesso_e_calcular_total(): void
    {
        $fornecedor = Fornecedor::factory()->create();
        $produto1 = Produto::factory()->create(['preco' => 50.00, 'ativo' => true]);
        $produto2 = Produto::factory()->create(['preco' => 30.00, 'ativo' => true]);

        $fornecedor->produtos()->attach([$produto1->id, $produto2->id]);

        $dados = [
            'fornecedor_id' => $fornecedor->id,
            'itens' => [
                ['produto_id' => $produto1->id, 'quantidade' => 2], // 100.00
                ['produto_id' => $produto2->id, 'quantidade' => 1], // 30.00
            ]
        ];

        $pedido = $this->service->criarPedido($dados);

        $this->assertInstanceOf(Pedido::class, $pedido);
        $this->assertEquals(130.00, $pedido->total);
        $this->assertCount(2, $pedido->itens);
        $this->assertEquals('pendente', $pedido->status);
    }

    public function test_deve_lancar_excecao_se_produto_inativo(): void
    {
        $fornecedor = Fornecedor::factory()->create();
        $produto = Produto::factory()->create(['ativo' => false]);
        $fornecedor->produtos()->attach($produto->id);

        $dados = [
            'fornecedor_id' => $fornecedor->id,
            'itens' => [['produto_id' => $produto->id, 'quantidade' => 1]]
        ];

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("O produto '{$produto->nome}' está inativo e não pode ser vendido.");

        $this->service->criarPedido($dados);
    }

    public function test_deve_lancar_excecao_se_produto_nao_vinculado(): void
    {
        $fornecedor = Fornecedor::factory()->create();
        $produto = Produto::factory()->create(['ativo' => true]);
        // Não vincula produto ao fornecedor

        $dados = [
            'fornecedor_id' => $fornecedor->id,
            'itens' => [['produto_id' => $produto->id, 'quantidade' => 1]]
        ];

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("O produto '{$produto->nome}' não é fornecido pelo fornecedor selecionado.");

        $this->service->criarPedido($dados);
    }

    public function test_deve_fazer_rollback_se_erro_ocorrer_no_segundo_item(): void
    {
        $fornecedor = Fornecedor::factory()->create();
        $produto1 = Produto::factory()->create(['ativo' => true]);
        $produto2 = Produto::factory()->create(['ativo' => false]); // Vai falhar

        $fornecedor->produtos()->attach([$produto1->id, $produto2->id]);

        $dados = [
            'fornecedor_id' => $fornecedor->id,
            'itens' => [
                ['produto_id' => $produto1->id, 'quantidade' => 1],
                ['produto_id' => $produto2->id, 'quantidade' => 1], // Falha aqui
            ]
        ];

        try {
            $this->service->criarPedido($dados);
        } catch (Exception $e) {
            // Ignora exceção esperada
        }

        // Verifica se nada foi salvo no banco (transação funcionou)
        $this->assertDatabaseCount('pedidos', 0);
        $this->assertDatabaseCount('pedido_items', 0);
    }
}
