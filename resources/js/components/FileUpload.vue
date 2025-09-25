<template>
    <div class="max-w-md w-full mx-auto bg-white p-6 rounded-2xl shadow-md">
        <p class="text-2xl font-bold text-gray-800 mb-4">Subir archivo</p>

        <form @submit.prevent="submit" class="space-y-4">
            <!-- Input -->
            <div>
                <label for="file-upload"
                    class="block w-full text-center cursor-pointer px-4 py-8 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition">
                    <span v-if="!file" class="text-gray-500">
                        Haz clic o arrastra un archivo aquí (PDF o CSV)
                    </span>
                    <span v-else class="flex items-center justify-center gap-2 text-gray-700 font-medium">
                        📄 {{ file.name }}
                        <button type="button" @click="clearFile"
                            class="ml-2 px-2 py-1 text-xs bg-red-100 text-red-600 rounded hover:bg-red-200 transition">
                            ✖
                        </button>
                    </span>
                </label>
                <input id="file-upload" type="file" accept=".pdf,.csv" class="hidden" @change="onFile" />
            </div>

            <div v-if="file" class="mt-4">
                <div v-if="file.type === 'application/pdf'" class="border rounded-lg overflow-hidden">
                    <embed :src="previewUrl" type="application/pdf" class="w-full h-64" />
                    <p class="text-xs text-gray-500 text-center mt-1">Vista previa PDF</p>
                </div>

                <div v-else-if="file.type === 'text/csv' || file.name.endsWith('.csv')"
                    class="bg-gray-50 p-3 rounded-lg">
                    <pre class="text-xs bg-white border rounded p-2 overflow-x-auto">
                        {{ csvPreview }}
                    </pre>
                    <p class="text-xs text-gray-500 text-center mt-1">Vista previa CSV</p>
                </div>

                <div v-else class="text-red-600 text-sm text-center">
                    ❌ Solo se permiten archivos PDF o CSV
                </div>
            </div>

            <button type="submit" :disabled="loading || !file"
                class="w-full py-2 px-4 rounded-lg bg-blue-600 text-white font-semibold shadow hover:bg-blue-700 disabled:opacity-50 transition">
                <span v-if="loading">⏳ Subiendo...</span>
                <span v-else>⬆️ Subir archivo</span>
            </button>
        </form>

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

const emit = defineEmits(["uploaded"]);

const file = ref(null);
const previewUrl = ref("");
const csvPreview = ref("");
const loading = ref(false);
const error = ref("");
const success = ref(false);

function onFile(e) {
    const selected = e.target.files[0];
    if (!selected) return;

    if (
        selected.type !== "application/pdf" &&
        selected.type !== "text/csv" &&
        !selected.name.endsWith(".csv")
    ) {
        error.value = "Solo se permiten archivos PDF o CSV.";
        file.value = null;
        previewUrl.value = "";
        csvPreview.value = "";
        return;
    }

    file.value = selected;
    error.value = "";

    if (file.value.type === "application/pdf") {
        previewUrl.value = URL.createObjectURL(file.value);
    } else if (file.value.type === "text/csv" || file.value.name.endsWith(".csv")) {
        const reader = new FileReader();
        reader.onload = (e) => {
            csvPreview.value = e.target.result.split("\n").slice(0, 5).join("\n"); // primeras 5 líneas
        };
        reader.readAsText(file.value);
    }
}

function clearFile() {
    file.value = null;
    previewUrl.value = "";
    csvPreview.value = "";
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
        clearFile();
        emit("uploaded");
    } catch (err) {
        error.value = err.response?.data?.error || "Error al subir archivo.";
    } finally {
        loading.value = false;
    }
}
</script>
