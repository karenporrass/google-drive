<template>
    <div class="max-w-md w-full mx-auto bg-white p-6 rounded-2xl shadow-md">
        <!-- Título -->
        <p class="text-2xl font-bold text-gray-800 mb-4">Subir archivo</p>

        <!-- Formulario -->
        <form @submit.prevent="submit" class="space-y-4">
            <!-- Input file estilizado -->
            <div>
                <label for="file-upload"
                    class="block w-full text-center cursor-pointer px-4 py-8 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition">
                    <span v-if="!file" class="text-gray-500">Haz clic o arrastra un archivo aquí</span>
                    <span v-else class="text-gray-700 font-medium">{{ file.name }}</span>
                </label>
                <input id="file-upload" type="file" class="hidden" @change="onFile" />
            </div>

            <!-- Botón -->
            <button type="submit" :disabled="loading"
                class="w-full py-2 px-4 rounded-lg bg-blue-600 text-white font-semibold shadow hover:bg-blue-700 disabled:opacity-50 transition">
                <span v-if="loading">⏳ Subiendo...</span>
                <span v-else>⬆️ Subir archivo</span>
            </button>
        </form>

        <!-- Alertas -->
        <div v-if="error" class="mt-3 p-2 text-sm text-red-700 bg-red-100 rounded-lg">
            ⚠️ {{ error }}
        </div>
        <div v-if="success" class="mt-3 p-2 text-sm text-green-700 bg-green-100 rounded-lg">
            ✅ Subido correctamente
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import axios from "axios";

const file = ref(null);
const loading = ref(false);
const error = ref("");
const success = ref(false);

function onFile(e) {
    file.value = e.target.files[0];
}

async function submit() {
    error.value = "";
    success.value = false;

    if (!file.value) {
        error.value = "Selecciona un archivo antes de subir.";
        return;
    }

    const fd = new FormData();
    fd.append("file", file.value);

    loading.value = true;

    try {
        await axios.post("/files/upload", fd, {
            headers: { "Content-Type": "multipart/form-data" },
        });
        success.value = true;
        file.value = null;

        window.dispatchEvent(new CustomEvent("file-uploaded"));
    } catch (err) {
        error.value = err.response?.data?.error || "Error al subir archivo.";
    } finally {
        loading.value = false;
    }
}
</script>
