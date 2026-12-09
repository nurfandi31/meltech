<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    project: { type: Object, required: true },
});
</script>

<template>
    <Link
        :href="`/proyek/${project.slug}`"
        class="card-3d group relative block overflow-hidden rounded-2xl bg-ink-900 ring-1 ring-ink-200/60"
        style="--card-3d-shadow: #cbd5e1; --card-3d-shadow-hover: #93c5fd"
    >
        <div class="aspect-[4/3] w-full overflow-hidden">
            <img
                v-if="project.image_url"
                :src="project.image_url"
                :alt="project.title"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                loading="lazy"
            />
            <div v-else class="hero-grid flex h-full w-full items-center justify-center">
                <i class="pi pi-building text-5xl text-white/25" />
            </div>
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-ink-950/85 via-ink-950/20 to-transparent" />
        <div class="absolute inset-x-0 bottom-0 p-5">
            <span class="badge-accent bg-accent-500/20 text-accent-400">{{ project.sector || 'Proyek' }}</span>
            <h3 class="mt-2 text-lg font-bold leading-snug text-white">{{ project.title }}</h3>
            <p class="mt-1 line-clamp-1 text-sm text-slate-300">{{ project.location || project.description }}</p>
        </div>
    </Link>
</template>
