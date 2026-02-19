<template>
    <div class="fixed top-4 right-4 z-50 flex flex-col gap-2 pointer-events-none">
        <transition-group name="toast">
            <div 
                v-for="toast in toasts" 
                :key="toast.id" 
                :class="[
                    'px-6 py-3 rounded shadow-lg text-white pointer-events-auto min-w-[300px] flex items-center justify-between',
                    typeClass(toast.type)
                ]"
            >
                <span>{{ toast.message }}</span>
                <button @click="removeToast(toast.id)" class="ml-4 text-white hover:text-gray-200 font-bold">×</button>
            </div>
        </transition-group>
    </div>
</template>

<script setup>
import { useToast } from '../../composables/useToast';

const { toasts, removeToast } = useToast();

const typeClass = (type) => {
    switch (type) {
        case 'success': return 'bg-green-600';
        case 'error': return 'bg-red-600';
        case 'info': return 'bg-blue-600';
        default: return 'bg-gray-800';
    }
};
</script>

<style scoped>
.toast-enter-active,
.toast-leave-active {
    transition: all 0.3s ease;
}
.toast-enter-from,
.toast-leave-to {
    opacity: 0;
    transform: translateX(30px);
}
</style>
