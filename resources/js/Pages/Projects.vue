<script setup>
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import PageHero from '../Components/Public/PageHero.vue';
import ProjectCard from '../Components/Public/ProjectCard.vue';
import Pagination from '../Components/Pagination.vue';
import EmptyState from '../Components/EmptyState.vue';

const props = defineProps({
    projects: { type: Object, required: true },
    sectors: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const sektor = ref(props.filters.sektor || null);
const q = ref(props.filters.q || '');

const sectorOptions = computed(() => [
    { name: 'Semua Sektor', value: null },
    ...props.sectors.map((sector) => ({ name: sector, value: sector })),
]);

function apply() {
    router.get('/proyek', {
        sektor: sektor.value || undefined,
        q: q.value || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function reset() {
    sektor.value = null;
    q.value = '';
    apply();
}
</script>

<template>
    <PublicLayout>
        <PageHero
            eyebrow="Proyek"
            title="Proyek yang telah kami selesaikan"
            description="Portofolio pelaksanaan proyek di sektor pendidikan, perhotelan, kesehatan, dan fasilitas publik."
            :breadcrumb="[{ label: 'Proyek' }]"
        />

        <section class="section bg-white">
            <div class="container-page">
                <div class="flex flex-col gap-4 rounded-2xl border border-ink-200 bg-ink-50 p-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="grid flex-1 gap-3 sm:grid-cols-2 lg:max-w-2xl">
                        <div>
                            <label class="field-label">Sektor</label>
                            <Select
                                v-model="sektor"
                                :options="sectorOptions"
                                option-label="name"
                                option-value="value"
                                filter
                                placeholder="Pilih sektor"
                                class="w-full"
                                @change="apply"
                            />
                        </div>
                        <div>
                            <label class="field-label">Cari proyek</label>
                            <InputText v-model="q" placeholder="Nama proyek..." class="w-full" @keyup.enter="apply" />
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" class="btn-primary btn-sm" @click="apply"><i class="pi pi-search text-xs" /> Terapkan</button>
                        <button type="button" class="btn-outline btn-sm" @click="reset">Reset</button>
                    </div>
                </div>

                <div class="mt-4 text-xs text-ink-500">
                    <span class="font-semibold text-ink-700">{{ projects.total }}</span> proyek ditemukan
                </div>

                <div v-if="projects.data.length" class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <ProjectCard v-for="project in projects.data" :key="project.id" :project="project" />
                </div>

                <EmptyState
                    v-else
                    class="mt-6"
                    icon="pi pi-building"
                    title="Proyek tidak ditemukan"
                    description="Coba ubah kata kunci atau pilih sektor lain."
                />

                <Pagination :links="projects.links" />
            </div>
        </section>
    </PublicLayout>
</template>
