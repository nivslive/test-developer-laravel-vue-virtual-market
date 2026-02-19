<template>
    <div class="p-6 max-w-2xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">{{ isEditing ? 'Editar' : 'Novo' }} Fornecedor</h1>
            <router-link to="/fornecedores" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Voltar
            </router-link>
        </div>

        <form @submit.prevent="save" class="bg-white p-6 rounded shadow">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nome</label>
                <input v-model="form.nome" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input v-model="form.email" type="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">CNPJ</label>
                <input v-model="form.cnpj" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input v-model="form.ativo" type="checkbox" class="form-checkbox h-5 w-5 text-blue-600">
                    <span class="ml-2 text-gray-700">Ativo</span>
                </label>
            </div>

            <div class="flex items-center justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline" :disabled="loading">
                    {{ loading ? 'Salvando...' : 'Salvar' }}
                </button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const isEditing = computed(() => !!route.params.id);
const loading = ref(false);

const form = ref({
    nome: '',
    email: '',
    cnpj: '',
    ativo: true
});

onMounted(async () => {
    if (isEditing.value) {
        loading.value = true;
        try {
            const response = await axios.get(`/api/fornecedores/${route.params.id}`);
            form.value = response.data;
            // Garantir que ativo seja booleano
            form.value.ativo = !!form.value.ativo;
        } catch (error) {
            console.error('Erro ao carregar fornecedor:', error);
            alert('Erro ao carregar dados do fornecedor');
        } finally {
            loading.value = false;
        }
    }
});

const save = async () => {
    loading.value = true;
    try {
        if (isEditing.value) {
            await axios.put(`/api/fornecedores/${route.params.id}`, form.value);
        } else {
            await axios.post('/api/fornecedores', form.value);
        }
        router.push('/fornecedores');
    } catch (error) {
        console.error('Erro ao salvar:', error);
        alert('Erro ao salvar fornecedor. Verifique os dados.');
    } finally {
        loading.value = false;
    }
};
</script>
