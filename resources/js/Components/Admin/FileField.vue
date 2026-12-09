<script setup>
import { ref } from 'vue';

defineProps({
    label: { type: String, default: 'Gambar' },
    current: { type: String, default: null },
    accept: { type: String, default: 'image/*' },
    hint: { type: String, default: 'Format JPG, PNG, atau WEBP. Maksimal 4 MB.' },
});

const emit = defineEmits(['update:file']);

const input = ref(null);
const fileName = ref('');
const preview = ref(null);

function pick() {
    input.value?.click();
}

function onChange(event) {
    const file = event.target.files?.[0] || null;
    fileName.value = file?.name || '';
    preview.value = file && file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
    emit('update:file', file);
}
</script>

<template>
    <div class="min-w-0">
        <label v-if="label" class="field-label">{{ label }}</label>
        <button type="button" class="upload-box w-full" @click="pick">
            <img
                v-if="preview || current"
                :src="preview || current"
                alt="Preview"
                class="mb-2 h-20 w-auto max-w-full rounded-lg object-contain"
            />
            <i v-else class="pi pi-cloud-upload text-2xl text-ink-400" />
            <span class="font-semibold text-ink-600">{{ fileName || 'Klik untuk memilih file' }}</span>
            <span v-if="hint" class="text-[11px] text-ink-400">{{ hint }}</span>
        </button>
        <input ref="input" type="file" class="hidden" :accept="accept" @change="onChange" />
    </div>
</template>
