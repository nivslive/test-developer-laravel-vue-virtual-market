<template>
    <div class="p-6 max-w-2xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">{{ isEditing ? 'Editar' : 'Novo' }} Produto</h1>
            <router-link to="/produtos" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                Voltar
            </router-link>
        </div>

        <form @submit.prevent="save" class="bg-white p-6 rounded shadow">
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-4 col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nome</label>
                    <input v-model="form.nome" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Código</label>
                    <input v-model="form.codigo" type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Preço</label>
                    <input v-model="form.preco" type="number" step="0.01" min="0" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Estoque</label>
                    <input v-model="form.quantidade_estoque" type="number" min="0" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                </div>

                <div class="mb-6 flex items-end pb-2">
                    <label class="flex items-center cursor-pointer">
                        <input v-model="form.ativo" type="checkbox" class="form-checkbox h-5 w-5 text-blue-600">
                        <span class="ml-2 text-gray-700 select-none">Ativo</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end mt-4">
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
    codigo: '',
    preco: '',
    quantidade_estoque: 0,
    ativo: true
});

onMounted(async () => {
    if (isEditing.value) {
        loading.value = true;
        try {
            const response = await axios.get(`/api/produtos/${route.params.id}`);
            form.value = response.data;
            // Garantir tipos corretos
            form.value.ativo = !!form.value.ativo;
            form.value.preco = parseFloat(form.value.preco);
        } catch (error) {
            console.error('Erro ao carregar produto:', error);
            alert('Erro ao carregar dados do produto');
        } finally {
            loading.value = false;
        }
    }
});

const save = async () => {
    loading.value = true;
    try {
        if (isEditing.value) {
            await axios.put(`/api/produtos/${route.params.id}`, form.value);
        } else {
            await axios.post('/api/produtos', form.value);
        }
        router.push('/produtos');
    } catch (error) {
        console.error('Erro ao salvar:', error);
        alert('Erro ao salvar produto. Verifique se o código já existe.');
    } finally {
        loading.value = false;
    }
};
</script>
