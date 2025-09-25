import { createApp } from 'vue';
import Files from './Pages/Files.vue'

const app = createApp({});
app.component('files', Files)

app.mount('#app');
