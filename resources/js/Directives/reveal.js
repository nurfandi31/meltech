/**
 * v-reveal — animasi masuk saat elemen masuk viewport.
 *
 * Pemakaian:
 *   v-reveal                    → naik dari bawah
 *   v-reveal.left / .right      → masuk dari samping
 *   v-reveal.zoom               → membesar dari kecil
 *   v-reveal="120"              → delay 120ms
 *   v-reveal.zoom="{ delay: 80 }"
 */

let observer = null;
let reduceMotion = null;

function prefersReducedMotion() {
    if (reduceMotion === null) {
        reduceMotion = typeof window !== 'undefined'
            && typeof window.matchMedia === 'function'
            && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    return reduceMotion;
}

function reveal(el) {
    el.classList.add('is-revealed');

    // Bersihkan kelas animasi setelah selesai supaya transition hover
    // (mis. card-3d) kembali normal dan tidak tertahan delay reveal.
    el.__revealTimer = window.setTimeout(() => {
        el.classList.remove('reveal', `reveal-${el.__revealVariant}`);
        el.style.removeProperty('--reveal-delay');
        el.style.willChange = '';
    }, (el.__revealDelay || 0) + 850);
}

function getObserver() {
    if (observer) return observer;

    observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                observer.unobserve(entry.target);
                reveal(entry.target);
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -8% 0px',
        },
    );

    return observer;
}

export default {
    beforeMount(el, binding) {
        if (typeof window === 'undefined') return;

        if (prefersReducedMotion() || typeof IntersectionObserver === 'undefined') {
            el.classList.add('is-revealed');
            return;
        }

        const variant = binding.arg || 'up';
        const value = binding.value;
        const delay = typeof value === 'number' ? value : value?.delay ?? 0;

        el.classList.add('reveal', `reveal-${variant}`);
        el.__revealVariant = variant;
        el.__revealDelay = delay;

        if (delay) {
            el.style.setProperty('--reveal-delay', `${delay}ms`);
        }

        el.__revealPending = true;
    },

    mounted(el) {
        if (!el.__revealPending) return;

        el.__revealPending = false;
        getObserver().observe(el);
    },

    unmounted(el) {
        observer?.unobserve(el);

        if (el.__revealTimer) window.clearTimeout(el.__revealTimer);
    },
};
