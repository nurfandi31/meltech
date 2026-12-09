<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import StatCard from '../../Components/Admin/StatCard.vue';

const props = defineProps({
    counts: { type: Object, default: () => ({}) },
    byCategory: { type: Array, default: () => [] },
    recentMessages: { type: Array, default: () => [] },
    recentProjects: { type: Array, default: () => [] },
    health: { type: Object, default: () => ({}) },
});

const page = usePage();
const profile = computed(() => page.props.profile || {});
const user = computed(() => page.props.auth?.user || {});
const firstName = computed(() => (user.value.name || 'Admin').split(' ')[0]);
const location = computed(() => {
    const parts = (profile.value.address || '')
        .split(',')
        .map((part) => part.trim())
        .filter(Boolean);

    if (parts.length >= 2) {
        return parts.slice(-2).join(', ');
    }

    return profile.value.address || 'Sleman, Yogyakarta';
});
const today = computed(() => new Intl.DateTimeFormat('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
}).format(new Date()));

const greeting = computed(() => {
    const hour = new Date().getHours();

    if (hour < 11) return 'Selamat pagi';
    if (hour < 15) return 'Selamat siang';
    if (hour < 19) return 'Selamat sore';

    return 'Selamat malam';
});

const maxCategory = computed(() => Math.max(1, ...props.byCategory.map((item) => item.portfolios_count)));
const totalContent = computed(() => ['portfolio', 'products', 'projects', 'services', 'testimonials', 'documents', 'videos']
    .reduce((total, key) => total + Number(props.counts[key] ?? 0), 0));

const health = computed(() => ({
    score: 0,
    done: 0,
    total: 0,
    checks: [],
    ...(props.health || {}),
}));

const nextPriority = computed(() => health.value.checks?.find((check) => !check.done) || null);
const healthRingStyle = computed(() => {
    const score = Math.min(100, Math.max(0, Number(health.value.score) || 0));

    return {
        background: `conic-gradient(#2563eb 0% ${score}%, #e2e8f0 ${score}% 100%)`,
    };
});

const primaryStats = computed(() => [
    {
        label: 'Portofolio',
        value: props.counts.portfolio ?? 0,
        icon: 'pi pi-briefcase',
        tone: 'brand',
        hint: 'Karya desain dan pelaksanaan',
        meta: `${props.counts.featured_portfolio ?? 0} unggulan`,
        href: '/admin/portfolios',
    },
    {
        label: 'Produk',
        value: props.counts.products ?? 0,
        icon: 'pi pi-box',
        tone: 'violet',
        hint: 'Katalog merek dan produk',
        meta: `${props.counts.active_products ?? 0} aktif`,
        href: '/admin/products',
    },
    {
        label: 'Proyek',
        value: props.counts.projects ?? 0,
        icon: 'pi pi-building',
        tone: 'emerald',
        hint: 'Dokumentasi proyek terpilih',
        meta: `${props.counts.published_projects ?? 0} terpublikasi`,
        href: '/admin/projects',
    },
    {
        label: 'Pesan',
        value: props.counts.messages ?? 0,
        icon: 'pi pi-envelope',
        tone: 'amber',
        hint: 'Interaksi dari formulir kontak',
        meta: (props.counts.unread ?? 0) > 0 ? `${props.counts.unread} belum dibaca` : 'Kotak masuk bersih',
        href: '/admin/messages',
    },
]);

const pulseStats = computed(() => [
    { label: 'Total konten', value: totalContent.value, icon: 'pi pi-database' },
    { label: 'Portofolio', value: props.counts.portfolio ?? 0, icon: 'pi pi-briefcase' },
    { label: 'Proyek publish', value: props.counts.published_projects ?? 0, icon: 'pi pi-building' },
    { label: 'Pesan baru', value: props.counts.unread ?? 0, icon: 'pi pi-envelope' },
]);

const secondaryStats = computed(() => [
    { label: 'Layanan', value: props.counts.services ?? 0, icon: 'pi pi-cog', tone: 'bg-sky-50 text-sky-600', href: '/admin/services' },
    { label: 'Testimoni', value: props.counts.testimonials ?? 0, icon: 'pi pi-comment', tone: 'bg-rose-50 text-rose-600', href: '/admin/testimonials' },
    { label: 'Legalitas', value: props.counts.documents ?? 0, icon: 'pi pi-verified', tone: 'bg-emerald-50 text-emerald-600', href: '/admin/documents' },
    { label: 'Pengguna', value: props.counts.users ?? 0, icon: 'pi pi-users', tone: 'bg-brand-50 text-brand-600', href: '/admin/users' },
]);

const quickActions = [
    {
        label: 'Tambah Produk',
        description: 'Perluas katalog merek',
        href: '/admin/products',
        icon: 'pi pi-box',
        tone: 'bg-brand-50 text-brand-600',
    },
    {
        label: 'Tambah Portofolio',
        description: 'Publikasikan karya baru',
        href: '/admin/portfolios',
        icon: 'pi pi-briefcase',
        tone: 'bg-violet-50 text-violet-600',
    },
    {
        label: 'Tambah Proyek',
        description: 'Dokumentasikan proyek',
        href: '/admin/projects',
        icon: 'pi pi-building',
        tone: 'bg-emerald-50 text-emerald-600',
    },
    {
        label: 'Profil Perusahaan',
        description: 'Identitas dan aset visual',
        href: '/admin/profil',
        icon: 'pi pi-sliders-h',
        tone: 'bg-accent-500/10 text-accent-600',
    },
];

const categoryStyles = [
    { soft: 'bg-brand-50 text-brand-700', bar: 'from-brand-500 to-brand-700' },
    { soft: 'bg-accent-500/10 text-accent-600', bar: 'from-accent-400 to-accent-600' },
    { soft: 'bg-emerald-50 text-emerald-700', bar: 'from-emerald-400 to-emerald-600' },
    { soft: 'bg-violet-50 text-violet-700', bar: 'from-violet-400 to-violet-600' },
];

const avatarTones = [
    'bg-brand-100 text-brand-700',
    'bg-accent-500/10 text-accent-600',
    'bg-emerald-100 text-emerald-700',
    'bg-violet-100 text-violet-700',
    'bg-sky-100 text-sky-700',
];

function formatDate(value) {
    if (!value) return '-';

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) return '-';

    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
}

function initials(name) {
    return (name || '?')
        .split(' ')
        .filter(Boolean)
        .map((part) => part.charAt(0))
        .slice(0, 2)
        .join('')
        .toUpperCase();
}
</script>

<template>
    <AdminLayout title="Dashboard" subtitle="Pusat kendali konten dan aktivitas website Meltech.">
        <template #actions>
            <Link href="/" target="_blank" class="btn-outline btn-sm">
                <i class="pi pi-external-link text-xs" /> Lihat Website
            </Link>
            <Link href="/admin/messages" class="btn-primary btn-sm">
                <i class="pi pi-inbox text-xs" /> Pesan Masuk
                <span v-if="counts.unread" class="ml-1 rounded-full bg-white/20 px-1.5 text-[10px]">{{ counts.unread }}</span>
            </Link>
        </template>

        <!-- Brand hero / control center -->
        <section class="relative overflow-hidden rounded-[1.75rem] bg-brand-950 text-white shadow-2xl shadow-brand-950/20">
            <div class="absolute inset-0 hero-grid opacity-50" />
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_12%_0%,rgba(59,130,246,0.36),transparent_42%),radial-gradient(circle_at_88%_14%,rgba(245,158,11,0.2),transparent_38%)]" />
            <div class="pointer-events-none absolute -bottom-32 -right-24 h-80 w-80 rounded-full border border-white/5" />
            <div class="pointer-events-none absolute -bottom-20 -right-12 h-56 w-56 rounded-full border border-white/5" />

            <div class="relative grid gap-7 p-6 sm:p-8 lg:grid-cols-[1.35fr_1fr] lg:items-stretch">
                <div class="flex min-w-0 flex-col">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white p-1.5 shadow-lg shadow-black/20">
                            <img
                                :src="profile.logo_url || '/images/logo.png'"
                                :alt="profile.name || 'Meltech Solusindo'"
                                class="h-full w-full object-contain"
                                :style="{ objectFit: profile.logo_fit || 'contain', objectPosition: profile.logo_position_css || 'center center' }"
                            />
                        </span>
                        <div class="leading-tight">
                            <p class="text-[10px] font-bold uppercase tracking-[0.28em] text-accent-400">Meltech Control Center</p>
                            <p class="mt-0.5 text-sm font-bold text-white">{{ profile.name || 'CV. Meltech Solusindo' }}</p>
                        </div>
                        <span class="ml-auto hidden items-center gap-1.5 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-2.5 py-1 text-[10px] font-bold text-emerald-300 sm:inline-flex">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.8)]" />
                            Sistem aktif
                        </span>
                    </div>

                    <p class="mt-7 text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">{{ greeting }}, {{ firstName }}</p>
                    <h2 class="mt-2 max-w-2xl font-display text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl">
                        Kendalikan seluruh konten <span class="text-accent-400">Meltech</span> dari satu tempat.
                    </h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-300">
                        Pantau portofolio, proyek, produk, dan pesan masuk. Semua konten website tersaji ringkas dan siap ditindaklanjuti.
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-2">
                        <Link
                            href="/admin/portfolios"
                            class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-brand-950 shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:bg-brand-50"
                        >
                            <i class="pi pi-plus text-[10px]" /> Tambah Portofolio
                        </Link>
                        <Link
                            href="/admin/profil"
                            class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-xs font-bold text-white backdrop-blur transition hover:bg-white/10"
                        >
                            <i class="pi pi-sliders-h text-[10px]" /> Perbarui Profil
                        </Link>
                        <Link href="/" target="_blank" class="inline-flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold text-slate-300 transition hover:text-white">
                            Lihat website <i class="pi pi-arrow-up-right text-[10px]" />
                        </Link>
                    </div>

                    <div class="mt-auto flex flex-wrap items-center gap-x-5 gap-y-2 pt-6 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">
                        <span class="inline-flex items-center gap-1.5"><i class="pi pi-map-marker text-accent-400" /> {{ location }}</span>
                        <span class="inline-flex items-center gap-1.5"><i class="pi pi-calendar text-accent-400" /> Sejak {{ profile.founded_year || 2002 }}</span>
                    </div>
                </div>

                <div class="relative min-w-0">
                    <div class="flex h-full flex-col rounded-2xl border border-white/10 bg-white/[0.055] p-5 backdrop-blur-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Ringkasan hari ini</p>
                                <p class="mt-1 text-sm font-bold text-white">{{ today }}</p>
                            </div>
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-accent-500/15 text-accent-400">
                                <i class="pi pi-bolt text-xs" />
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2">
                            <div
                                v-for="tile in pulseStats"
                                :key="tile.label"
                                class="rounded-xl border border-white/10 bg-white/[0.045] p-3 transition hover:bg-white/[0.07]"
                            >
                                <div class="flex items-center gap-2 text-slate-400">
                                    <i :class="tile.icon" class="text-[10px] text-accent-400" />
                                    <span class="text-[9px] font-bold uppercase tracking-[0.14em]">{{ tile.label }}</span>
                                </div>
                                <p class="mt-2 font-display text-xl font-extrabold tracking-tight text-white">{{ tile.value }}</p>
                            </div>
                        </div>

                        <div class="mt-4 rounded-xl border border-white/10 bg-brand-900/60 p-3.5">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Kesiapan website</p>
                                    <p class="mt-1 text-xs text-slate-300">{{ health.done }}/{{ health.total }} modul siap tampil</p>
                                </div>
                                <span class="font-display text-2xl font-extrabold text-accent-400">{{ health.score }}%</span>
                            </div>
                            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10">
                                <div class="h-full rounded-full bg-gradient-to-r from-accent-400 to-accent-500 transition-all duration-700" :style="{ width: `${health.score}%` }" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Key metrics -->
        <section class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <StatCard v-for="stat in primaryStats" :key="stat.label" v-bind="stat" />
        </section>

        <div class="mt-4 grid gap-4 xl:grid-cols-12">
            <!-- Portfolio distribution -->
            <section class="admin-card overflow-hidden xl:col-span-7">
                <div class="flex flex-col gap-3 border-b border-ink-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <i class="pi pi-chart-bar" />
                        </span>
                        <div>
                            <h3 class="font-display text-base font-bold text-ink-900">Portofolio per kategori</h3>
                            <p class="text-xs text-ink-500">Komposisi karya desain dan pelaksanaan.</p>
                        </div>
                    </div>
                    <Link href="/admin/portfolios" class="btn-ghost btn-sm self-start sm:self-auto">
                        Kelola <i class="pi pi-arrow-right text-[10px]" />
                    </Link>
                </div>

                <div class="p-5">
                    <div class="space-y-5">
                        <div v-for="(category, index) in byCategory" :key="category.id">
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <div class="flex min-w-0 items-center gap-2">
                                    <span
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-[10px] font-extrabold"
                                        :class="(categoryStyles[index % categoryStyles.length]).soft"
                                    >
                                        {{ String(index + 1).padStart(2, '0') }}
                                    </span>
                                    <span class="truncate font-semibold text-ink-700">{{ category.name }}</span>
                                </div>
                                <span class="shrink-0 font-display text-sm font-extrabold text-ink-900">
                                    {{ category.portfolios_count }} <span class="text-[10px] font-semibold text-ink-400">karya</span>
                                </span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-ink-100">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r transition-all duration-700"
                                    :class="(categoryStyles[index % categoryStyles.length]).bar"
                                    :style="{ width: `${(category.portfolios_count / maxCategory) * 100}%` }"
                                />
                            </div>
                        </div>

                        <div v-if="!byCategory.length" class="rounded-xl border border-dashed border-ink-200 bg-ink-50/60 p-6 text-center">
                            <i class="pi pi-tags text-xl text-ink-300" />
                            <p class="mt-2 text-sm font-semibold text-ink-600">Belum ada kategori portofolio.</p>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-2 border-t border-ink-100 pt-4 sm:grid-cols-4">
                        <Link
                            v-for="item in secondaryStats"
                            :key="item.label"
                            :href="item.href"
                            class="group rounded-xl border border-ink-100 bg-ink-50/60 p-3 transition hover:-translate-y-0.5 hover:border-brand-200 hover:bg-white hover:shadow-sm"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg text-xs" :class="item.tone">
                                    <i :class="item.icon" />
                                </span>
                                <span class="font-display text-lg font-extrabold text-ink-900">{{ item.value }}</span>
                            </div>
                            <p class="mt-2 text-[9px] font-bold uppercase tracking-[0.14em] text-ink-500">{{ item.label }}</p>
                        </Link>
                    </div>

                    <div class="mt-4 flex items-center gap-3 rounded-xl border border-accent-500/15 bg-accent-500/[0.06] p-3.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-accent-500/15 text-accent-600">
                            <i class="pi pi-star-fill text-xs" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-ink-800">{{ counts.featured_portfolio ?? 0 }} portofolio unggulan</p>
                            <p class="text-[11px] text-ink-500">Tampil sebagai karya pilihan di halaman utama.</p>
                        </div>
                        <Link href="/admin/portfolios" class="shrink-0 text-[10px] font-bold uppercase tracking-wider text-accent-600 transition hover:text-accent-700">
                            Atur
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Website readiness -->
            <section class="admin-card overflow-hidden xl:col-span-5">
                <div class="flex items-center justify-between gap-4 border-b border-ink-100 bg-gradient-to-r from-brand-50/70 to-white px-5 py-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-600">Prioritas konten</p>
                        <h3 class="mt-1 font-display text-base font-bold text-ink-900">Kesiapan website</h3>
                        <p class="mt-0.5 text-xs text-ink-500">Pastikan seluruh modul siap tampil.</p>
                    </div>
                    <div class="relative h-16 w-16 shrink-0 rounded-full" :style="healthRingStyle">
                        <div class="absolute inset-[5px] flex flex-col items-center justify-center rounded-full bg-white">
                            <span class="font-display text-sm font-extrabold leading-none text-ink-900">{{ health.score }}%</span>
                            <span class="mt-0.5 text-[7px] font-bold uppercase tracking-[0.16em] text-ink-400">siap</span>
                        </div>
                    </div>
                </div>

                <div class="p-5">
                    <div class="flex items-center justify-between text-xs">
                        <p class="font-semibold text-ink-600">{{ health.done }} dari {{ health.total }} modul siap</p>
                        <span
                            class="rounded-full px-2 py-1 text-[9px] font-bold uppercase tracking-wider"
                            :class="health.score === 100 ? 'bg-emerald-50 text-emerald-700' : 'bg-accent-500/10 text-accent-600'"
                        >
                            {{ health.score === 100 ? 'Sempurna' : 'Perlu perhatian' }}
                        </span>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-ink-100">
                        <div class="h-full rounded-full bg-gradient-to-r from-brand-500 via-brand-600 to-accent-500 transition-all duration-700" :style="{ width: `${health.score}%` }" />
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                        <Link
                            v-for="check in health.checks"
                            :key="check.key"
                            :href="check.href"
                            :title="check.description"
                            class="group flex items-center gap-2 rounded-xl border border-transparent px-2 py-2 transition hover:border-ink-100 hover:bg-ink-50/70"
                        >
                            <span
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-[10px]"
                                :class="check.done ? 'bg-emerald-50 text-emerald-600' : 'bg-accent-500/10 text-accent-600'"
                            >
                                <i :class="check.done ? 'pi pi-check' : check.icon" />
                            </span>
                            <span class="min-w-0 flex-1 truncate text-[11px] font-semibold" :class="check.done ? 'text-ink-600' : 'text-ink-900'">
                                {{ check.label }}
                            </span>
                            <span v-if="!check.done" class="h-1.5 w-1.5 shrink-0 rounded-full bg-accent-500" />
                            <i v-else class="pi pi-check-circle shrink-0 text-[12px] text-emerald-500" />
                        </Link>
                    </div>

                    <div v-if="nextPriority" class="mt-4 flex items-center gap-2 rounded-xl border border-accent-500/15 bg-accent-500/[0.06] p-3">
                        <i class="pi pi-info-circle text-xs text-accent-600" />
                        <p class="min-w-0 text-[10px] leading-relaxed text-ink-600">
                            Berikutnya: <span class="font-bold text-ink-900">{{ nextPriority.label }}</span>.
                            <Link :href="nextPriority.href" class="font-bold text-accent-600 hover:text-accent-700">Lengkapi</Link>
                        </p>
                    </div>
                </div>
            </section>
        </div>

        <div class="mt-4 grid gap-4 xl:grid-cols-12">
            <!-- Inbox -->
            <section class="admin-card flex flex-col overflow-hidden xl:col-span-7">
                <div class="flex items-center justify-between gap-3 border-b border-ink-100 px-5 py-4">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <i class="pi pi-inbox" />
                        </span>
                        <div>
                            <h3 class="font-display text-base font-bold text-ink-900">Pesan terbaru</h3>
                            <p class="text-xs text-ink-500">Interaksi dari formulir kontak website.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span v-if="counts.unread" class="rounded-full bg-accent-500/10 px-2 py-1 text-[10px] font-bold text-accent-600">
                            {{ counts.unread }} baru
                        </span>
                        <Link href="/admin/messages" class="btn-ghost btn-sm">Semua</Link>
                    </div>
                </div>

                <div v-if="recentMessages.length" class="divide-y divide-ink-100">
                    <Link
                        v-for="(message, index) in recentMessages"
                        :key="message.id"
                        href="/admin/messages"
                        class="group flex items-start gap-3 px-5 py-3.5 transition hover:bg-ink-50/60"
                    >
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-[11px] font-extrabold"
                            :class="avatarTones[index % avatarTones.length]"
                        >
                            {{ initials(message.name) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ message.name }}</p>
                                <span v-if="!message.is_read" class="shrink-0 rounded-full bg-accent-500/10 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider text-accent-600">Baru</span>
                                <span class="ml-auto shrink-0 text-[10px] text-ink-400">{{ formatDate(message.created_at) }}</span>
                            </div>
                            <p class="mt-0.5 truncate text-xs text-ink-500">{{ message.subject || message.message }}</p>
                            <p class="mt-0.5 truncate text-[10px] text-ink-400">{{ message.email }}</p>
                        </div>
                        <i class="pi pi-arrow-up-right mt-1 shrink-0 text-[10px] text-ink-300 transition group-hover:text-brand-600" />
                    </Link>
                </div>

                <div v-else class="flex flex-1 flex-col items-center justify-center px-5 py-10 text-center">
                    <span class="flex h-13 w-13 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                        <i class="pi pi-inbox text-2xl" />
                    </span>
                    <p class="mt-3 text-sm font-bold text-ink-900">Kotak masuk bersih</p>
                    <p class="mt-1 max-w-xs text-xs leading-relaxed text-ink-500">
                        Belum ada pesan baru. Pesan dari formulir kontak akan muncul di sini.
                    </p>
                    <Link href="/kontak" target="_blank" class="btn-outline btn-sm mt-4">
                        Lihat halaman kontak <i class="pi pi-arrow-up-right text-[10px]" />
                    </Link>
                </div>
            </section>

            <!-- Command shortcuts -->
            <section class="admin-card overflow-hidden xl:col-span-5">
                <div class="flex items-start gap-3 border-b border-ink-100 px-5 py-4">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-accent-500/10 text-accent-600">
                        <i class="pi pi-bolt" />
                    </span>
                    <div>
                        <h3 class="font-display text-base font-bold text-ink-900">Aksi cepat</h3>
                        <p class="text-xs text-ink-500">Langsung menuju pekerjaan yang paling sering dipakai.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-2 p-5 sm:grid-cols-2">
                    <Link
                        v-for="action in quickActions"
                        :key="action.href"
                        :href="action.href"
                        class="group flex items-start gap-3 rounded-xl border border-ink-100 p-3 transition hover:-translate-y-0.5 hover:border-brand-200 hover:bg-brand-50/30 hover:shadow-sm"
                    >
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg" :class="action.tone">
                            <i :class="action.icon" class="text-xs" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-xs font-bold text-ink-800">{{ action.label }}</span>
                            <span class="mt-0.5 block truncate text-[10px] text-ink-400">{{ action.description }}</span>
                        </span>
                        <i class="pi pi-arrow-up-right mt-0.5 text-[9px] text-ink-300 transition group-hover:text-brand-600" />
                    </Link>
                </div>

                <div class="mx-5 mb-5 rounded-xl bg-brand-950 p-4 text-white">
                    <p class="text-[9px] font-bold uppercase tracking-[0.18em] text-accent-400">Terhubung langsung</p>
                    <p class="mt-1 text-xs leading-relaxed text-slate-200">
                        Setiap perubahan dari panel ini langsung tampil di website publik Meltech.
                    </p>
                    <Link href="/" target="_blank" class="mt-3 inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-accent-400 transition hover:text-accent-300">
                        Buka website <i class="pi pi-arrow-up-right text-[9px]" />
                    </Link>
                </div>
            </section>
        </div>

        <!-- Recent projects -->
        <section class="admin-card mt-4 overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-ink-100 px-5 py-4">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <i class="pi pi-images" />
                    </span>
                    <div>
                        <h3 class="font-display text-base font-bold text-ink-900">Proyek terbaru</h3>
                        <p class="text-xs text-ink-500">Dokumentasi proyek yang tampil di website.</p>
                    </div>
                </div>
                <Link href="/admin/projects" class="btn-ghost btn-sm">Kelola</Link>
            </div>

            <div v-if="recentProjects.length" class="grid gap-3 p-5 sm:grid-cols-2 xl:grid-cols-4">
                <Link
                    v-for="project in recentProjects"
                    :key="project.id"
                    href="/admin/projects"
                    class="group relative block overflow-hidden rounded-2xl border border-ink-100 bg-ink-50"
                >
                    <div class="aspect-[16/10] overflow-hidden">
                        <img
                            v-if="project.image_url"
                            :src="project.image_url"
                            :alt="project.title"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                        />
                        <div v-else class="flex h-full w-full items-center justify-center">
                            <i class="pi pi-building text-2xl text-ink-300" />
                        </div>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-950/90 via-brand-950/10 to-transparent" />
                    <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2 py-1 text-[9px] font-bold uppercase tracking-wider text-brand-800 backdrop-blur">
                        {{ project.sector || 'Proyek' }}
                    </span>
                    <div class="absolute inset-x-3 bottom-3">
                        <p class="line-clamp-2 text-xs font-bold leading-snug text-white">{{ project.title }}</p>
                        <p class="mt-1 text-[10px] text-slate-300">{{ project.year || project.location || 'Proyek terpublikasi' }}</p>
                    </div>
                </Link>
            </div>

            <div v-else class="flex flex-col items-center justify-center px-5 py-10 text-center">
                <span class="flex h-13 w-13 items-center justify-center rounded-2xl bg-ink-100 text-ink-400">
                    <i class="pi pi-building text-2xl" />
                </span>
                <p class="mt-3 text-sm font-bold text-ink-900">Belum ada proyek terpublikasi</p>
                <p class="mt-1 max-w-xs text-xs text-ink-500">Tambahkan proyek agar dokumentasi pekerjaan tampil di website.</p>
                <Link href="/admin/projects" class="btn-primary btn-sm mt-4">Tambah proyek</Link>
            </div>
        </section>
    </AdminLayout>
</template>
