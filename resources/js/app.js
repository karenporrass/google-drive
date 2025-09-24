import { createApp } from 'vue';
import FileUpload from './components/FileUpload.vue';
import FileList from './components/FileList.vue';

const app = createApp({});
app.component('file-upload', FileUpload);
app.component('file-list', FileList);

app.mount('#app');
