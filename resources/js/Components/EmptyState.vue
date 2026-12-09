<script setup>
defineProps({
    icon: { type: String, default: 'pi pi-inbox' },
    title: { type: String, default: 'Belum ada data' },
    description: { type: String, default: 'Data akan tampil di sini setelah ditambahkan.' },
});
</script>

<template>
    <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-ink-200 bg-white/70 px-6 py-14 text-center">
        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-2xl text-brand-600">
            <i :class="icon" />
        </div>
        <h3 class="text-lg font-bold text-ink-900">{{ title }}</h3>
        <p class="mt-1 max-w-md text-sm text-ink-500">{{ description }}</p>
        <div class="mt-5">
            <slot />
        </div>
    </div>
</template>
