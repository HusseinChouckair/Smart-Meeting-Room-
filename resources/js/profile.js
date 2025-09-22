import { createApp } from 'vue';
import axios from 'axios';
import ProfileComponent from './components/ProfileComponent.vue';

const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

createApp(ProfileComponent).mount('#profile-app');
