<template>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Pedidos</h1>
            <router-link to="/pedidos/create" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Novo Pedido
            </router-link>
        </div>

        <div v-if="loading" class="text-center py-4">Carregando...</div>

        <div v-else class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-100 border-b">
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fornecedor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Itens</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-for="pedido in pedidos" :key="pedido.id">
                        <td class="px-6 py-4 whitespace-nowrap">#{{ pedido.id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ pedido.fornecedor?.nome }}</td>
                        <td class="px-6 py-4 whitespace-nowrap font-bold">R$ {{ parseFloat(pedido.total).toFixed(2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span :class="{
                                'bg-yellow-100 text-yellow-800': pedido.status === 'pendente',
                                'bg-green-100 text-green-800': pedido.status === 'aprovado',
                                'bg-red-100 text-red-800': pedido.status === 'cancelado'
                            }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full capitalize">
                                {{ pedido.status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ pedido.itens?.length || 0 }} itens
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ new Date(pedido.created_at).toLocaleDateString() }}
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

const pedidos = ref([]);
const loading = ref(true);

const fetchPedidos = async () => {
    try {
        const response = await axios.get('/api/pedidos');
        pedidos.value = response.data.data ? response.data.data : response.data;
    } catch (error) {
        console.error('Erro ao buscar pedidos:', error);
    } finally {
        loading.value = false;
    }
};

onMounted(fetchPedidos);
</script>
