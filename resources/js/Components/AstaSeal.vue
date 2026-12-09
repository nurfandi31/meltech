<script setup>
defineProps({
    /** Ukuran sisi segel dalam piksel. */
    size: { type: [Number, String], default: 16 },
    /** Tampilkan monogram (mis. "AB") di tengah segel. */
    monogram: { type: Boolean, default: false },
    /** Huruf monogram, mengikuti config('asta.creator.monogram'). */
    letters: { type: String, default: 'AB' },
    /** Nyala lembut untuk aksen sesekali. */
    glow: { type: Boolean, default: false },
});
</script>

<template>
    <span
        class="asta-seal relative inline-flex shrink-0 items-center justify-center"
        :class="{ 'asta-seal-glow': glow }"
        :style="{ width: `${size}px`, height: `${size}px` }"
        aria-hidden="true"
    >
        <svg class="absolute inset-0 h-full w-full" viewBox="0 0 64 64" fill="none">
            <g stroke="currentColor" stroke-width="3" stroke-linejoin="round">
                <rect x="14" y="14" width="36" height="36" rx="3" />
                <rect x="14" y="14" width="36" height="36" rx="3" transform="rotate(45 32 32)" />
            </g>
            <circle cx="32" cy="32" r="7.5" fill="currentColor" opacity="0.16" />
        </svg>

        <span
            v-if="monogram"
            class="relative font-display font-extrabold leading-none tracking-tight"
            :style="{ fontSize: `${Number(size) * 0.3}px` }"
        >
            {{ letters }}
        </span>
        <slot v-else />
    </span>
</template>
