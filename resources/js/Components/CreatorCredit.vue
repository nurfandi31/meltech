<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AstaSeal from './AstaSeal.vue';

const props = defineProps({
    /** "dark" untuk latar gelap, "light" untuk latar terang. */
    tone: { type: String, default: 'dark' },
    /** Hanya tampilkan segelnya saja (teks disembunyikan untuk pembaca layar). */
    compact: { type: Boolean, default: false },
});

const fallback = {
    name: 'PT. ASTA BRATA TEKNOLOGI',
    label: 'Dibuat oleh',
    url: '',
    monogram: 'AB',
    seal: 'Asta Seal',
    motto: 'Delapan penjuru, satu karya.',
};

const creator = computed(() => usePage().props.app?.creator || fallback);

const isDark = computed(() => props.tone !== 'light');

const toneClass = computed(() => (isDark.value
    ? 'text-slate-500 hover:text-slate-200'
    : 'text-ink-400 hover:text-ink-700'));

const sealClass = computed(() => (isDark.value ? 'text-accent-400' : 'text-accent-600'));

const nameClass = computed(() => (isDark.value ? 'text-slate-300' : 'text-ink-600'));
</script>

<template>
    <component
        :is="creator.url ? 'a' : 'span'"
        :href="creator.url || undefined"
        :target="creator.url ? '_blank' : undefined"
        :rel="creator.url ? 'noopener' : undefined"
        class="group inline-flex items-center gap-2 transition"
        :class="toneClass"
        :title="`${creator.seal} · ${creator.motto}`"
    >
        <AstaSeal
            :size="compact ? 14 : 16"
            class="transition-transform duration-700 ease-out group-hover:rotate-45"
            :class="sealClass"
        />

        <span v-if="!compact" class="leading-none">
            {{ creator.label }}
            <strong class="font-semibold" :class="nameClass">{{ creator.name }}</strong>
        </span>
        <span v-else class="sr-only">{{ creator.name }}</span>
    </component>
</template>
