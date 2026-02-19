<template>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Fornecedores</h1>
            <router-link to="/fornecedores/create" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Novo Fornecedor
            </router-link>
        </div>

        <div v-if="loading" class="text-center py-4">Carregando...</div>

        <div v-else class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CNPJ</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="fornecedor in fornecedores" :key="fornecedor.id">
                        <td class="px-6 py-4 whitespace-nowrap">{{ fornecedor.id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ fornecedor.nome }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ fornecedor.email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ fornecedor.cnpj }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span :class="fornecedor.ativo ? 'text-green-600 bg-green-100' : 'text-red-600 bg-red-100'" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                                {{ fornecedor.ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <router-link :to="{ name: 'fornecedores.edit', params: { id: fornecedor.id } }" class="text-indigo-600 hover:text-indigo-900 mr-4">Editar</router-link>
                            <button @click="deleteFornecedor(fornecedor.id)" class="text-red-600 hover:text-red-900">Excluir</button>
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

const fornecedores = ref([]);
const loading = ref(true);

const fetchFornecedores = async () => {
    try {
        const response = await axios.get('/api/fornecedores');
        // Laravel paginate response structure: { data: [...], current_page: 1, ... }
        fornecedores.value = response.data.data ? response.data.data : response.data;
    } catch (error) {
        console.error('Erro ao buscar fornecedores:', error);
    } finally {
        loading.value = false;
    }
};

const deleteFornecedor = async (id) => {
    if (!confirm('Tem certeza que deseja excluir este fornecedor?')) return;
    
    try {
        await axios.delete(`/api/fornecedores/${id}`);
        fetchFornecedores();
    } catch (error) {
        console.error('Erro ao excluir:', error);
        alert('Erro ao excluir fornecedor');
    }
};

onMounted(fetchFornecedores);
</script>
