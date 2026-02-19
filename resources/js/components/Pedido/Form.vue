<template>
    <div class="p-6 max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Novo Pedido</h1>
            <router-link to="/pedidos" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Voltar
            </router-link>
        </div>

        <form @submit.prevent="save" class="bg-white p-6 rounded shadow">
            <!-- Seleção de Fornecedor -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Fornecedor</label>
                <select v-model="form.fornecedor_id" @change="onFornecedorChange" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <option value="" disabled>Selecione um fornecedor</option>
                    <option v-for="fornecedor in fornecedores" :key="fornecedor.id" :value="fornecedor.id">
                        {{ fornecedor.nome }} ({{ fornecedor.cnpj }})
                    </option>
                </select>
                <p v-if="!form.fornecedor_id" class="text-sm text-gray-500 mt-1">Selecione um fornecedor para ver os produtos disponíveis.</p>
            </div>

            <!-- Adição de Itens -->
            <div v-if="form.fornecedor_id" class="mb-6 border-t pt-4">
                <h3 class="text-lg font-semibold mb-4">Adicionar Itens</h3>
                
                <div class="flex gap-4 mb-4 items-end bg-gray-50 p-4 rounded">
                    <div class="flex-1">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Produto</label>
                        <select v-model="itemTemp.produto_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <option value="" disabled>Selecione um produto</option>
                            <option v-for="produto in produtosDisponiveis" :key="produto.id" :value="produto.id">
                                {{ produto.nome }} - R$ {{ produto.preco }} (Estoque: {{ produto.quantidade_estoque }})
                            </option>
                        </select>
                    </div>
                    <div class="w-32">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Quantidade</label>
                        <input v-model.number="itemTemp.quantidade" type="number" min="1" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <button type="button" @click="adicionarItem" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 mb-[1px]">
                        Adicionar
                    </button>
                </div>

                <!-- Lista de Itens -->
                <div v-if="form.itens.length > 0">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Produto</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Qtd</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Unitário</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-4 py-2"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="(item, index) in form.itens" :key="index">
                                <td class="px-4 py-2">{{ getProdutoNome(item.produto_id) }}</td>
                                <td class="px-4 py-2">{{ item.quantidade }}</td>
                                <td class="px-4 py-2">R$ {{ getProdutoPreco(item.produto_id) }}</td>
                                <td class="px-4 py-2 font-bold">R$ {{ (getProdutoPreco(item.produto_id) * item.quantidade).toFixed(2) }}</td>
                                <td class="px-4 py-2 text-right">
                                    <button @click="removerItem(index)" type="button" class="text-red-600 hover:text-red-900">Remover</button>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-100 font-bold">
                                <td colspan="3" class="px-4 py-2 text-right">Total do Pedido:</td>
                                <td class="px-4 py-2">R$ {{ totalPedido.toFixed(2) }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <p v-else class="text-gray-500 text-center py-4">Nenhum item adicionado.</p>
            </div>

            <div class="flex items-center justify-end mt-6 border-t pt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline" :disabled="loading || form.itens.length === 0">
                    {{ loading ? 'Processando...' : 'Finalizar Pedido' }}
                </button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const loading = ref(false);
const fornecedores = ref([]);
const produtosTodos = ref([]); // Todos os produtos do sistema (idealmente filtraria no backend, mas pra MVP ok)
const produtosDoFornecedor = ref([]); // Produtos vinculados ao fornecedor selecionado (simulação frontend ou endpoint específico)

const form = ref({
    fornecedor_id: '',
    itens: []
});

const itemTemp = ref({
    produto_id: '',
    quantidade: 1
});

// Carregar dados iniciais
onMounted(async () => {
    try {
        const [resFornecedores, resProdutos] = await Promise.all([
            axios.get('/api/fornecedores'),
            axios.get('/api/produtos')
        ]);
        fornecedores.value = resFornecedores.data.data;
        produtosTodos.value = resProdutos.data.data;
    } catch (error) {
        console.error('Erro ao carregar dados:', error);
    }
});

// Filtrar produtos quando seleciona fornecedor
// Nota: Em um sistema real, chamariamos um endpoint /api/fornecedores/{id}/produtos
// Como não criamos esse endpoint específico ainda, vamos assumir que o usuário deve saber quais produtos
// Mas para UX, vamos filtrar se tivermos essa informação. 
// Para simplificar e garantir funcionalidade, vamos permitir selecionar qualquer produto ATIVO 
// e deixar o backend validar o vínculo (conforme requisito), mas idealmente o frontend já filtraria.
// Vamos mostrar todos os produtos ativos por enquanto.
const produtosDisponiveis = computed(() => {
    return produtosTodos.value.filter(p => p.ativo);
});

const onFornecedorChange = () => {
    form.value.itens = []; // Limpar itens ao trocar fornecedor
};

const adicionarItem = () => {
    if (!itemTemp.value.produto_id || itemTemp.value.quantidade < 1) return;

    const produto = produtosTodos.value.find(p => p.id === itemTemp.value.produto_id);
    if (!produto) return;

    // Verificar se já existe na lista
    const index = form.value.itens.findIndex(i => i.produto_id === itemTemp.value.produto_id);
    if (index >= 0) {
        form.value.itens[index].quantidade += itemTemp.value.quantidade;
    } else {
        form.value.itens.push({ ...itemTemp.value });
    }

    // Resetar temp
    itemTemp.value.produto_id = '';
    itemTemp.value.quantidade = 1;
};

const removerItem = (index) => {
    form.value.itens.splice(index, 1);
};

const getProdutoNome = (id) => {
    const p = produtosTodos.value.find(prod => prod.id === id);
    return p ? p.nome : 'Desconhecido';
};

const getProdutoPreco = (id) => {
    const p = produtosTodos.value.find(prod => prod.id === id);
    return p ? parseFloat(p.preco).toFixed(2) : '0.00';
};

const totalPedido = computed(() => {
    return form.value.itens.reduce((acc, item) => {
        const p = produtosTodos.value.find(prod => prod.id === item.produto_id);
        const preco = p ? parseFloat(p.preco) : 0;
        return acc + (preco * item.quantidade);
    }, 0);
});

const save = async () => {
    loading.value = true;
    try {
        await axios.post('/api/pedidos', form.value);
        router.push('/pedidos');
    } catch (error) {
        console.error('Erro ao criar pedido:', error);
        const msg = error.response?.data?.message || 'Erro ao criar pedido.';
        alert(msg);
    } finally {
        loading.value = false;
    }
};
</script>
