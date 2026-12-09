<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import PageHero from '../Components/Public/PageHero.vue';

defineProps({
    documents: { type: Array, default: () => [] },
});

const page = usePage();
const profile = computed(() => page.props.profile || {});
</script>

<template>
    <PublicLayout>
        <PageHero
            eyebrow="Legalitas"
            title="Legalitas & dokumen perusahaan"
            description="Kami menjalankan usaha secara profesional dengan kelengkapan legalitas yang dapat dipertanggungjawabkan."
            :breadcrumb="[{ label: 'Legalitas' }]"
        />

        <section class="section bg-white">
            <div class="container-page">
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <article v-for="document in documents" :key="document.id" class="card card-hover flex h-full flex-col p-6">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <i :class="document.icon || 'pi pi-file'" class="text-xl" />
                        </div>
                        <h2 class="mt-4 text-base font-bold leading-snug text-ink-900">{{ document.title }}</h2>
                        <p v-if="document.number" class="mt-2 break-words text-sm font-medium text-brand-700">{{ document.number }}</p>
                        <p v-if="document.description" class="mt-1 text-xs leading-relaxed text-ink-500">{{ document.description }}</p>
                        <a
                            v-if="document.file_url"
                            :href="document.file_url"
                            target="_blank"
                            rel="noopener"
                            class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:text-brand-800"
                        >
                            <i class="pi pi-download" /> Lihat dokumen
                        </a>
                    </article>
                </div>

                <div class="mt-12 grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                    <div class="card p-7">
                        <h2 class="heading-3">Informasi Perusahaan</h2>
                        <dl class="mt-5 divide-y divide-ink-100">
                            <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between">
                                <dt class="text-xs font-bold uppercase tracking-wide text-ink-400">Nama</dt>
                                <dd class="text-sm font-medium text-ink-700">{{ profile.name }}</dd>
                            </div>
                            <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between">
                                <dt class="text-xs font-bold uppercase tracking-wide text-ink-400">Alamat</dt>
                                <dd class="max-w-md text-sm font-medium text-ink-700 sm:text-right">{{ profile.address }}</dd>
                            </div>
                            <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between">
                                <dt class="text-xs font-bold uppercase tracking-wide text-ink-400">Telepon</dt>
                                <dd class="text-sm font-medium text-ink-700">{{ profile.phone }}</dd>
                            </div>
                            <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between">
                                <dt class="text-xs font-bold uppercase tracking-wide text-ink-400">Email</dt>
                                <dd class="text-sm font-medium text-ink-700">{{ profile.email }}</dd>
                            </div>
                            <div class="flex flex-col gap-1 py-3 sm:flex-row sm:justify-between">
                                <dt class="text-xs font-bold uppercase tracking-wide text-ink-400">Bank</dt>
                                <dd class="max-w-md text-sm font-medium text-ink-700 sm:text-right">{{ profile.bank }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="flex flex-col justify-between rounded-2xl bg-gradient-to-br from-brand-700 to-brand-950 p-7 text-white">
                        <div>
                            <i class="pi pi-verified text-3xl text-accent-400" />
                            <h2 class="mt-4 font-display text-2xl font-extrabold text-white">Butuh dokumen pendukung?</h2>
                            <p class="mt-2 text-sm text-brand-100">
                                Hubungi kami untuk memperoleh informasi dokumen perusahaan yang diperlukan.
                            </p>
                        </div>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <Link href="/kontak" class="btn-accent"><i class="pi pi-send" /> Hubungi Kami</Link>
                            <Link href="/tentang" class="btn-light">Tentang Kami</Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
