<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    value: { type: Number, default: 0 },
    suffix: { type: String, default: '' },
    duration: { type: Number, default: 1800 },
});

const el = ref(null);
const display = ref(0);

let observer = null;
let frame = null;

function easeOutExpo(progress) {
    return progress >= 1 ? 1 : 1 - Math.pow(2, -10 * progress);
}

function start() {
    const target = Math.max(0, Number(props.value) || 0);
    const startedAt = performance.now();

    const step = (now) => {
        const progress = Math.min(1, (now - startedAt) / props.duration);
        display.value = Math.round(target * easeOutExpo(progress));

        if (progress < 1) {
            frame = requestAnimationFrame(step);
        }
    };

    frame = requestAnimationFrame(step);
}

onMounted(() => {
    const reduce = typeof window.matchMedia === 'function'
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduce || typeof IntersectionObserver === 'undefined') {
        display.value = props.value;
        return;
    }

    observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                observer.disconnect();
                observer = null;
                start();
            });
        },
        { threshold: 0.4 },
    );

    if (el.value) observer.observe(el.value);
});

onBeforeUnmount(() => {
    observer?.disconnect();

    if (frame) cancelAnimationFrame(frame);
});
</script>

<template>
    <span ref="el">{{ display }}{{ suffix }}</span>
</template>
