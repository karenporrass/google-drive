<template>
    <div class="min-h-screen flex flex-col bg-gray-100">
        <header class="bg-white shadow p-4">
            <div class="max-w-6xl mx-auto flex items-center justify-between">
                <h1 class="text-xl font-bold text-blue-600">Gestor de Archivos</h1>
            </div>
        </header>

        <main class="flex grid grid-cols-2 justify-top  mx-auto w-full p-6">
            <file-upload @uploaded="loadFiles" />
            <file-list :files="files" />
        </main>

        <footer class="fixed bottom-0 left-0 w-full bg-white">
            <div class="max-w-6xl mx-auto py-4 text-center text-sm text-gray-500">
                © {{ new Date().getFullYear() }} Gestion de archivos — Todos los derechos reservados
            </div>
        </footer>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import FileList from '../components/FileList.vue'
import FileUpload from '../components/FileUpload.vue'

const files = ref([])

const loadFiles = async () => {
    const res = await axios.get('/files')
    files.value = res.data
}

onMounted(loadFiles)
</script>
