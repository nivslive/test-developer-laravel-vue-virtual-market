import { describe, it, expect, beforeEach } from 'vitest';
import { useToast } from '../../resources/js/composables/useToast';

describe('useToast Composable', () => {
    let toast;

    beforeEach(() => {
        toast = useToast();
        // Limpar toasts
        toast.toasts.splice(0, toast.toasts.length);
    });

    it('deve adicionar um toast com sucesso', () => {
        toast.success('Mensagem de sucesso');
        expect(toast.toasts.length).toBe(1);
        expect(toast.toasts[0].message).toBe('Mensagem de sucesso');
        expect(toast.toasts[0].type).toBe('success');
    });

    it('deve adicionar um toast de erro', () => {
        toast.error('Mensagem de erro');
        expect(toast.toasts.length).toBe(1);
        expect(toast.toasts[0].type).toBe('error');
    });

    it('deve remover um toast pelo ID', () => {
        toast.addToast({ message: 'Teste', duration: 0 });
        const id = toast.toasts[0].id;
        
        toast.removeToast(id);
        expect(toast.toasts.length).toBe(0);
    });
});
