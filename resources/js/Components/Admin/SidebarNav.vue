<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

defineProps({
    collapsed: { type: Boolean, default: false },
});

const page = usePage();
const current = computed(() => page.url.split('?')[0]);
const unread = computed(() => page.props.unreadMessages || 0);

const sections = [
    {
        title: 'Utama',
        links: [
            { label: 'Dashboard', href: '/admin', icon: 'pi pi-th-large', exact: true },
        ],
    },
    {
        title: 'Konten Website',
        links: [
            { label: 'Produk', href: '/admin/products', icon: 'pi pi-box' },
            { label: 'Kategori', href: '/admin/categories', icon: 'pi pi-tags' },
            { label: 'Portofolio', href: '/admin/portfolios', icon: 'pi pi-briefcase' },
            { label: 'Proyek', href: '/admin/projects', icon: 'pi pi-building' },
            { label: 'Layanan', href: '/admin/services', icon: 'pi pi-cog' },
            { label: 'Testimoni', href: '/admin/testimonials', icon: 'pi pi-comment' },
            { label: 'Legalitas', href: '/admin/documents', icon: 'pi pi-verified' },
            { label: 'Video', href: '/admin/videos', icon: 'pi pi-video' },
        ],
    },
    {
        title: 'Interaksi',
        links: [
            { label: 'Pesan Masuk', href: '/admin/messages', icon: 'pi pi-inbox', badge: unread },
        ],
    },
    {
        title: 'Pengaturan',
        links: [
            { label: 'Profil Perusahaan', href: '/admin/profil', icon: 'pi pi-building' },
            { label: 'Struktur Organisasi', href: '/admin/organization', icon: 'pi pi-sitemap' },
            { label: 'Pengguna', href: '/admin/users', icon: 'pi pi-users' },
        ],
    },
];

function isActive(link) {
    return link.exact ? current.value === link.href : current.value.startsWith(link.href);
}

function badgeCount(link) {
    const value = link.badge?.value ?? link.badge ?? 0;

    return Number(value) || 0;
}
</script>

<template>
    <div class="flex h-full flex-col bg-brand-950 text-slate-300">
        <Link href="/admin" class="flex items-center gap-3 px-5 py-5" :class="collapsed ? 'lg:justify-center lg:px-0' : ''">
            <img
                :src="page.props.profile?.logo_url || '/images/logo.png'"
                alt="Meltech"
                class="h-10 w-10 rounded-xl bg-white object-contain p-1"
                :style="{ objectFit: page.props.profile?.logo_fit || 'contain', objectPosition: page.props.profile?.logo_position_css || 'center center' }"
            />
            <div v-if="!collapsed" class="leading-tight">
                <p class="font-display text-sm font-extrabold tracking-tight text-white">MELTECH</p>
                <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-accent-400">Admin Panel</p>
            </div>
        </Link>

        <div class="mx-4 mb-2 h-px bg-white/10" />

        <nav class="scrollbar-thin flex-1 overflow-y-auto pb-6" :class="collapsed ? 'px-2' : 'px-3'">
            <div v-for="section in sections" :key="section.title" :class="collapsed ? 'mt-2' : 'mt-4'">
                <p v-if="!collapsed" class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">{{ section.title }}</p>
                <div class="space-y-1">
                    <Link
                        v-for="link in section.links"
                        :key="link.href"
                        :href="link.href"
                        class="admin-nav-link relative"
                        :class="[{ 'admin-nav-link-active': isActive(link) }, collapsed ? 'justify-center px-0' : '']"
                        v-tooltip.right="collapsed ? link.label : null"
                    >
                        <span
                            v-if="isActive(link)"
                            class="absolute left-0 top-1/2 h-5 w-1 -translate-y-1/2 rounded-r-full bg-accent-500"
                        />
                        <i :class="link.icon" class="text-sm" />
                        <span v-if="!collapsed" class="flex-1">{{ link.label }}</span>
                        <span
                            v-if="badgeCount(link) > 0 && !collapsed"
                            class="inline-flex min-w-5 items-center justify-center rounded-full bg-accent-500 px-1.5 py-0.5 text-[10px] font-bold text-ink-950"
                        >
                            {{ badgeCount(link) > 99 ? '99+' : badgeCount(link) }}
                        </span>
                        <span
                            v-if="badgeCount(link) > 0 && collapsed"
                            class="absolute right-1.5 top-1.5 h-1.5 w-1.5 rounded-full bg-accent-500"
                        />
                    </Link>
                </div>
            </div>
        </nav>

        <div class="mx-4 h-px bg-white/10" />
        <Link
            href="/"
            target="_blank"
            class="m-3 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-300 transition hover:bg-white/10 hover:text-white"
            :class="collapsed ? 'justify-center px-0' : ''"
            v-tooltip.right="collapsed ? 'Lihat Website' : null"
        >
            <i class="pi pi-external-link text-sm" />
            <span v-if="!collapsed">Lihat Website</span>
        </Link>
    </div>
</template>
