import { describe, it, expect, vi, beforeEach } from 'vitest';
import { mount, flushPromises } from '@vue/test-utils';
import PedidoForm from '../../resources/js/components/Pedido/Form.vue';
import axios from 'axios';

// Mock do Axios
vi.mock('axios');

// Mock do Vue Router
const pushMock = vi.fn();
vi.mock('vue-router', () => ({
    useRouter: () => ({
        push: pushMock
    }),
    useRoute: () => ({ params: {} })
}));

// Mock do Toast
const successMock = vi.fn();
const errorMock = vi.fn();
vi.mock('../../resources/js/composables/useToast', () => ({
    useToast: () => ({
        success: successMock,
        error: errorMock
    })
}));

describe('PedidoForm.vue', () => {
    beforeEach(() => {
        vi.clearAllMocks();
    });

    // Configuração comum de mount com stubs para evitar warnings
    const mountOptions = {
        global: {
            stubs: {
                'router-link': true // Stub para <router-link>
            }
        }
    };

    it('carrega fornecedores e produtos ao iniciar', async () => {
        // Preparar dados mockados
        const fornecedoresMock = [
            { id: 1, nome: 'Fornecedor A', cnpj: '123' },
            { id: 2, nome: 'Fornecedor B', cnpj: '456' }
        ];
        const produtosMock = [
            { id: 10, nome: 'Produto X', preco: '50.00', ativo: true, quantidade_estoque: 100 },
            { id: 11, nome: 'Produto Y', preco: '30.00', ativo: true, quantidade_estoque: 50 }
        ];

        axios.get.mockImplementation((url) => {
            if (url === '/api/fornecedores') return Promise.resolve({ data: { data: fornecedoresMock } });
            if (url === '/api/produtos') return Promise.resolve({ data: { data: produtosMock } });
            return Promise.resolve({ data: [] });
        });

        // Montar componente
        const wrapper = mount(PedidoForm, mountOptions);

        // Esperar promessas resolverem (onMounted)
        await flushPromises();

        // Verificar se chamou as APIs
        expect(axios.get).toHaveBeenCalledWith('/api/fornecedores');
        expect(axios.get).toHaveBeenCalledWith('/api/produtos');

        // Verificar se renderizou opções de fornecedor
        const options = wrapper.findAll('select option');
        expect(options.length).toBeGreaterThan(2); // Inclui "Selecione..." e "Selecione..." dos dois selects
        expect(wrapper.text()).toContain('Fornecedor A');
        expect(wrapper.text()).toContain('Fornecedor B');
    });

    it('permite adicionar itens ao pedido e calcular total', async () => {
        // Dados Mockados
        const fornecedoresMock = [{ id: 1, nome: 'Fornecedor A', cnpj: '123' }];
        const produtosMock = [
            { id: 10, nome: 'Produto X', preco: '50.00', ativo: true, quantidade_estoque: 100 }
        ];

        axios.get.mockResolvedValueOnce({ data: { data: fornecedoresMock } })
                 .mockResolvedValueOnce({ data: { data: produtosMock } });

        const wrapper = mount(PedidoForm, mountOptions);
        await flushPromises();

        // 1. Selecionar Fornecedor
        const selectFornecedor = wrapper.findAll('select')[0];
        await selectFornecedor.setValue('1');

        // 2. Selecionar Produto
        // O segundo select aparece apenas após selecionar fornecedor (v-if="form.fornecedor_id")
        const selectProduto = wrapper.findAll('select')[1];
        await selectProduto.setValue('10');

        // 3. Definir Quantidade
        const inputQtd = wrapper.find('input[type="number"]');
        await inputQtd.setValue('2');

        // 4. Clicar em Adicionar
        const btnAdicionar = wrapper.find('button.bg-green-600');
        await btnAdicionar.trigger('click');

        // 5. Verificar se item apareceu na tabela
        expect(wrapper.text()).toContain('Produto X');
        expect(wrapper.text()).toContain('R$ 100.00'); // 2 * 50.00

        // 6. Verificar total do pedido
        expect(wrapper.text()).toContain('Total do Pedido:');
        // O total deve ser calculado corretamente
    });

    it('envia o pedido corretamente para a API ao salvar', async () => {
        // Dados Mockados
        const fornecedoresMock = [{ id: 1, nome: 'Fornecedor A', cnpj: '123' }];
        const produtosMock = [
            { id: 10, nome: 'Produto X', preco: '50.00', ativo: true, quantidade_estoque: 100 }
        ];

        axios.get.mockResolvedValueOnce({ data: { data: fornecedoresMock } })
                 .mockResolvedValueOnce({ data: { data: produtosMock } });
        
        axios.post.mockResolvedValue({ data: { message: 'Sucesso' } });

        const wrapper = mount(PedidoForm, mountOptions);
        await flushPromises();

        // Adicionar item (simulando passos anteriores)
        await wrapper.findAll('select')[0].setValue('1');
        await wrapper.findAll('select')[1].setValue('10');
        await wrapper.find('input[type="number"]').setValue('3');
        await wrapper.find('button.bg-green-600').trigger('click');

        // Clicar em Finalizar Pedido
        const btnSalvar = wrapper.find('button[type="submit"]');
        await btnSalvar.trigger('submit'); // submit form

        await flushPromises();

        // Verificar chamada POST
        expect(axios.post).toHaveBeenCalledWith('/api/pedidos', {
            fornecedor_id: 1, // ou '1' dependendo do value do select
            itens: [
                { produto_id: 10, quantidade: 3 }
            ]
        });

        // Verificar Toast e Redirecionamento
        expect(successMock).toHaveBeenCalledWith('Sucesso');
        expect(pushMock).toHaveBeenCalledWith('/pedidos');
    });
});
