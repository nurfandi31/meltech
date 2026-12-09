<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import SectionHeading from '../Components/Public/SectionHeading.vue';
import ServiceCard from '../Components/Public/ServiceCard.vue';
import ProductCard from '../Components/Public/ProductCard.vue';
import PortfolioCard from '../Components/Public/PortfolioCard.vue';
import ProjectCard from '../Components/Public/ProjectCard.vue';
import CountUp from '../Components/Public/CountUp.vue';

const props = defineProps({
    services: { type: Array, default: () => [] },
    products: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
    portfolios: { type: Array, default: () => [] },
    featuredPortfolios: { type: Array, default: () => [] },
    projects: { type: Array, default: () => [] },
    testimonials: { type: Array, default: () => [] },
    videos: { type: Array, default: () => [] },
    stats: { type: Object, default: () => ({}) },
});

const page = usePage();
const profile = computed(() => page.props.profile || {});

const activeCategory = ref('all');
const videoDialog = ref(false);
const activeVideo = ref(null);

/* Parallax halus pada area hero mengikuti gerak kursor. */
const heroEl = ref(null);
const heroParallax = ref({ x: 0, y: 0 });
let pointerFrame = null;

function onHeroPointerMove(event) {
    if (!heroEl.value || pointerFrame) return;

    if (window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) return;

    const { clientX, clientY } = event;

    pointerFrame = requestAnimationFrame(() => {
        pointerFrame = null;

        const rect = heroEl.value?.getBoundingClientRect();
        if (!rect) return;

        const x = (clientX - rect.left) / rect.width - 0.5;
        const y = (clientY - rect.top) / rect.height - 0.5;

        heroEl.value.style.setProperty('--spot-x', `${(clientX - rect.left).toFixed(0)}px`);
        heroEl.value.style.setProperty('--spot-y', `${(clientY - rect.top).toFixed(0)}px`);
        heroParallax.value = { x, y };
    });
}

function onHeroPointerLeave() {
    heroParallax.value = { x: 0, y: 0 };
}

const heroMediaStyle = computed(() => ({
    transform: `translate3d(${(heroParallax.value.x * -18).toFixed(2)}px, ${(heroParallax.value.y * -18).toFixed(2)}px, 0)`,
}));

function openVideo(video) {
    activeVideo.value = video;
    videoDialog.value = true;
}

const portfolioList = computed(() => {
    if (activeCategory.value === 'all') {
        return props.portfolios.slice(0, 6);
    }
    return props.portfolios
        .filter((item) => item.category?.slug === activeCategory.value)
        .slice(0, 6);
});

const responsiveOptions = [
    { breakpoint: '1024px', numVisible: 2, numScroll: 1 },
    { breakpoint: '768px', numVisible: 1, numScroll: 1 },
    { breakpoint: '560px', numVisible: 1, numScroll: 1 },
];

const advantages = [
    { icon: 'pi pi-verified', title: 'Berpengalaman', text: 'Melayani proyek mekanikal elektrikal sejak tahun 2002.' },
    { icon: 'pi pi-users', title: 'Tenaga Ahli', text: 'Didukung tenaga ahli dan staf berpengalaman di bidangnya.' },
    { icon: 'pi pi-shield', title: 'Terintegrasi', text: 'Desain, instalasi, pemeliharaan, dan perbaikan dalam satu pintu.' },
    { icon: 'pi pi-star', title: 'Authorized Dealer', text: 'Bekerja sama dengan produsen dan pabrikan terpercaya.' },
];

const statsList = computed(() => [
    { label: 'Tahun Pengalaman', value: Number(props.stats.years ?? 0), suffix: '+' },
    { label: 'Proyek Terlaksana', value: Number(props.stats.projects ?? 0), suffix: '' },
    { label: 'Portofolio', value: Number(props.stats.portfolios ?? 0), suffix: '' },
    { label: 'Produk & Merek', value: Number(props.stats.products ?? 0), suffix: '' },
]);
</script>

<template>
    <PublicLayout>
        <!-- Hero -->
        <section
            ref="heroEl"
            class="hero-stage relative overflow-hidden bg-brand-950 text-white"
            @pointermove="onHeroPointerMove"
            @pointerleave="onHeroPointerLeave"
        >
            <div class="absolute inset-0 radial-fade animate-hue" />
            <div class="hero-spotlight absolute inset-0" />
            <div class="pointer-events-none absolute -left-24 top-10 h-80 w-80 animate-blob rounded-full bg-brand-500/25 blur-3xl" />
            <div class="pointer-events-none absolute -right-20 bottom-0 h-96 w-96 animate-blob rounded-full bg-accent-500/20 blur-3xl" style="animation-delay: -6s" />
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-44 bg-gradient-to-t from-brand-950 via-brand-950/60 to-transparent" />

            <div class="container-page relative grid items-center gap-12 py-16 lg:grid-cols-[1.05fr_0.95fr] lg:py-24">
                <div class="relative">
                    <p v-reveal class="eyebrow-light">
                        <span class="h-px w-7 bg-accent-400" />
                        Mekanikal · Elektrikal · Terintegrasi
                    </p>
                    <h1 v-reveal="80" class="mt-5 font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Desain, Instalasi &amp;
                        <span class="hero-gradient-text">Perawatan</span>
                        Mekanikal Elektrikal
                    </h1>
                    <p v-reveal="160" class="mt-5 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        {{ profile.tagline || 'Mitra terpercaya untuk kebutuhan tata udara, plumbing, kelistrikan, proteksi kebakaran, dan sistem gedung Anda.' }}
                    </p>

                    <div v-reveal="240" class="mt-8 flex flex-wrap gap-3">
                        <Link href="/kontak" class="btn-accent btn-shine">
                            <i class="pi pi-comments" /> Konsultasi Gratis
                        </Link>
                        <Link href="/layanan" class="btn-light btn-shine">
                            <i class="pi pi-cog" /> Lihat Layanan
                        </Link>
                    </div>

                    <div v-reveal="320" class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-xs font-semibold text-slate-300">
                        <span class="inline-flex items-center gap-2">
                            <i class="pi pi-check-circle text-accent-400" /> Berdiri sejak {{ profile.founded_year || 2002 }}
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <i class="pi pi-check-circle text-accent-400" /> Authorized Dealer
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <i class="pi pi-check-circle text-accent-400" /> Tim Profesional
                        </span>
                    </div>
                </div>

                <div v-reveal.right="200" class="relative">
                    <div class="absolute -inset-3 animate-pulse rounded-[2rem] bg-gradient-to-tr from-accent-500/30 via-brand-500/10 to-transparent blur-2xl" />
                    <div class="hero-media relative" :style="heroMediaStyle">
                        <div class="media-shine relative overflow-hidden rounded-[1.75rem] border border-white/15 bg-white/5 p-2 shadow-2xl shadow-black/40">
                            <img
                                :src="profile.hero_image_url || '/images/slider-bg.jpg'"
                                alt="Proyek Meltech Solusindo"
                                class="hero-photo h-72 w-full rounded-[1.4rem] object-cover sm:h-96 lg:h-[30rem]"
                                :style="{ objectFit: profile.hero_fit || 'cover', objectPosition: profile.hero_position_css || 'center center' }"
                            />
                            <div class="absolute inset-x-2 bottom-2 h-28 rounded-b-[1.4rem] bg-gradient-to-t from-brand-950/80 to-transparent" />
                            <div class="absolute bottom-5 left-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-[11px] font-semibold text-white backdrop-blur-md">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping-soft absolute inline-flex h-full w-full rounded-full bg-emerald-400" />
                                    <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400" />
                                </span>
                                Proyek berjalan
                            </div>
                        </div>
                    </div>

                    <div class="animate-float absolute -bottom-6 left-5 flex items-center gap-3 rounded-2xl bg-white p-4 shadow-xl shadow-black/20 sm:left-8">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-600 text-white shadow-lg shadow-brand-600/30">
                            <i class="pi pi-building text-xl" />
                        </div>
                        <div>
                            <p class="font-display text-2xl font-extrabold leading-none text-ink-900">{{ stats.portfolios ?? 0 }}+</p>
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-ink-400">Portofolio Proyek</p>
                        </div>
                    </div>

                    <div class="animate-float-slow absolute -right-3 top-6 hidden items-center gap-2 rounded-xl bg-accent-500 px-4 py-3 text-ink-950 shadow-lg shadow-accent-600/30 sm:flex" style="animation-delay: -2s">
                        <i class="pi pi-star-fill" />
                        <span class="text-sm font-bold">Terpercaya</span>
                    </div>

                    <div class="pointer-events-none absolute -bottom-12 -right-10 hidden h-32 w-32 animate-spin-slow rounded-full border border-dashed border-accent-400/30 lg:block" />
                </div>
            </div>

            <div class="relative z-10 hidden justify-center pb-7 lg:flex">
                <span class="scroll-cue" aria-hidden="true"><span class="scroll-cue-dot" /></span>
            </div>
        </section>

        <!-- Stats -->
        <div class="container-page relative z-10 -mt-10">
            <div class="card-3d grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-ink-200 bg-ink-200 lg:grid-cols-4">
                <div
                    v-for="(stat, index) in statsList"
                    :key="stat.label"
                    v-reveal="{ delay: 80 * index }"
                    class="group bg-white px-5 py-6 text-center transition duration-300 hover:bg-brand-50/60 sm:px-6"
                >
                    <p class="font-display text-3xl font-extrabold tracking-tight text-brand-700 transition group-hover:-translate-y-0.5 sm:text-4xl">
                        <CountUp :value="stat.value" :suffix="stat.suffix" />
                    </p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-ink-400">{{ stat.label }}</p>
                </div>
            </div>
        </div>

        <!-- Advantages -->
        <section class="section-tight">
            <div class="container-page grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="(item, index) in advantages"
                    :key="item.title"
                    v-reveal="{ delay: 90 * index }"
                    class="surface card-3d group flex items-start gap-4 p-5"
                >
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 transition duration-300 group-hover:scale-110 group-hover:bg-brand-600 group-hover:text-white group-hover:shadow-lg group-hover:shadow-brand-600/30">
                        <i :class="item.icon" />
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-ink-900">{{ item.title }}</h3>
                        <p class="mt-1 text-xs leading-relaxed text-ink-500">{{ item.text }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- About -->
        <section class="section relative overflow-hidden bg-white">
            <div class="pointer-events-none absolute -left-28 top-20 h-72 w-72 animate-blob rounded-full bg-brand-100/70 blur-3xl" />
            <div class="pointer-events-none absolute -right-24 bottom-10 h-64 w-64 animate-blob rounded-full bg-accent-400/10 blur-3xl" style="animation-delay: -8s" />
            <div class="container-page relative grid items-center gap-12 lg:grid-cols-2">
                <div v-reveal.left class="relative">
                    <div class="group relative overflow-hidden rounded-2xl border border-ink-200 shadow-xl shadow-ink-900/5">
                        <img
                            :src="profile.about_image_url || '/images/about-img.jpg'"
                            alt="Tentang Meltech Solusindo"
                            class="h-80 w-full object-cover transition duration-700 group-hover:scale-105 sm:h-[28rem]"
                            :style="{ objectFit: profile.about_fit || 'cover', objectPosition: profile.about_position_css || 'center center' }"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-950/25 via-transparent to-transparent" />
                    </div>
                    <div class="pointer-events-none absolute -left-6 -top-6 h-20 w-20 animate-spin-slow rounded-2xl border-2 border-dashed border-brand-300/60" />
                    <div class="animate-float absolute -bottom-5 -right-2 rounded-2xl bg-brand-600 px-6 py-5 text-white shadow-xl shadow-brand-600/30 sm:right-6">
                        <p class="font-display text-3xl font-extrabold leading-none">{{ stats.years ?? 0 }}<span class="text-accent-400">+</span></p>
                        <p class="mt-1 text-[11px] font-semibold uppercase tracking-wide text-brand-100">Tahun Pengalaman</p>
                    </div>
                </div>

                <div v-reveal.right="120">
                    <p class="eyebrow"><span class="h-px w-6 bg-brand-500" /> Tentang Kami</p>
                    <h2 class="mt-3 heading-2">Mitra terintegrasi kebutuhan mekanikal elektrikal gedung Anda</h2>
                    <p class="mt-4 line-clamp-3 text-base leading-relaxed text-ink-500">{{ profile.about }}</p>

                    <ul class="mt-6 space-y-3">
                        <li
                            v-for="(point, index) in ['Desain dan perancangan sistem', 'Pelaksanaan dan instalasi', 'Pemeliharaan dan perbaikan']"
                            :key="point"
                            v-reveal="{ delay: 200 + index * 90 }"
                            class="flex items-start gap-3 text-sm font-medium text-ink-700"
                        >
                            <span class="mt-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-brand-50 text-[10px] text-brand-600"><i class="pi pi-check" /></span>
                            {{ point }}
                        </li>
                    </ul>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <Link href="/tentang" class="btn-primary btn-shine">
                            Selengkapnya <i class="pi pi-arrow-right text-xs" />
                        </Link>
                        <Link href="/legalitas" class="btn-outline">Legalitas Perusahaan</Link>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services -->
        <section class="section relative overflow-hidden bg-ink-50">
            <div class="pointer-events-none absolute right-0 top-0 h-72 w-72 rounded-full bg-brand-100/60 blur-3xl" />
            <div class="container-page relative">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <SectionHeading
                        v-reveal
                        eyebrow="Layanan Kami"
                        title="Solusi lengkap mekanikal & elektrikal"
                        description="Layanan terintegrasi untuk gedung perkantoran, perguruan tinggi, rumah sakit, hotel, laboratorium, dan pusat perbelanjaan."
                    />
                    <Link v-reveal.right="100" href="/layanan" class="btn-outline shrink-0">
                        Semua Layanan <i class="pi pi-arrow-right text-xs" />
                    </Link>
                </div>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <ServiceCard
                        v-for="(service, index) in services.slice(0, 6)"
                        :key="service.id"
                        v-reveal.zoom="{ delay: 80 * (index % 3) }"
                        :service="service"
                        :index="index"
                    />
                </div>
            </div>
        </section>

        <!-- Products -->
        <section class="section relative overflow-hidden bg-white">
            <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-accent-400/10 blur-3xl" />
            <div class="container-page relative">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <SectionHeading
                        v-reveal
                        eyebrow="Produk & Merek"
                        title="Authorized dealer produk terpercaya"
                        description="Kami bekerja sama dengan produsen dan pabrikan terkemuka untuk kebutuhan proyek Anda."
                    />
                    <Link v-reveal.right="100" href="/produk" class="btn-outline shrink-0">
                        Lihat Semua <i class="pi pi-arrow-right text-xs" />
                    </Link>
                </div>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <ProductCard
                        v-for="(product, index) in products"
                        :key="product.id"
                        v-reveal.zoom="{ delay: 70 * (index % 4) }"
                        :product="product"
                    />
                </div>
            </div>
        </section>

        <!-- Portfolio -->
        <section class="section relative overflow-hidden bg-ink-50">
            <div class="pointer-events-none absolute -right-24 top-24 h-80 w-80 rounded-full bg-brand-100/70 blur-3xl" />
            <div class="container-page relative">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <SectionHeading
                        v-reveal
                        eyebrow="Portofolio"
                        title="Rekam jejak proyek yang telah kami kerjakan"
                        description="Pengalaman menangani proyek desain maupun pelaksanaan di berbagai institusi."
                    />
                    <Link v-reveal.right="100" href="/portofolio" class="btn-outline shrink-0">
                        Semua Portofolio <i class="pi pi-arrow-right text-xs" />
                    </Link>
                </div>

                <div v-reveal="80" class="mt-8 flex flex-wrap gap-2">
                    <button
                        type="button"
                        class="rounded-full px-4 py-2 text-xs font-bold transition duration-300 hover:-translate-y-0.5"
                        :class="activeCategory === 'all' ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/25' : 'bg-white text-ink-600 ring-1 ring-ink-200 hover:ring-brand-300'"
                        @click="activeCategory = 'all'"
                    >
                        Semua
                    </button>
                    <button
                        v-for="category in categories"
                        :key="category.id"
                        type="button"
                        class="rounded-full px-4 py-2 text-xs font-bold transition duration-300 hover:-translate-y-0.5"
                        :class="activeCategory === category.slug ? 'bg-brand-600 text-white shadow-lg shadow-brand-600/25' : 'bg-white text-ink-600 ring-1 ring-ink-200 hover:ring-brand-300'"
                        @click="activeCategory = category.slug"
                    >
                        {{ category.name }}
                        <span class="ml-1 opacity-70">{{ category.portfolios_count }}</span>
                    </button>
                </div>

                <div :key="activeCategory" class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <PortfolioCard
                        v-for="(item, index) in portfolioList"
                        :key="item.id"
                        v-reveal.zoom="{ delay: 70 * (index % 3) }"
                        :portfolio="item"
                    />
                </div>

                <div v-if="!portfolioList.length" class="animate-pop-in mt-6 rounded-2xl border border-dashed border-ink-200 bg-white px-6 py-12 text-center text-sm text-ink-500">
                    Belum ada portofolio pada kategori ini.
                </div>
            </div>
        </section>

        <!-- Projects -->
        <section class="section relative overflow-hidden bg-brand-950">
            <div class="absolute inset-0 hero-grid opacity-50" />
            <div class="absolute inset-0 radial-fade opacity-40" />
            <div class="pointer-events-none absolute -left-20 top-16 h-72 w-72 animate-blob rounded-full bg-brand-500/20 blur-3xl" />
            <div class="pointer-events-none absolute -right-24 bottom-0 h-80 w-80 animate-blob rounded-full bg-accent-500/15 blur-3xl" style="animation-delay: -7s" />
            <div class="container-page relative">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <SectionHeading
                        v-reveal
                        light
                        eyebrow="Proyek"
                        title="Dipercaya untuk proyek-proyek penting"
                        description="Beberapa proyek yang telah kami selesaikan di sektor pendidikan, perhotelan, dan fasilitas publik."
                    />
                    <Link v-reveal.right="100" href="/proyek" class="btn-light btn-shine shrink-0">
                        Semua Proyek <i class="pi pi-arrow-right text-xs" />
                    </Link>
                </div>

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <ProjectCard
                        v-for="(project, index) in projects"
                        :key="project.id"
                        v-reveal.zoom="{ delay: 80 * index }"
                        :project="project"
                    />
                </div>
            </div>
        </section>

        <!-- Video Documentation -->
        <section v-if="videos.length" class="section relative overflow-hidden bg-white">
            <div class="pointer-events-none absolute -right-24 bottom-10 h-72 w-72 rounded-full bg-brand-100/70 blur-3xl" />
            <div class="container-page relative">
                <SectionHeading
                    v-reveal
                    eyebrow="Galeri"
                    title="Dokumentasi video"
                    description="Saksikan langsung aktivitas dan hasil pekerjaan mekanikal elektrikal kami melalui video berikut."
                />

                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <button
                        v-for="(video, index) in videos"
                        :key="video.id"
                        v-reveal.zoom="{ delay: 70 * (index % 3) }"
                        type="button"
                        class="card-3d group overflow-hidden rounded-2xl border border-ink-200 bg-white text-left"
                        @click="openVideo(video)"
                    >
                        <div class="relative aspect-video overflow-hidden bg-ink-900">
                            <img
                                v-if="video.thumbnail_url"
                                :src="video.thumbnail_url"
                                :alt="video.title"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            />
                            <div v-else class="flex h-full w-full items-center justify-center text-white/40">
                                <i class="pi pi-video text-3xl" />
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-ink-950/70 via-ink-950/10 to-transparent" />
                            <span class="absolute inset-0 flex items-center justify-center">
                                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-white/90 text-brand-700 shadow-lg transition duration-300 group-hover:scale-110 group-hover:bg-accent-500 group-hover:text-ink-950">
                                    <i class="pi pi-play text-lg" />
                                </span>
                            </span>
                        </div>
                        <div class="p-5">
                            <p class="line-clamp-2 text-sm font-bold text-ink-900">{{ video.title }}</p>
                            <p v-if="video.description" class="mt-1 line-clamp-2 text-xs leading-relaxed text-ink-500">{{ video.description }}</p>
                            <p class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-brand-600">
                                <i class="pi pi-play text-[10px]" /> Putar video
                            </p>
                        </div>
                    </button>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="section relative overflow-hidden bg-white">
            <div class="pointer-events-none absolute -left-20 top-24 h-64 w-64 animate-blob rounded-full bg-accent-400/10 blur-3xl" />
            <div class="container-page relative">
                <SectionHeading
                    v-reveal
                    align="center"
                    eyebrow="Testimoni"
                    title="Apa kata mereka tentang kami"
                    description="Kepercayaan klien adalah fondasi layanan kami."
                />

                <div v-if="testimonials.length" v-reveal.zoom="120" class="mt-10">
                    <Carousel
                        :value="testimonials"
                        :num-visible="2"
                        :num-scroll="1"
                        :responsive-options="responsiveOptions"
                        :autoplay-interval="6000"
                        circular
                        :show-indicators="false"
                    >
                        <template #item="{ data }">
                            <div class="h-full px-2 py-2 pb-3">
                                <div class="card-3d group flex h-full flex-col rounded-2xl border border-ink-200 bg-ink-50/60 p-6">
                                    <div class="flex items-center justify-between">
                                        <Rating :model-value="data.rating || 5" readonly :cancel="false" class="text-accent-500" />
                                        <i class="pi pi-quote-right text-2xl text-brand-200 transition duration-300 group-hover:scale-110 group-hover:text-brand-300" />
                                    </div>
                                    <p class="mt-4 flex-1 text-sm leading-relaxed text-ink-600">“{{ data.message }}”</p>
                                    <div class="mt-5 flex items-center gap-3 border-t border-ink-200 pt-4">
                                        <Avatar
                                            v-if="data.avatar_url"
                                            :image="data.avatar_url"
                                            shape="circle"
                                            size="large"
                                        />
                                        <div v-else class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">
                                            {{ data.name?.charAt(0) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-ink-900">{{ data.name }}</p>
                                            <p class="text-xs text-ink-400">{{ data.role }}{{ data.company ? ' · ' + data.company : '' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </Carousel>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="section-tight overflow-hidden bg-ink-50">
            <div class="container-page">
                <div v-reveal class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-700 via-brand-800 to-brand-950 px-6 py-12 text-white shadow-2xl shadow-brand-900/20 sm:px-10 lg:px-14">
                    <div class="absolute inset-0 hero-grid opacity-40" />
                    <div class="animate-gradient absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(245,158,11,0.22),transparent_45%),radial-gradient(circle_at_80%_80%,rgba(59,130,246,0.3),transparent_50%)]" />
                    <div class="pointer-events-none absolute -left-16 -top-20 h-56 w-56 animate-blob rounded-full border border-white/10 bg-white/5 backdrop-blur-3xl" />
                    <div class="pointer-events-none absolute -bottom-24 -right-10 h-64 w-64 animate-spin-slow rounded-full border border-dashed border-accent-400/25" />
                    <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                        <div v-reveal.left="80" class="max-w-2xl">
                            <p class="eyebrow-light">Siap Memulai Proyek?</p>
                            <h2 class="mt-3 font-display text-3xl font-extrabold leading-tight text-white sm:text-4xl">
                                Konsultasikan kebutuhan mekanikal elektrikal Anda bersama kami
                            </h2>
                            <p class="mt-3 text-sm text-brand-100 sm:text-base">
                                Tim kami siap membantu mulai dari perencanaan hingga pemeliharaan.
                            </p>
                        </div>
                        <div v-reveal.right="160" class="flex flex-col gap-3 sm:flex-row">
                            <Link href="/kontak" class="btn-accent btn-shine">
                                <i class="pi pi-send" /> Hubungi Kami
                            </Link>
                            <a v-if="profile.phone" :href="`tel:${profile.phone.replace(/\s/g, '')}`" class="btn-light btn-shine">
                                <i class="pi pi-phone" /> {{ profile.phone }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <Dialog
            v-model:visible="videoDialog"
            modal
            :header="activeVideo?.title || 'Dokumentasi Video'"
            :style="{ width: '56rem' }"
            :breakpoints="{ '768px': '95vw' }"
            @hide="activeVideo = null"
        >
            <div v-if="activeVideo" class="space-y-3">
                <div class="aspect-video overflow-hidden rounded-xl bg-black">
                    <iframe
                        v-if="activeVideo.embed_url"
                        :src="activeVideo.embed_url"
                        :title="activeVideo.title"
                        class="h-full w-full"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen
                    />
                    <video
                        v-else-if="activeVideo.video_file_url"
                        :src="activeVideo.video_file_url"
                        controls
                        autoplay
                        class="h-full w-full"
                    />
                    <div v-else class="flex h-full items-center justify-center text-sm text-white/60">
                        Video belum tersedia.
                    </div>
                </div>
                <p v-if="activeVideo.description" class="text-sm leading-relaxed text-ink-500">{{ activeVideo.description }}</p>
            </div>
        </Dialog>
    </PublicLayout>
</template>
