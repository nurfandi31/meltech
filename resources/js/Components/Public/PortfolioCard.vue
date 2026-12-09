<script setup>
defineProps({
    portfolio: { type: Object, required: true },
});
</script>

<template>
    <article class="group card card-hover flex h-full flex-col overflow-hidden">
        <div class="relative h-44 overflow-hidden bg-gradient-to-br from-ink-900 to-brand-900">
            <img
                v-if="portfolio.image_url"
                :src="portfolio.image_url"
                :alt="portfolio.title"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                loading="lazy"
            />
            <div v-else class="hero-grid flex h-full w-full items-center justify-center">
                <i class="pi pi-building text-5xl text-white/25" />
            </div>
            <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-brand-700 shadow-sm">
                {{ portfolio.category?.name || 'Portofolio' }}
            </span>
        </div>
        <div class="flex flex-1 flex-col p-5">
            <h3 class="text-base font-bold leading-snug text-ink-900 transition group-hover:text-brand-700">{{ portfolio.title }}</h3>
            <p v-if="portfolio.description" class="mt-2 line-clamp-2 text-sm text-ink-500">{{ portfolio.description }}</p>
            <div class="mt-auto flex flex-wrap items-center gap-x-4 gap-y-1 pt-4 text-xs font-medium text-ink-400">
                <span v-if="portfolio.location"><i class="pi pi-map-marker mr-1" />{{ portfolio.location }}</span>
                <span v-if="portfolio.year"><i class="pi pi-calendar mr-1" />{{ portfolio.year }}</span>
            </div>
        </div>
    </article>
</template>
