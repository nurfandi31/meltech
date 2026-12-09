<script setup>
defineProps({
    placeholder: { type: String, default: 'Cari data...' },
    count: { type: Number, default: 0 },
    unit: { type: String, default: 'data' },
    options: { type: Array, default: () => [8, 20, 50] },
});

const search = defineModel('search', { type: String, default: '' });
const perPage = defineModel('perPage', { type: Number, default: 8 });
</script>

<template>
    <div class="flex flex-col gap-3 border-b border-ink-100 p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-2 text-xs font-medium text-ink-500">
            <span class="whitespace-nowrap">Tampilkan</span>
            <Select v-model="perPage" :options="options" size="small" class="w-16" />
            <span class="whitespace-nowrap">{{ unit }}</span>
        </div>

        <div class="flex items-center gap-3 sm:justify-end">
            <span class="hidden whitespace-nowrap text-xs text-ink-400 md:inline">{{ count }} {{ unit }}</span>
            <IconField class="w-full sm:w-56">
                <InputIcon class="pi pi-search" />
                <InputText v-model="search" :placeholder="placeholder" size="small" class="w-full" />
            </IconField>
        </div>

        <p class="flex items-center gap-1.5 text-[11px] text-ink-500 md:hidden">
            <i class="pi pi-arrows-h text-[10px]" />
            Geser tabel ke samping untuk melihat kolom lainnya.
        </p>
    </div>
</template>
