import { createApp } from 'vue';
import axios from 'axios';
import LoginComponent from './components/LoginComponent.vue';

// Axios defaults (CSRF + Ajax header)
const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Mount the login component directly
createApp(LoginComponent).mount('#app');
