<script setup>
defineProps({
    eyebrow: { type: String, default: '' },
    title: { type: String, required: true },
    description: { type: String, default: '' },
    align: { type: String, default: 'left' },
    light: { type: Boolean, default: false },
});
</script>

<template>
    <div :class="[align === 'center' ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl']">
        <p v-if="eyebrow" :class="light ? 'eyebrow-light' : 'eyebrow'">
            <span class="h-px w-6" :class="light ? 'bg-accent-400' : 'bg-brand-500'" />
            {{ eyebrow }}
        </p>
        <h2 class="mt-3 heading-2" :class="light ? 'text-white' : ''">{{ title }}</h2>
        <p v-if="description" class="mt-4 text-base leading-relaxed" :class="light ? 'text-slate-300' : 'text-ink-500'">
            {{ description }}
        </p>
        <slot />
    </div>
</template>
