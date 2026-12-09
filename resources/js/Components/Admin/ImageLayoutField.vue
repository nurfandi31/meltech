<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';

const props = defineProps({
    label: { type: String, default: 'Gambar' },
    current: { type: String, default: null },
    hint: { type: String, default: 'JPG, PNG, atau WEBP. Maksimal 4 MB.' },
    accept: { type: String, default: 'image/*' },
    aspect: { type: String, default: '4 / 3' },
});

const emit = defineEmits(['update:file']);

const position = defineModel('position', { type: String, default: 'center' });
const fit = defineModel('fit', { type: String, default: 'cover' });

const input = ref(null);
const fileName = ref('');
const preview = ref(null);

const positionOptions = [
    { key: 'top-left', label: 'Kiri atas' },
    { key: 'top', label: 'Tengah atas' },
    { key: 'top-right', label: 'Kanan atas' },
    { key: 'left', label: 'Kiri tengah' },
    { key: 'center', label: 'Tengah' },
    { key: 'right', label: 'Kanan tengah' },
    { key: 'bottom-left', label: 'Kiri bawah' },
    { key: 'bottom', label: 'Tengah bawah' },
    { key: 'bottom-right', label: 'Kanan bawah' },
];

const positionCss = {
    'top-left': 'left top',
    top: 'center top',
    'top-right': 'right top',
    left: 'left center',
    center: 'center center',
    right: 'right center',
    'bottom-left': 'left bottom',
    bottom: 'center bottom',
    'bottom-right': 'right bottom',
};

const fitOptions = [
    { label: 'Penuhi bingkai (crop)', value: 'cover' },
    { label: 'Tampilkan utuh', value: 'contain' },
];

const imageSource = computed(() => preview.value || props.current);
const imageStyle = computed(() => ({
    objectFit: fit.value,
    objectPosition: positionCss[position.value] || 'center center',
}));

function pick() {
    input.value?.click();
}

function onChange(event) {
    const file = event.target.files?.[0] || null;

    if (preview.value) {
        URL.revokeObjectURL(preview.value);
    }

    fileName.value = file?.name || '';
    preview.value = file && file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
    emit('update:file', file);
}

function resetPosition() {
    position.value = 'center';
}

onBeforeUnmount(() => {
    if (preview.value) {
        URL.revokeObjectURL(preview.value);
    }
});

watch(() => props.current, () => {
    if (preview.value) {
        URL.revokeObjectURL(preview.value);
    }

    preview.value = null;
    fileName.value = '';
});
</script>

<template>
    <div class="rounded-2xl border border-ink-200 bg-white p-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <label class="field-label">{{ label }}</label>
                <p v-if="hint" class="text-[11px] leading-relaxed text-ink-400">{{ hint }}</p>
            </div>
            <button type="button" class="btn-outline btn-sm shrink-0" @click="pick">
                <i class="pi pi-upload text-xs" /> Pilih
            </button>
        </div>

        <input ref="input" type="file" :accept="accept" class="hidden" @change="onChange" />

        <div class="mt-3 grid gap-4 sm:grid-cols-[minmax(0,1fr)_11rem]">
            <div class="min-w-0">
                <div class="relative overflow-hidden rounded-xl border border-ink-200 bg-ink-50" :style="{ aspectRatio: aspect }">
                    <img
                        v-if="imageSource"
                        :src="imageSource"
                        alt="Pratinjau gambar"
                        class="h-full w-full"
                        :style="imageStyle"
                    />
                    <div v-else class="flex h-full min-h-28 flex-col items-center justify-center gap-2 text-ink-300">
                        <i class="pi pi-image text-2xl" />
                        <span class="text-[11px] font-medium">Belum ada gambar</span>
                    </div>
                </div>
                <p class="mt-1.5 truncate text-[10px] text-ink-400">
                    {{ fileName || 'Pratinjau mengikuti bingkai di website.' }}
                </p>
            </div>

            <div class="space-y-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wide text-ink-500">Mode tampilan</p>
                    <Select
                        v-model="fit"
                        :options="fitOptions"
                        option-label="label"
                        option-value="value"
                        size="small"
                        class="mt-1 w-full"
                    />
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-ink-500">Posisi fokus</p>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 text-[10px] font-semibold text-brand-600 transition hover:text-brand-700"
                            @click="resetPosition"
                        >
                            <i class="pi pi-refresh text-[9px]" /> Tengah
                        </button>
                    </div>

                    <div class="mt-1 grid w-fit grid-cols-3 gap-1 rounded-lg border border-ink-200 bg-ink-50 p-1">
                        <button
                            v-for="option in positionOptions"
                            :key="option.key"
                            type="button"
                            class="flex h-7 w-7 items-center justify-center rounded-md border transition"
                            :class="position === option.key
                                ? 'border-brand-500 bg-brand-600 text-white shadow-sm'
                                : 'border-transparent text-ink-300 hover:bg-white hover:text-brand-500'"
                            :title="option.label"
                            :aria-label="`Posisi ${option.label}`"
                            :aria-pressed="position === option.key"
                            @click="position = option.key"
                        >
                            <span class="h-1.5 w-1.5 rounded-full bg-current" />
                        </button>
                    </div>
                </div>

                <p class="text-[10px] leading-relaxed text-ink-400">
                    Posisi fokus menentukan bagian gambar yang diambil saat bingkai terpotong.
                </p>
            </div>
        </div>
    </div>
</template>
