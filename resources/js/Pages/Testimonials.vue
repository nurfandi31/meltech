<script setup>
import { Link } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import PageHero from '../Components/Public/PageHero.vue';
import EmptyState from '../Components/EmptyState.vue';

defineProps({
    testimonials: { type: Array, default: () => [] },
});
</script>

<template>
    <PublicLayout>
        <PageHero
            eyebrow="Testimoni"
            title="Kepercayaan klien adalah prioritas kami"
            description="Umpan balik dari klien menjadi motivasi kami untuk terus memberikan layanan terbaik."
            :breadcrumb="[{ label: 'Testimoni' }]"
        />

        <section class="section bg-white">
            <div class="container-page">
                <div v-if="testimonials.length" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <article v-for="item in testimonials" :key="item.id" class="card card-hover flex h-full flex-col p-6">
                        <div class="flex items-center justify-between">
                            <Rating :model-value="item.rating || 5" readonly :cancel="false" class="text-accent-500" />
                            <i class="pi pi-quote-right text-2xl text-brand-100" />
                        </div>
                        <p class="mt-4 flex-1 text-sm leading-relaxed text-ink-600">“{{ item.message }}”</p>
                        <div class="mt-6 flex items-center gap-3 border-t border-ink-100 pt-4">
                            <Avatar v-if="item.avatar_url" :image="item.avatar_url" shape="circle" size="large" />
                            <div v-else class="flex h-11 w-11 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">
                                {{ item.name?.charAt(0) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-ink-900">{{ item.name }}</p>
                                <p class="text-xs text-ink-400">{{ item.role }}{{ item.company ? ' · ' + item.company : '' }}</p>
                            </div>
                        </div>
                    </article>
                </div>

                <EmptyState v-else icon="pi pi-comment" title="Belum ada testimoni" description="Testimoni klien akan tampil di sini." />

                <div class="mt-12 flex flex-col items-start justify-between gap-5 rounded-2xl bg-ink-50 p-7 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="font-display text-xl font-extrabold text-ink-900">Ingin bekerja sama dengan kami?</h2>
                        <p class="mt-1 text-sm text-ink-500">Mari diskusikan kebutuhan proyek Anda bersama tim kami.</p>
                    </div>
                    <Link href="/kontak" class="btn-primary shrink-0"><i class="pi pi-send" /> Hubungi Kami</Link>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
