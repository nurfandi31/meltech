<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import FlashToasts from '../FlashToasts.vue';
import CreatorCredit from '../CreatorCredit.vue';

const page = usePage();
const mobileOpen = ref(false);
const footerEl = ref(null);
const footerInView = ref(false);
let footerObserver = null;

onMounted(() => {
    if (!footerEl.value || typeof IntersectionObserver === 'undefined') return;

    footerObserver = new IntersectionObserver(
        ([entry]) => {
            footerInView.value = entry.isIntersecting;
        },
        { threshold: 0.05 },
    );
    footerObserver.observe(footerEl.value);
});

onBeforeUnmount(() => {
    footerObserver?.disconnect();
});

const profile = computed(() => page.props.profile || {});
const current = computed(() => page.url.split('?')[0]);

const nav = [
    { label: 'Home', href: '/' },
    { label: 'Tentang', href: '/tentang' },
    { label: 'Layanan', href: '/layanan' },
    { label: 'Produk', href: '/produk' },
    { label: 'Portofolio', href: '/portofolio' },
    { label: 'Proyek', href: '/proyek' },
    { label: 'Kontak', href: '/kontak' },
];

const socials = computed(() => {
    const map = profile.value.socials || {};
    return [
        { key: 'facebook', icon: 'pi pi-facebook', url: map.facebook },
        { key: 'instagram', icon: 'pi pi-instagram', url: map.instagram },
        { key: 'linkedin', icon: 'pi pi-linkedin', url: map.linkedin },
        { key: 'youtube', icon: 'pi pi-youtube', url: map.youtube },
    ].filter((item) => item.url);
});

const whatsapp = computed(() => {
    const raw = profile.value.whatsapp || profile.value.phone || '';
    const digits = raw.replace(/\D/g, '');
    if (!digits) return null;
    return `https://wa.me/${digits.startsWith('0') ? '62' + digits.slice(1) : digits}`;
});

const telHref = computed(() => (profile.value.phone ? `tel:${profile.value.phone.replace(/\s/g, '')}` : null));

function isActive(path) {
    return path === '/' ? current.value === '/' : current.value.startsWith(path);
}

watch(() => page.url, () => {
    mobileOpen.value = false;
});
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <FlashToasts />

        <!-- Utility bar -->
        <div class="hidden bg-brand-950 text-slate-300 lg:block">
            <div class="container-page flex h-10 items-center justify-between text-xs">
                <div class="flex items-center gap-5">
                    <span class="inline-flex items-center gap-1.5">
                        <i class="pi pi-map-marker text-accent-400" />
                        <span class="max-w-md truncate">{{ profile.address || 'Sleman, Yogyakarta' }}</span>
                    </span>
                    <a v-if="profile.email" :href="`mailto:${profile.email}`" class="inline-flex items-center gap-1.5 hover:text-white">
                        <i class="pi pi-envelope text-accent-400" /> {{ profile.email }}
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    <a v-if="telHref" :href="telHref" class="inline-flex items-center gap-1.5 hover:text-white">
                        <i class="pi pi-phone text-accent-400" /> {{ profile.phone }}
                    </a>
                    <span class="h-4 w-px bg-white/15" />
                    <div class="flex items-center gap-2">
                        <a
                            v-for="social in socials"
                            :key="social.key"
                            :href="social.url"
                            target="_blank"
                            rel="noopener"
                            class="text-slate-400 transition hover:text-white"
                            :aria-label="social.key"
                        >
                            <i :class="social.icon" />
                        </a>
                    </div>
                    <span class="h-4 w-px bg-white/15" />
                    <Link href="/login" class="font-semibold text-slate-300 transition hover:text-white">
                        <i class="pi pi-user mr-1" /> Admin
                    </Link>
                </div>
            </div>
        </div>

        <!-- Header -->
        <header class="sticky top-0 z-40 border-b border-ink-200/70 bg-white/90 backdrop-blur-lg">
            <div class="container-page flex h-18 items-center justify-between gap-4 py-3">
                <Link href="/" class="flex shrink-0 items-center gap-3">
                    <img
                        :src="profile.logo_url || '/images/logo.png'"
                        :alt="profile.name || 'Meltech Solusindo'"
                        class="h-11 w-24 shrink-0 object-contain"
                        :style="{ objectFit: profile.logo_fit || 'contain', objectPosition: profile.logo_position_css || 'center center' }"
                    />
                    <div class="hidden leading-tight sm:block">
                        <p class="font-display text-base font-extrabold tracking-tight text-ink-900">MELTECH</p>
                        <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-brand-600">Solusindo</p>
                    </div>
                </Link>

                <nav class="hidden items-center gap-0.5 xl:flex">
                    <Link
                        v-for="item in nav"
                        :key="item.href"
                        :href="item.href"
                        class="nav-link"
                        :class="{ 'nav-link-active': isActive(item.href) }"
                    >
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="flex items-center gap-2">
                    <Link href="/kontak" class="btn-primary btn-sm hidden sm:inline-flex">
                        <i class="pi pi-comments text-xs" /> Konsultasi
                    </Link>
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-ink-200 text-ink-700 transition hover:bg-ink-50 xl:hidden"
                        aria-label="Buka menu"
                        :aria-expanded="mobileOpen"
                        @click="mobileOpen = !mobileOpen"
                    >
                        <i :class="mobileOpen ? 'pi pi-times' : 'pi pi-bars'" />
                    </button>
                </div>
            </div>

            <!-- Mobile menu -->
            <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="-translate-y-2 opacity-0"
                enter-to-class="translate-y-0 opacity-100"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div v-show="mobileOpen" class="border-t border-ink-100 bg-white xl:hidden">
                    <nav class="container-page grid gap-1 py-4">
                        <Link
                            v-for="item in nav"
                            :key="item.href"
                            :href="item.href"
                            class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold transition"
                            :class="isActive(item.href) ? 'bg-brand-50 text-brand-700' : 'text-ink-600 hover:bg-ink-50'"
                        >
                            {{ item.label }}
                            <i class="pi pi-angle-right text-xs" />
                        </Link>
                        <Link href="/testimoni" class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold text-ink-600 hover:bg-ink-50">
                            Testimoni
                            <i class="pi pi-angle-right text-xs" />
                        </Link>
                        <Link href="/legalitas" class="flex items-center justify-between rounded-xl px-4 py-3 text-sm font-semibold text-ink-600 hover:bg-ink-50">
                            Legalitas
                            <i class="pi pi-angle-right text-xs" />
                        </Link>
                        <a v-if="whatsapp" :href="whatsapp" target="_blank" rel="noopener" class="btn-primary mt-2">
                            <i class="pi pi-whatsapp" /> Hubungi via WhatsApp
                        </a>
                    </nav>
                </div>
            </Transition>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <!-- Footer -->
        <footer ref="footerEl" class="relative overflow-hidden bg-brand-950 text-slate-300">
            <div class="pointer-events-none absolute inset-0 radial-fade opacity-60" />
            <div class="container-page relative">
                <div class="grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4 lg:py-16">
                    <div class="sm:col-span-2 lg:col-span-1">
                        <div class="flex items-center gap-3">
                            <img
                                :src="profile.logo_url || '/images/logo.png'"
                                :alt="profile.name || 'Meltech Solusindo'"
                                class="h-11 w-28 rounded-lg bg-white/95 object-contain p-1.5"
                                :style="{ objectFit: profile.logo_fit || 'contain', objectPosition: profile.logo_position_css || 'center center' }"
                            />
                            <div class="leading-tight">
                                <p class="font-display text-base font-extrabold text-white">MELTECH</p>
                                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-accent-400">Solusindo</p>
                            </div>
                        </div>
                        <p class="mt-5 text-sm leading-relaxed text-slate-400">
                            {{ profile.tagline || 'Perusahaan jasa terintegrasi bidang mekanikal elektrikal: desain, instalasi, pemeliharaan, dan perbaikan.' }}
                        </p>
                        <div class="mt-5 flex items-center gap-2">
                            <a
                                v-for="social in socials"
                                :key="social.key"
                                :href="social.url"
                                target="_blank"
                                rel="noopener"
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/5 text-slate-300 ring-1 ring-white/10 transition hover:bg-white/15 hover:text-white"
                            >
                                <i :class="social.icon" />
                            </a>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-wider text-white">Jelajahi</h4>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            <li v-for="item in nav" :key="item.href">
                                <Link :href="item.href" class="text-slate-400 transition hover:text-accent-400">{{ item.label }}</Link>
                            </li>
                            <li><Link href="/testimoni" class="text-slate-400 transition hover:text-accent-400">Testimoni</Link></li>
                            <li><Link href="/legalitas" class="text-slate-400 transition hover:text-accent-400">Legalitas</Link></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-wider text-white">Layanan Kami</h4>
                        <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                            <li>HVAC / Tata Udara</li>
                            <li>Plumbing</li>
                            <li>Fire Fighting</li>
                            <li>Electrical</li>
                            <li>Communication & Control</li>
                            <li>Medical Gas</li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-wider text-white">Hubungi Kami</h4>
                        <ul class="mt-4 space-y-3 text-sm text-slate-400">
                            <li class="flex gap-3">
                                <i class="pi pi-map-marker mt-0.5 text-accent-400" />
                                <span>{{ profile.address }}</span>
                            </li>
                            <li v-if="profile.phone" class="flex gap-3">
                                <i class="pi pi-phone mt-0.5 text-accent-400" />
                                <a :href="telHref" class="transition hover:text-white">{{ profile.phone }}</a>
                            </li>
                            <li v-if="profile.email" class="flex gap-3">
                                <i class="pi pi-envelope mt-0.5 text-accent-400" />
                                <a :href="`mailto:${profile.email}`" class="break-all transition hover:text-white">{{ profile.email }}</a>
                            </li>
                            <li v-if="profile.website" class="flex gap-3">
                                <i class="pi pi-globe mt-0.5 text-accent-400" />
                                <span class="break-all">{{ profile.website }}</span>
                            </li>
                        </ul>
                        <Link href="/kontak" class="btn-accent btn-sm mt-5">
                            <i class="pi pi-send text-xs" /> Kirim Pesan
                        </Link>
                    </div>
                </div>

                <div class="divider-gradient opacity-20" />
                <div class="flex flex-col items-center gap-3 py-6 text-xs text-slate-500 sm:flex-row sm:justify-between">
                    <p>© {{ page.props.app?.year }} {{ profile.name || 'CV. Meltech Solusindo' }}. Seluruh hak cipta dilindungi.</p>
                    <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2">
                        <CreatorCredit tone="dark" />
                        <span class="hidden h-3 w-px bg-white/10 sm:block" />
                        <div class="flex items-center gap-3">
                            <Link href="/legalitas" class="transition hover:text-slate-300">Legalitas</Link>
                            <span class="h-3 w-px bg-white/10" />
                            <Link href="/login" class="transition hover:text-slate-300">Area Admin</Link>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="translate-y-2 opacity-0"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="translate-y-2 opacity-0"
        >
            <a
                v-if="whatsapp && current !== '/kontak' && !footerInView"
                :href="whatsapp"
                target="_blank"
                rel="noopener"
                class="fixed bottom-5 right-5 z-40 flex h-13 w-13 items-center justify-center rounded-full bg-emerald-500 text-white shadow-xl shadow-emerald-600/30 transition hover:scale-105 hover:bg-emerald-600"
                aria-label="Hubungi via WhatsApp"
            >
                <i class="pi pi-whatsapp text-xl" />
            </a>
        </Transition>
    </div>
</template>
