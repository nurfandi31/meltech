<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import ProjectCard from '../Components/Public/ProjectCard.vue';

const props = defineProps({
    project: { type: Object, required: true },
    related: { type: Array, default: () => [] },
});

const completed = computed(() => {
    if (!props.project.completed_at) return null;
    return new Date(props.project.completed_at).toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric',
    });
});
</script>

<template>
    <PublicLayout>
        <section class="border-b border-ink-200 bg-white">
            <div class="container-page py-5">
                <nav class="flex flex-wrap items-center gap-2 text-xs font-medium text-ink-400">
                    <Link href="/" class="hover:text-brand-600">Home</Link>
                    <i class="pi pi-angle-right text-[9px]" />
                    <Link href="/proyek" class="hover:text-brand-600">Proyek</Link>
                    <i class="pi pi-angle-right text-[9px]" />
                    <span class="text-ink-700">{{ project.title }}</span>
                </nav>
            </div>
        </section>

        <section class="section bg-ink-50">
            <div class="container-page">
                <div class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr]">
                    <div class="card overflow-hidden">
                        <img
                            v-if="project.image_url"
                            :src="project.image_url"
                            :alt="project.title"
                            class="h-72 w-full object-cover sm:h-96"
                        />
                        <div v-else class="hero-grid flex h-72 w-full items-center justify-center bg-brand-950 sm:h-96">
                            <i class="pi pi-building text-6xl text-white/20" />
                        </div>
                    </div>

                    <div class="card p-7 sm:p-8">
                        <span class="badge-accent">{{ project.sector || 'Proyek' }}</span>
                        <h1 class="mt-4 font-display text-2xl font-extrabold leading-tight tracking-tight text-ink-900 sm:text-3xl">{{ project.title }}</h1>
                        <p class="mt-4 text-sm leading-relaxed text-ink-500">{{ project.description }}</p>

                        <dl class="mt-6 divide-y divide-ink-100 border-y border-ink-100">
                            <div v-if="project.client" class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-xs font-bold uppercase tracking-wide text-ink-400">Klien</dt>
                                <dd class="text-sm font-medium text-ink-700">{{ project.client }}</dd>
                            </div>
                            <div v-if="project.location" class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-xs font-bold uppercase tracking-wide text-ink-400">Lokasi</dt>
                                <dd class="text-sm font-medium text-ink-700">{{ project.location }}</dd>
                            </div>
                            <div v-if="project.year" class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-xs font-bold uppercase tracking-wide text-ink-400">Tahun</dt>
                                <dd class="text-sm font-medium text-ink-700">{{ project.year }}</dd>
                            </div>
                            <div v-if="completed" class="flex items-center justify-between gap-4 py-3">
                                <dt class="text-xs font-bold uppercase tracking-wide text-ink-400">Selesai</dt>
                                <dd class="text-sm font-medium text-ink-700">{{ completed }}</dd>
                            </div>
                        </dl>

                        <Link href="/kontak" class="btn-primary mt-6 w-full">
                            <i class="pi pi-comments" /> Diskusikan Proyek Serupa
                        </Link>
                    </div>
                </div>

                <div v-if="related.length" class="mt-14">
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="heading-3">Proyek lainnya</h2>
                        <Link href="/proyek" class="text-sm font-semibold text-brand-700 hover:text-brand-800">Lihat semua</Link>
                    </div>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <ProjectCard v-for="item in related" :key="item.id" :project="item" />
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
