import { createRouter, createWebHistory } from 'vue-router';
import FornecedorIndex from '../components/Fornecedor/Index.vue';
import FornecedorForm from '../components/Fornecedor/Form.vue';

const routes = [
    {
        path: '/',
        redirect: '/fornecedores'
    },
    {
        path: '/fornecedores',
        name: 'fornecedores.index',
        component: FornecedorIndex
    },
    {
        path: '/fornecedores/create',
        name: 'fornecedores.create',
        component: FornecedorForm
    },
    {
        path: '/fornecedores/:id/edit',
        name: 'fornecedores.edit',
        component: FornecedorForm,
        props: true
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

export default router;
