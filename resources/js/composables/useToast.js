import { reactive } from 'vue';

const state = reactive({
    toasts: []
});

export function useToast() {
    const addToast = ({ message, type = 'success', duration = 3000 }) => {
        const id = Date.now();
        state.toasts.push({ id, message, type });

        if (duration > 0) {
            setTimeout(() => {
                removeToast(id);
            }, duration);
        }
    };

    const removeToast = (id) => {
        const index = state.toasts.findIndex(t => t.id === id);
        if (index !== -1) {
            state.toasts.splice(index, 1);
        }
    };

    const success = (message) => addToast({ message, type: 'success' });
    const error = (message) => addToast({ message, type: 'error' });
    const info = (message) => addToast({ message, type: 'info' });

    return {
        toasts: state.toasts,
        addToast,
        removeToast,
        success,
        error,
        info
    };
}
