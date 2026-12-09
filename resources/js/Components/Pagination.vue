<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: { type: Array, required: true },
});
</script>

<template>
    <nav v-if="links.length > 3" class="mt-10 flex flex-wrap items-center justify-center gap-1.5" aria-label="Pagination">
        <template v-for="(link, index) in links" :key="index">
            <Link
                v-if="link.url"
                :href="link.url"
                preserve-scroll
                class="inline-flex h-10 min-w-10 items-center justify-center rounded-lg border px-3 text-sm font-semibold transition"
                :class="link.active
                    ? 'border-brand-600 bg-brand-600 text-white shadow-sm'
                    : 'border-ink-200 bg-white text-ink-600 hover:border-brand-300 hover:text-brand-700'"
                v-html="link.label"
            />
            <span
                v-else
                class="inline-flex h-10 min-w-10 items-center justify-center rounded-lg border border-ink-100 bg-ink-50 px-3 text-sm font-semibold text-ink-300"
                v-html="link.label"
            />
        </template>
    </nav>
</template>
