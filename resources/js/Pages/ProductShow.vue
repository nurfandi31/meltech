<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import ProductCard from '../Components/Public/ProductCard.vue';

const props = defineProps({
    product: { type: Object, required: true },
    related: { type: Array, default: () => [] },
});

const page = usePage();
const profile = computed(() => page.props.profile || {});
const waLink = computed(() => {
    const digits = (profile.value.whatsapp || profile.value.phone || '').replace(/\D/g, '');
    if (!digits) return '/kontak';
    const text = encodeURIComponent(`Halo, saya ingin bertanya tentang produk ${props.product.name}.`);
    return `https://wa.me/${digits.startsWith('0') ? '62' + digits.slice(1) : digits}?text=${text}`;
});
</script>

<template>
    <PublicLayout>
        <section class="border-b border-ink-200 bg-white">
            <div class="container-page py-5">
                <nav class="flex flex-wrap items-center gap-2 text-xs font-medium text-ink-400">
                    <Link href="/" class="hover:text-brand-600">Home</Link>
                    <i class="pi pi-angle-right text-[9px]" />
                    <Link href="/produk" class="hover:text-brand-600">Produk</Link>
                    <i class="pi pi-angle-right text-[9px]" />
                    <span class="text-ink-700">{{ product.name }}</span>
                </nav>
            </div>
        </section>

        <section class="section bg-ink-50">
            <div class="container-page">
                <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
                    <div class="card flex items-center justify-center overflow-hidden bg-gradient-to-br from-white to-brand-50/50 p-8">
                        <img
                            v-if="product.image_url"
                            :src="product.image_url"
                            :alt="product.name"
                            class="max-h-80 w-auto max-w-full object-contain"
                        />
                        <div v-else class="flex h-48 w-48 items-center justify-center rounded-3xl bg-white text-6xl text-brand-400 shadow-sm">
                            <i class="pi pi-box" />
                        </div>
                    </div>

                    <div class="card p-7 sm:p-9">
                        <span class="badge-soft">{{ product.brand || 'Authorized Dealer' }}</span>
                        <h1 class="mt-4 font-display text-3xl font-extrabold tracking-tight text-ink-900 sm:text-4xl">{{ product.name }}</h1>
                        <p class="mt-4 text-sm leading-relaxed text-ink-500">{{ product.description }}</p>

                        <div class="mt-5 flex items-center gap-3">
                            <span class="font-display text-2xl font-extrabold text-brand-700">{{ product.price_formatted || 'Harga sesuai kebutuhan' }}</span>
                            <span v-if="product.price_formatted && product.unit" class="text-xs text-ink-400">/ {{ product.unit }}</span>
                        </div>

                        <div v-if="product.specifications" class="mt-6 rounded-xl border border-ink-200 bg-ink-50 p-4">
                            <p class="text-xs font-bold uppercase tracking-wide text-ink-400">Spesifikasi / Cakupan</p>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-ink-600">{{ product.specifications }}</p>
                        </div>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a :href="waLink" target="_blank" rel="noopener" class="btn-primary">
                                <i class="pi pi-whatsapp" /> Tanya Produk
                            </a>
                            <Link href="/kontak" class="btn-outline"><i class="pi pi-envelope" /> Kirim Pesan</Link>
                            <a v-if="product.brochure_url" :href="product.brochure_url" target="_blank" rel="noopener" class="btn-ghost">
                                <i class="pi pi-download" /> Brosur
                            </a>
                        </div>
                    </div>
                </div>

                <div v-if="related.length" class="mt-14">
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="heading-3">Produk lainnya</h2>
                        <Link href="/produk" class="text-sm font-semibold text-brand-700 hover:text-brand-800">Lihat semua</Link>
                    </div>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <ProductCard v-for="item in related" :key="item.id" :product="item" />
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
