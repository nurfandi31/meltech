<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    eyebrow: { type: String, default: '' },
    title: { type: String, required: true },
    description: { type: String, default: '' },
    breadcrumb: { type: Array, default: () => [] },
});
</script>

<template>
    <section class="relative overflow-hidden bg-brand-950 text-white">
        <div class="absolute inset-0 hero-grid opacity-60" />
        <div class="absolute inset-0 radial-fade opacity-70" />
        <div class="container-page relative py-14 sm:py-16 lg:py-20">
            <nav v-if="breadcrumb.length" class="mb-5 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-400">
                <Link href="/" class="transition hover:text-white">Home</Link>
                <template v-for="crumb in breadcrumb" :key="crumb.label">
                    <i class="pi pi-angle-right text-[9px]" />
                    <span :class="crumb.href ? '' : 'text-slate-200'">
                        <Link v-if="crumb.href" :href="crumb.href" class="transition hover:text-white">{{ crumb.label }}</Link>
                        <template v-else>{{ crumb.label }}</template>
                    </span>
                </template>
            </nav>

            <p v-if="eyebrow" class="eyebrow-light"><span class="h-px w-6 bg-accent-400" /> {{ eyebrow }}</p>
            <h1 class="mt-3 max-w-4xl font-display text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                {{ title }}
            </h1>
            <p v-if="description" class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                {{ description }}
            </p>
            <slot />
        </div>
    </section>
</template>
