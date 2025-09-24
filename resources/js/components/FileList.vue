<template>
    <div class="mt-8 bg-white rounded-xl shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-800">Archivos subidos</h2>
            <button @click="load"
                class="px-3 py-1.5 rounded-lg text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 transition"
                :disabled="loading">
                {{ loading ? 'Cargando...' : 'Refrescar' }}
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Nombre</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Tipo</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Tamaño</th>
                        <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="f in files" :key="f.id" class="border-b hover:bg-gray-50 transition">
                        <td class="px-4 py-2 text-sm text-gray-800">{{ f.original_name }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ f.mime }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">
                            {{ formatSize(f.size) }}
                        </td>
                        <td class="px-4 py-2">
                            <a v-if="f.drive_id" :href="`https://drive.google.com/file/d/${f.drive_id}/view`"
                                target="_blank"
                                class="inline-block px-3 py-1 rounded-md bg-green-600 text-white text-sm hover:bg-green-700 transition">
                                Ver en Drive
                            </a>
                            <span v-else class="text-gray-400 text-sm">No disponible</span>
                        </td>
                    </tr>
                    <tr v-if="files.length === 0 && !loading">
                        <td colspan="4" class="px-4 py-4 text-center text-gray-500 text-sm">
                            No hay archivos subidos aún.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axios from "axios";

const files = ref([]);
const loading = ref(false);

const load = async () => {
    loading.value = true;
    try {
        const res = await axios.get("/files");
        files.value = res.data;
    } catch (e) {
        console.error("Error cargando archivos", e);
    } finally {
        loading.value = false;
    }
};

const formatSize = (bytes) => {
    if (!bytes) return "0 B";
    const sizes = ["B", "KB", "MB", "GB"];
    const i = Math.floor(Math.log(bytes) / Math.log(1024));
    return (bytes / Math.pow(1024, i)).toFixed(1) + " " + sizes[i];
};

onMounted(() => {
    load();
    // Escucha el evento emitido desde FileUpload.vue
    if (window.app) {
        window.app.$on("uploaded", load);
    }
});
</script>
