<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    label: { type: String, required: true },
    value: { type: [String, Number], default: 0 },
    icon: { type: String, default: 'pi pi-chart-bar' },
    tone: { type: String, default: 'brand' },
    hint: { type: String, default: '' },
    meta: { type: String, default: '' },
    href: { type: String, default: null },
});

const tones = {
    brand: {
        icon: 'bg-brand-50 text-brand-600',
        bar: 'from-brand-400 via-brand-500 to-brand-700',
        glow: 'bg-brand-500/10',
        badge: 'bg-brand-50 text-brand-700',
    },
    amber: {
        icon: 'bg-accent-500/10 text-accent-600',
        bar: 'from-accent-400 via-accent-500 to-accent-600',
        glow: 'bg-accent-500/10',
        badge: 'bg-accent-500/10 text-accent-600',
    },
    emerald: {
        icon: 'bg-emerald-50 text-emerald-600',
        bar: 'from-emerald-400 via-emerald-500 to-emerald-700',
        glow: 'bg-emerald-500/10',
        badge: 'bg-emerald-50 text-emerald-700',
    },
    violet: {
        icon: 'bg-violet-50 text-violet-600',
        bar: 'from-violet-400 via-violet-500 to-violet-700',
        glow: 'bg-violet-500/10',
        badge: 'bg-violet-50 text-violet-700',
    },
    sky: {
        icon: 'bg-sky-50 text-sky-600',
        bar: 'from-sky-400 via-sky-500 to-sky-700',
        glow: 'bg-sky-500/10',
        badge: 'bg-sky-50 text-sky-700',
    },
    rose: {
        icon: 'bg-rose-50 text-rose-600',
        bar: 'from-rose-400 via-rose-500 to-rose-700',
        glow: 'bg-rose-500/10',
        badge: 'bg-rose-50 text-rose-700',
    },
};
</script>

<template>
    <component
        :is="href ? Link : 'div'"
        :href="href"
        class="group relative block overflow-hidden rounded-2xl border border-ink-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-xl hover:shadow-brand-950/5"
    >
        <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r" :class="(tones[tone] || tones.brand).bar" />
        <span class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full blur-2xl" :class="(tones[tone] || tones.brand).glow" />
        <i
            :class="icon"
            class="pointer-events-none absolute -bottom-4 -right-2 text-6xl text-ink-900 opacity-[0.035] transition duration-500 group-hover:scale-110 group-hover:opacity-[0.06]"
        />

        <div class="relative flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-ink-400">{{ label }}</p>
                <p class="mt-2 font-display text-[2rem] font-extrabold leading-none tracking-tight text-ink-900">{{ value }}</p>
                <p v-if="hint" class="mt-1.5 line-clamp-1 text-xs text-ink-400">{{ hint }}</p>
            </div>
            <span class="stat-icon shrink-0" :class="(tones[tone] || tones.brand).icon">
                <i :class="icon" />
            </span>
        </div>

        <div class="relative mt-4 flex items-center justify-between gap-2 border-t border-ink-100 pt-3">
            <span
                v-if="meta"
                class="inline-flex items-center gap-1.5 rounded-full px-2 py-1 text-[10px] font-bold"
                :class="(tones[tone] || tones.brand).badge"
            >
                <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70" />
                {{ meta }}
            </span>
            <span v-else class="text-[10px] font-semibold uppercase tracking-wider text-ink-300">Ringkasan</span>
            <i class="pi pi-arrow-up-right text-[10px] text-ink-300 transition duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-brand-600" />
        </div>
    </component>
</template>
