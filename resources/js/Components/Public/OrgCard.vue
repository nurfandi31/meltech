<script setup>
import { computed } from 'vue';

const props = defineProps({
    member: { type: Object, required: true },
    variant: { type: String, default: 'member' },
});

const initials = computed(() => props.member.initials || '');
const isTeam = computed(() => /team|tim/i.test(props.member.name || ''));
</script>

<template>
    <div
        :class="variant === 'director'
            ? 'relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-brand-800 to-brand-950 p-6 text-white shadow-xl shadow-brand-900/20'
            : 'group relative overflow-hidden rounded-2xl border border-ink-200 bg-white p-5 text-center shadow-sm transition duration-300 hover:-translate-y-1 hover:border-brand-200 hover:shadow-xl'"
    >
        <div v-if="variant !== 'director'" class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-500 via-brand-400 to-accent-400" />
        <div v-else class="absolute inset-0 hero-grid opacity-30" />

        <div class="relative flex flex-col items-center">
            <div
                :class="variant === 'director'
                    ? 'flex h-16 w-16 items-center justify-center overflow-hidden rounded-2xl bg-white/10 text-white ring-2 ring-white/20'
                    : 'flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl bg-brand-50 text-brand-700'"
            >
                <img v-if="member.photo_url" :src="member.photo_url" :alt="member.name" class="h-full w-full object-cover" />
                <i v-else-if="isTeam" class="pi pi-users" :class="variant === 'director' ? 'text-2xl' : 'text-xl'" />
                <span v-else class="font-display font-extrabold" :class="variant === 'director' ? 'text-xl' : 'text-base'">{{ initials }}</span>
            </div>

            <p :class="variant === 'director' ? 'mt-4 font-display text-xl font-extrabold text-white' : 'mt-3 text-sm font-bold text-ink-900'">
                {{ member.name }}
            </p>
            <p :class="variant === 'director' ? 'mt-1 text-xs font-bold uppercase tracking-[0.18em] text-accent-300' : 'mt-1 text-[11px] font-bold uppercase tracking-wide text-brand-600'">
                {{ member.position }}
            </p>
        </div>

        <div v-if="variant === 'director'" class="relative mt-4 flex items-center justify-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-brand-100">
            <span class="h-px w-6 bg-accent-400" /> Pimpinan <span class="h-px w-6 bg-accent-400" />
        </div>
    </div>
</template>
