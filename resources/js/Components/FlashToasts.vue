<script setup>
import { onMounted, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useToast } from 'primevue/usetoast';

const page = usePage();
const toast = useToast();

function present(flash) {
    if (!flash) return;

    if (flash.success) {
        toast.add({ severity: 'success', summary: 'Berhasil', detail: flash.success, life: 4500 });
    }

    if (flash.error) {
        toast.add({ severity: 'error', summary: 'Gagal', detail: flash.error, life: 5500 });
    }
}

onMounted(() => present(page.props.flash));

watch(
    () => page.props.flash,
    (flash) => present(flash),
    { deep: true },
);
</script>

<template>
    <Toast position="top-right" />
</template>
