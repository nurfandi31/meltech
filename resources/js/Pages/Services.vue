<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import PageHero from '../Components/Public/PageHero.vue';

defineProps({
    services: { type: Array, default: () => [] },
});
</script>

<template>
    <PublicLayout>
        <PageHero
            eyebrow="Layanan"
            title="Layanan terintegrasi mekanikal elektrikal"
            description="CV. Meltech Solusindo memberikan layanan terintegrasi dalam hal desain, pelaksanaan, perawatan dan perbaikan mekanikal elektrikal."
            :breadcrumb="[{ label: 'Layanan' }]"
        />

        <section class="section bg-white">
            <div class="container-page">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div v-for="(service, index) in services.slice(0, 4)" :key="service.id" class="surface p-5">
                        <p class="font-display text-2xl font-extrabold text-brand-200">{{ String(index + 1).padStart(2, '0') }}</p>
                        <p class="mt-2 text-sm font-bold leading-snug text-ink-900">{{ service.title }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section bg-ink-50">
            <div class="container-page">
                <div class="space-y-6">
                    <article
                        v-for="(service, index) in services"
                        :key="service.id"
                        class="card overflow-hidden"
                    >
                        <div class="grid gap-0 lg:grid-cols-[0.9fr_1.1fr]">
                            <div class="flex flex-col justify-between bg-gradient-to-br from-brand-700 to-brand-950 p-7 text-white sm:p-9">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/10 text-xl ring-1 ring-white/15">
                                            <i :class="service.icon || 'pi pi-cog'" />
                                        </div>
                                        <span class="font-display text-4xl font-extrabold text-white/15">{{ String(index + 1).padStart(2, '0') }}</span>
                                    </div>
                                    <h2 class="mt-5 font-display text-xl font-extrabold leading-snug text-white sm:text-2xl">{{ service.title }}</h2>
                                    <p class="mt-3 text-sm leading-relaxed text-brand-100">{{ service.short_description }}</p>
                                    <p v-if="service.description" class="mt-3 text-sm leading-relaxed text-slate-300">{{ service.description }}</p>
                                </div>
                                <p class="mt-6 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-accent-400">
                                    <i class="pi pi-check-circle" /> {{ service.items.length ? service.items.length + ' lingkup pekerjaan' : 'Layanan profesional' }}
                                </p>
                            </div>

                            <div class="p-7 sm:p-9">
                                <p class="text-xs font-bold uppercase tracking-wider text-ink-400">Lingkup Pekerjaan</p>
                                <ul v-if="service.items.length" class="mt-4 grid gap-2.5 sm:grid-cols-2">
                                    <li v-for="item in service.items" :key="item.id" class="flex items-start gap-2.5 rounded-lg bg-ink-50 px-3 py-2.5 text-sm text-ink-600">
                                        <i class="pi pi-check mt-1 text-[10px] text-brand-600" />
                                        <span>{{ item.name }}</span>
                                    </li>
                                </ul>
                                <p v-else class="mt-4 text-sm text-ink-500">
                                    Layanan perancangan dan instalasi sistem tata udara yang disesuaikan dengan kebutuhan bangunan Anda.
                                </p>

                                <Link href="/kontak" class="btn-outline btn-sm mt-6">
                                    Konsultasikan <i class="pi pi-arrow-right text-[10px]" />
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section-tight bg-white">
            <div class="container-page">
                <div class="flex flex-col items-start justify-between gap-6 rounded-3xl border border-ink-200 bg-ink-50 p-8 sm:flex-row sm:items-center sm:p-10">
                    <div>
                        <h2 class="font-display text-2xl font-extrabold text-ink-900">Belum menemukan layanan yang Anda butuhkan?</h2>
                        <p class="mt-2 text-sm text-ink-500">Sampaikan kebutuhan Anda, tim kami akan membantu memberikan solusi terbaik.</p>
                    </div>
                    <Link href="/kontak" class="btn-primary shrink-0">
                        <i class="pi pi-send" /> Hubungi Kami
                    </Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
