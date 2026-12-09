<script setup>
import { computed, ref, watch } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import SidebarNav from './SidebarNav.vue';
import FlashToasts from '../FlashToasts.vue';
import CreatorCredit from '../CreatorCredit.vue';

const props = defineProps({
    title: { type: String, default: 'Dashboard' },
    subtitle: { type: String, default: '' },
});

const page = usePage();
const mobileOpen = ref(false);
const collapsed = ref(false);
const userMenu = ref();

if (typeof window !== 'undefined') {
    collapsed.value = window.localStorage.getItem('meltech-admin-sidebar') === 'collapsed';
}

watch(collapsed, (value) => {
    window.localStorage.setItem('meltech-admin-sidebar', value ? 'collapsed' : 'expanded');
});

const user = computed(() => page.props.auth?.user || {});
const initials = computed(() => (user.value.name || 'A')
    .split(' ')
    .map((part) => part.charAt(0))
    .slice(0, 2)
    .join('')
    .toUpperCase());

const unread = computed(() => page.props.unreadMessages || 0);

const menuItems = [
    { label: 'Lihat Website', icon: 'pi pi-external-link', command: () => window.open('/', '_blank') },
    { label: 'Profil Perusahaan', icon: 'pi pi-building', command: () => router.visit('/admin/profil') },
    { separator: true },
    { label: 'Keluar', icon: 'pi pi-sign-out', command: () => router.post('/logout') },
];

function toggleMenu(event) {
    userMenu.value.toggle(event);
}

watch(() => page.url, () => {
    mobileOpen.value = false;
});
</script>

<template>
    <div class="admin-shell">
        <FlashToasts />
        <ConfirmDialog />

        <!-- Desktop sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-30 hidden transition-[width] duration-300 lg:block"
            :class="collapsed ? 'lg:w-20' : 'lg:w-72'"
        >
            <SidebarNav :collapsed="collapsed" />
        </aside>

        <!-- Mobile drawer -->
        <Drawer v-model:visible="mobileOpen" position="left" :show-close-icon="false" class="!w-72 !bg-brand-950 !p-0">
            <div class="relative h-full">
                <button
                    type="button"
                    class="absolute right-3 top-4 z-10 inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-white/10 hover:text-white"
                    aria-label="Tutup menu"
                    @click="mobileOpen = false"
                >
                    <i class="pi pi-times" />
                </button>
                <SidebarNav />
            </div>
        </Drawer>

        <div class="transition-[padding] duration-300" :class="collapsed ? 'lg:pl-20' : 'lg:pl-72'">
            <!-- Topbar -->
            <header class="sticky top-0 z-20 border-b border-ink-200 bg-white/90 backdrop-blur">
                <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
                    <button
                        type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-ink-200 text-ink-700 transition hover:bg-ink-50 lg:hidden"
                        aria-label="Buka menu"
                        @click="mobileOpen = true"
                    >
                        <i class="pi pi-bars" />
                    </button>

                    <button
                        type="button"
                        class="hidden h-10 w-10 items-center justify-center rounded-xl border border-ink-200 text-ink-700 transition hover:bg-ink-50 lg:inline-flex"
                        :aria-label="collapsed ? 'Buka sidebar' : 'Tutup sidebar'"
                        :title="collapsed ? 'Buka sidebar' : 'Tutup sidebar'"
                        @click="collapsed = !collapsed"
                    >
                        <i :class="collapsed ? 'pi pi-angle-double-right' : 'pi pi-angle-double-left'" />
                    </button>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[11px] font-bold uppercase tracking-[0.16em] text-brand-600">
                            <span class="sm:hidden">Admin Panel</span>
                            <span class="hidden sm:inline">Admin · Meltech Solusindo</span>
                        </p>
                        <h1 class="truncate font-display text-lg font-bold leading-tight text-ink-900">{{ title }}</h1>
                    </div>

                    <Link
                        href="/admin/messages"
                        class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-ink-200 text-ink-600 transition hover:bg-ink-50"
                        aria-label="Pesan masuk"
                    >
                        <i class="pi pi-envelope" />
                        <span
                            v-if="unread"
                            class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-accent-500 px-1 text-[10px] font-bold text-ink-950"
                        >
                            {{ unread > 9 ? '9+' : unread }}
                        </span>
                    </Link>

                    <button
                        type="button"
                        class="flex items-center gap-2 rounded-xl border border-ink-200 py-1.5 pl-1.5 pr-3 transition hover:bg-ink-50"
                        @click="toggleMenu"
                    >
                        <Avatar :label="initials" shape="circle" class="!h-8 !w-8 !bg-brand-600 !text-xs !font-bold !text-white" />
                        <span class="hidden text-left sm:block">
                            <span class="block text-xs font-bold leading-tight text-ink-900">{{ user.name }}</span>
                            <span class="block text-[10px] uppercase tracking-wider text-ink-400">{{ user.role }}</span>
                        </span>
                        <i class="pi pi-angle-down text-[10px] text-ink-400" />
                    </button>
                    <Menu ref="userMenu" :model="menuItems" popup />
                </div>
            </header>

            <main class="min-h-[calc(100vh-4rem)] px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="font-display text-2xl font-extrabold tracking-tight text-ink-900">{{ title }}</h2>
                            <p v-if="subtitle" class="mt-1 text-sm text-ink-500">{{ subtitle }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <slot name="actions" />
                        </div>
                    </div>

                    <slot />
                </div>
            </main>

            <footer class="border-t border-ink-200/70 px-4 py-4 text-xs text-ink-400 sm:px-6 lg:px-8">
                <div class="flex flex-col items-center justify-between gap-2 sm:flex-row">
                    <p>© {{ page.props.app?.year }} Meltech Solusindo · Panel Administrasi</p>
                    <CreatorCredit tone="light" />
                </div>
            </footer>
        </div>
    </div>
</template>
