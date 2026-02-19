<?php

namespace App\Jobs;

use App\Models\Fornecedor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessarVinculoProdutosFornecedor implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $fornecedorId;
    protected $produtoIds;
    protected $acao; // 'vincular' ou 'desvincular'

    /**
     * Create a new job instance.
     */
    public function __construct(int $fornecedorId, array $produtoIds, string $acao = 'vincular')
    {
        $this->fornecedorId = $fornecedorId;
        $this->produtoIds = $produtoIds;
        $this->acao = $acao;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $fornecedor = Fornecedor::findOrFail($this->fornecedorId);

            if ($this->acao === 'vincular') {
                // syncWithoutDetaching para não remover os outros
                $fornecedor->produtos()->syncWithoutDetaching($this->produtoIds);
                Log::info("Produtos vinculados ao fornecedor {$this->fornecedorId}", ['produtos' => $this->produtoIds]);
            } elseif ($this->acao === 'desvincular') {
                $fornecedor->produtos()->detach($this->produtoIds);
                Log::info("Produtos desvinculados do fornecedor {$this->fornecedorId}", ['produtos' => $this->produtoIds]);
            }

        } catch (\Exception $e) {
            Log::error("Erro ao processar vinculo de produtos: " . $e->getMessage());
            // Aqui poderia lançar exceção para retry
            throw $e;
        }
    }
}
