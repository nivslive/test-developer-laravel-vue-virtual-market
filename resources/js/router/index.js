import { createRouter, createWebHistory } from 'vue-router';
import FornecedorIndex from '../components/Fornecedor/Index.vue';
import FornecedorForm from '../components/Fornecedor/Form.vue';
import ProdutoIndex from '../components/Produto/Index.vue';
import ProdutoForm from '../components/Produto/Form.vue';
import PedidoIndex from '../components/Pedido/Index.vue';
import PedidoForm from '../components/Pedido/Form.vue';

const routes = [
    {
        path: '/',
        redirect: '/pedidos' // Mudando para pedidos ser a home
    },
    // Fornecedores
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
    },
    // Produtos
    {
        path: '/produtos',
        name: 'produtos.index',
        component: ProdutoIndex
    },
    {
        path: '/produtos/create',
        name: 'produtos.create',
        component: ProdutoForm
    },
    {
        path: '/produtos/:id/edit',
        name: 'produtos.edit',
        component: ProdutoForm,
        props: true
    },
    // Pedidos
    {
        path: '/pedidos',
        name: 'pedidos.index',
        component: PedidoIndex
    },
    {
        path: '/pedidos/create',
        name: 'pedidos.create',
        component: PedidoForm
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes
});

export default router;
