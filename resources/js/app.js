import './bootstrap';
import { createApp } from 'vue';

const app = createApp({});

// Auto-register Vue components
import ExampleComponent from './components/ExampleComponent.vue';
app.component('example-component', ExampleComponent);

app.mount('#app');
