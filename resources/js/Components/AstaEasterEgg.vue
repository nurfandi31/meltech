<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AstaSeal from './AstaSeal.vue';

const page = usePage();
const creator = computed(() => page.props.app?.creator || {
    name: 'PT. ASTA BRATA TEKNOLOGI',
    seal: 'Asta Seal',
    motto: 'Delapan penjuru, satu karya.',
    monogram: 'AB',
});

const SEQUENCE = 'asta';
const visible = ref(false);

let buffer = '';
let hideTimer = null;

function isTypingTarget(target) {
    const tag = (target?.tagName || '').toLowerCase();

    return tag === 'input'
        || tag === 'textarea'
        || tag === 'select'
        || Boolean(target?.isContentEditable);
}

function onKeydown(event) {
    if (event.ctrlKey || event.metaKey || event.altKey || isTypingTarget(event.target)) {
        return;
    }

    if (event.key.length !== 1 || !/[a-z]/i.test(event.key)) {
        return;
    }

    buffer = (buffer + event.key.toLowerCase()).slice(-SEQUENCE.length);

    if (buffer !== SEQUENCE) {
        return;
    }

    buffer = '';
    visible.value = true;

    clearTimeout(hideTimer);
    hideTimer = setTimeout(() => {
        visible.value = false;
    }, 2800);
}

onMounted(() => window.addEventListener('keydown', onKeydown));

onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKeydown);
    clearTimeout(hideTimer);
});
</script>

<template>
    <Transition
        enter-active-class="transition duration-500 ease-out"
        enter-from-class="translate-y-3 opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition duration-300 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="visible"
            class="pointer-events-none fixed bottom-5 left-5 z-[60]"
            role="status"
            aria-live="polite"
        >
            <div class="flex items-center gap-3 rounded-2xl border border-accent-500/30 bg-brand-950/95 px-4 py-3 text-white shadow-2xl shadow-brand-950/40 backdrop-blur">
                <AstaSeal
                    :size="34"
                    monogram
                    :letters="creator.monogram"
                    class="asta-seal-spin text-accent-400"
                />
                <div class="leading-tight">
                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-accent-400">
                        {{ creator.seal }}
                    </p>
                    <p class="text-xs font-semibold">{{ creator.name }}</p>
                    <p class="mt-0.5 text-[10px] text-slate-400">{{ creator.motto }}</p>
                </div>
            </div>
        </div>
    </Transition>
</template>
