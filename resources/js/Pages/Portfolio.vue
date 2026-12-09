<script setup>
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import PageHero from '../Components/Public/PageHero.vue';
import PortfolioCard from '../Components/Public/PortfolioCard.vue';
import Pagination from '../Components/Pagination.vue';
import EmptyState from '../Components/EmptyState.vue';

const props = defineProps({
    categories: { type: Array, default: () => [] },
    portfolios: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const kategori = ref(props.filters.kategori || null);
const q = ref(props.filters.q || '');

const categoryOptions = computed(() => [
    { name: 'Semua Kategori', slug: null },
    ...props.categories.map((category) => ({ name: category.name, slug: category.slug })),
]);

function apply() {
    router.get('/portofolio', {
        kategori: kategori.value || undefined,
        q: q.value || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function reset() {
    kategori.value = null;
    q.value = '';
    apply();
}
</script>

<template>
    <PublicLayout>
        <PageHero
            eyebrow="Portofolio"
            title="Rekam jejak proyek desain & pelaksanaan"
            description="Kami telah dipercaya menangani berbagai proyek mekanikal elektrikal di institusi pendidikan, kesehatan, perhotelan, dan fasilitas publik."
            :breadcrumb="[{ label: 'Portofolio' }]"
        />

        <section class="section bg-white">
            <div class="container-page">
                <div class="flex flex-col gap-4 rounded-2xl border border-ink-200 bg-ink-50 p-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="grid flex-1 gap-3 sm:grid-cols-2 lg:max-w-2xl">
                        <div>
                            <label class="field-label">Kategori</label>
                            <Select
                                v-model="kategori"
                                :options="categoryOptions"
                                option-label="name"
                                option-value="slug"
                                filter
                                placeholder="Pilih kategori"
                                class="w-full"
                                @change="apply"
                            />
                        </div>
                        <div>
                            <label class="field-label">Cari portofolio</label>
                            <InputText v-model="q" placeholder="Nama proyek..." class="w-full" @keyup.enter="apply" />
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" class="btn-primary btn-sm" @click="apply"><i class="pi pi-search text-xs" /> Terapkan</button>
                        <button type="button" class="btn-outline btn-sm" @click="reset">Reset</button>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-ink-500">
                    <span class="font-semibold text-ink-700">{{ portfolios.total }}</span> portofolio ditemukan
                </div>

                <div v-if="portfolios.data.length" class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <PortfolioCard v-for="item in portfolios.data" :key="item.id" :portfolio="item" />
                </div>

                <EmptyState
                    v-else
                    class="mt-6"
                    icon="pi pi-briefcase"
                    title="Portofolio tidak ditemukan"
                    description="Coba ubah kata kunci atau pilih kategori lain."
                />

                <Pagination :links="portfolios.links" />
            </div>
        </section>
    </PublicLayout>
</template>
