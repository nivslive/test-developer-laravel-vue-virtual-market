<template>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Produtos</h1>
            <router-link to="/produtos/create" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Novo Produto
            </router-link>
        </div>

        <div v-if="loading" class="text-center py-4">Carregando...</div>

        <div v-else class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preço</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estoque</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="produto in produtos" :key="produto.id">
                        <td class="px-6 py-4 whitespace-nowrap">{{ produto.id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap font-mono text-sm">{{ produto.codigo }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ produto.nome }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">R$ {{ parseFloat(produto.preco).toFixed(2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ produto.quantidade_estoque }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span :class="produto.ativo ? 'text-green-600 bg-green-100' : 'text-red-600 bg-red-100'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                {{ produto.ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <router-link :to="{ name: 'produtos.edit', params: { id: produto.id } }" class="text-indigo-600 hover:text-indigo-900 mr-4">Editar</router-link>
                            <button @click="deleteProduto(produto.id)" class="text-red-600 hover:text-red-900">Excluir</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const produtos = ref([]);
const loading = ref(true);

const fetchProdutos = async () => {
    try {
        const response = await axios.get('/api/produtos');
        produtos.value = response.data.data ? response.data.data : response.data;
    } catch (error) {
        console.error('Erro ao buscar produtos:', error);
    } finally {
        loading.value = false;
    }
};

const deleteProduto = async (id) => {
    if (!confirm('Tem certeza que deseja excluir este produto?')) return;
    
    try {
        await axios.delete(`/api/produtos/${id}`);
        fetchProdutos();
    } catch (error) {
        console.error('Erro ao excluir:', error);
        alert('Erro ao excluir produto');
    }
};

onMounted(fetchProdutos);
</script>
