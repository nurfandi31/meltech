<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import PageHero from '../Components/Public/PageHero.vue';
import ProductCard from '../Components/Public/ProductCard.vue';
import Pagination from '../Components/Pagination.vue';
import EmptyState from '../Components/EmptyState.vue';

const props = defineProps({
    products: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const q = ref(props.filters.q || '');

function apply() {
    router.get('/produk', { q: q.value || undefined }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}
</script>

<template>
    <PublicLayout>
        <PageHero
            eyebrow="Produk"
            title="Produk & merek yang kami sediakan"
            description="CV. Meltech Solusindo bekerja sama dengan produsen dan pabrikan terkemuka sebagai authorized dealer."
            :breadcrumb="[{ label: 'Produk' }]"
        />

        <section class="section bg-white">
            <div class="container-page">
                <div class="flex flex-col gap-3 rounded-2xl border border-ink-200 bg-ink-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex w-full max-w-md gap-2">
                        <InputText v-model="q" placeholder="Cari produk atau merek..." class="w-full" @keyup.enter="apply" />
                        <button type="button" class="btn-primary btn-sm shrink-0" @click="apply"><i class="pi pi-search text-xs" /> Cari</button>
                    </div>
                    <p class="text-xs text-ink-500"><span class="font-semibold text-ink-700">{{ products.total }}</span> produk tersedia</p>
                </div>

                <div v-if="products.data.length" class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <ProductCard v-for="product in products.data" :key="product.id" :product="product" />
                </div>

                <EmptyState
                    v-else
                    class="mt-8"
                    icon="pi pi-box"
                    title="Produk tidak ditemukan"
                    description="Coba gunakan kata kunci lain."
                />

                <Pagination :links="products.links" />
            </div>
        </section>
    </PublicLayout>
</template>
