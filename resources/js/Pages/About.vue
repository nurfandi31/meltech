<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import PageHero from '../Components/Public/PageHero.vue';
import SectionHeading from '../Components/Public/SectionHeading.vue';
import OrgChart from '../Components/Public/OrgChart.vue';

defineProps({
    services: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
    documents: { type: Array, default: () => [] },
    organization: { type: Array, default: () => [] },
});

const page = usePage();
const profile = computed(() => page.props.profile || {});

const companyRows = computed(() => [
    { label: 'Nama Perusahaan', value: profile.value.name },
    { label: 'Alamat', value: profile.value.address },
    { label: 'Telepon', value: profile.value.phone },
    { label: 'Email', value: profile.value.email },
    { label: 'Website', value: profile.value.website },
    { label: 'Bank', value: profile.value.bank },
].filter((row) => row.value));
</script>

<template>
    <PublicLayout>
        <PageHero
            eyebrow="Tentang Kami"
            title="Perusahaan jasa terintegrasi bidang mekanikal elektrikal"
            description="Meltech Solusindo mulai dirintis pada tahun 2002 dan terus berkembang menjadi mitra terpercaya bagi berbagai institusi."
            :breadcrumb="[{ label: 'Tentang' }]"
        />

        <!-- Intro -->
        <section class="section bg-white">
            <div class="container-page grid items-start gap-12 lg:grid-cols-2">
                <div class="relative">
                    <div class="overflow-hidden rounded-2xl border border-ink-200 shadow-xl shadow-ink-900/5">
                        <img
                            :src="profile.about_image_url || '/images/about-img.jpg'"
                            alt="Meltech Solusindo"
                            class="h-80 w-full object-cover sm:h-[30rem]"
                            :style="{ objectFit: profile.about_fit || 'cover', objectPosition: profile.about_position_css || 'center center' }"
                        />
                    </div>
                    <div class="absolute -bottom-5 right-4 rounded-2xl bg-brand-600 px-6 py-5 text-white shadow-xl shadow-brand-600/30">
                        <p class="font-display text-3xl font-extrabold leading-none">{{ profile.founded_year || 2002 }}</p>
                        <p class="mt-1 text-[11px] font-semibold uppercase tracking-wide text-brand-100">Tahun Dirintis</p>
                    </div>
                </div>

                <div>
                    <p class="eyebrow"><span class="h-px w-6 bg-brand-500" /> Profil Singkat</p>
                    <h2 class="mt-3 heading-2">Pengalaman panjang di bidang mekanikal elektrikal</h2>
                    <p class="mt-5 prose-meltech">{{ profile.about }}</p>

                    <div class="mt-6 grid grid-cols-2 gap-3">
                        <div v-for="category in categories" :key="category.id" class="rounded-xl border border-ink-200 bg-ink-50 p-4">
                            <p class="font-display text-2xl font-extrabold text-brand-700">{{ category.portfolios_count }}</p>
                            <p class="text-xs font-semibold text-ink-500">Portofolio {{ category.name }}</p>
                        </div>
                    </div>

                    <Link href="/kontak" class="btn-primary mt-6">
                        <i class="pi pi-comments" /> Diskusikan Kebutuhan Anda
                    </Link>
                </div>
            </div>
        </section>

        <!-- Vision & Mission -->
        <section class="section bg-ink-50">
            <div class="container-page grid gap-6 lg:grid-cols-2">
                <div class="card p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <i class="pi pi-eye text-xl" />
                    </div>
                    <h2 class="mt-5 heading-3">Visi</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-500">{{ profile.vision }}</p>
                </div>
                <div class="card p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-accent-500/10 text-accent-600">
                        <i class="pi pi-flag text-xl" />
                    </div>
                    <h2 class="mt-5 heading-3">Misi</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-500">{{ profile.mission }}</p>
                </div>
            </div>
        </section>

        <!-- Organization structure -->
        <section class="section bg-white">
            <div class="container-page">
                <SectionHeading
                    align="center"
                    eyebrow="Struktur Organisasi"
                    title="Tim profesional di balik setiap proyek"
                    description="Susunan organisasi CV. Meltech Solusindo yang mendukung layanan mekanikal elektrikal secara terintegrasi."
                />

                <div class="mt-12">
                    <OrgChart v-if="organization.length" :members="organization" />
                    <div v-else-if="profile.org_image_url" class="mx-auto max-w-3xl overflow-hidden rounded-2xl border border-ink-200 bg-white">
                        <img
                            :src="profile.org_image_url"
                            alt="Struktur Organisasi"
                            class="aspect-[16/10] h-auto w-full"
                            :style="{ objectFit: profile.org_fit || 'contain', objectPosition: profile.org_position_css || 'center center' }"
                        />
                    </div>
                </div>
            </div>
        </section>

        <!-- Company data -->
        <section class="section bg-ink-50">
            <div class="container-page grid items-start gap-12 lg:grid-cols-[1fr_1.1fr]">
                <div>
                    <p class="eyebrow"><span class="h-px w-6 bg-brand-500" /> Data Perusahaan</p>
                    <h2 class="mt-3 heading-2">Informasi legal dan administratif</h2>
                    <p class="mt-4 text-sm leading-relaxed text-ink-500">
                        Kami berkomitmen menjalankan usaha secara profesional dan transparan. Berikut data perusahaan dan dokumen legalitas yang kami miliki.
                    </p>
                    <Link href="/legalitas" class="btn-outline mt-6">
                        <i class="pi pi-verified" /> Lihat Legalitas
                    </Link>

                    <div class="mt-8 overflow-hidden rounded-2xl border border-ink-200 bg-white">
                        <dl class="divide-y divide-ink-100">
                            <div v-for="row in companyRows" :key="row.label" class="grid gap-1 px-5 py-3.5 sm:grid-cols-[9rem_1fr] sm:gap-4">
                                <dt class="text-xs font-bold uppercase tracking-wide text-ink-400">{{ row.label }}</dt>
                                <dd class="text-sm text-ink-700">{{ row.value }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="card p-6 sm:p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <i class="pi pi-shield text-xl" />
                    </div>
                    <h3 class="mt-5 font-display text-lg font-bold text-ink-900">Legalitas & Kredibilitas</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-500">
                        Perusahaan kami memiliki dokumen legal dan perizinan usaha yang lengkap untuk mendukung setiap pekerjaan.
                    </p>

                    <div class="mt-5 space-y-2">
                        <div v-for="doc in documents.slice(0, 4)" :key="doc.id" class="flex items-center gap-3 rounded-xl border border-ink-100 bg-ink-50 px-4 py-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                                <i :class="doc.icon || 'pi pi-file'" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-800">{{ doc.title }}</p>
                                <p class="truncate text-xs text-ink-400">{{ doc.number }}</p>
                            </div>
                        </div>
                    </div>

                    <Link href="/legalitas" class="btn-outline mt-5">Lihat Semua Legalitas <i class="pi pi-arrow-right text-xs" /></Link>
                </div>
            </div>
        </section>

        <!-- Legal summary -->
        <section class="section bg-white">
            <div class="container-page">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="eyebrow"><span class="h-px w-6 bg-brand-500" /> Legalitas</p>
                        <h2 class="mt-3 heading-2">Dokumen pendukung perusahaan</h2>
                    </div>
                    <Link href="/legalitas" class="btn-outline">Detail Legalitas <i class="pi pi-arrow-right text-xs" /></Link>
                </div>
                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div v-for="doc in documents" :key="doc.id" class="surface flex items-start gap-4 p-5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <i :class="doc.icon || 'pi pi-file'" />
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-ink-900">{{ doc.title }}</p>
                            <p class="mt-1 break-words text-xs text-ink-500">{{ doc.number }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services strip -->
        <section class="section bg-ink-50">
            <div class="container-page">
                <div class="rounded-3xl bg-gradient-to-br from-brand-700 to-brand-950 p-8 text-white sm:p-12">
                    <div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                        <div class="max-w-2xl">
                            <h2 class="font-display text-2xl font-extrabold text-white sm:text-3xl">Butuh solusi mekanikal elektrikal?</h2>
                            <p class="mt-2 text-sm text-brand-100">Kami siap membantu dari perencanaan hingga pemeliharaan.</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <Link href="/layanan" class="btn-light">Layanan Kami</Link>
                            <Link href="/kontak" class="btn-accent">Hubungi Kami</Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
