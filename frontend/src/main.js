import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import axios from './axios'; // import axios setup

const app = createApp(App);

// Optionally, make axios globally available
app.config.globalProperties.$axios = axios;

app.use(router);
app.mount('#app');
