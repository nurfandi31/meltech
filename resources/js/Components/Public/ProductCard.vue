<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    product: { type: Object, required: true },
});
</script>

<template>
    <Link
        :href="`/produk/${product.slug}`"
        class="group card card-hover flex h-full flex-col overflow-hidden"
    >
        <div class="relative flex h-48 items-center justify-center overflow-hidden bg-gradient-to-br from-ink-50 to-brand-50/60 p-6">
            <img
                v-if="product.image_url"
                :src="product.image_url"
                :alt="product.name"
                class="max-h-36 w-auto max-w-full object-contain transition duration-300 group-hover:scale-105"
                loading="lazy"
            />
            <div v-else class="flex h-20 w-20 items-center justify-center rounded-2xl bg-white text-3xl text-brand-500 shadow-sm">
                <i class="pi pi-box" />
            </div>
            <span class="absolute left-4 top-4 badge-soft bg-white/90 shadow-sm">{{ product.brand || 'Produk' }}</span>
        </div>
        <div class="flex flex-1 flex-col p-5">
            <h3 class="text-lg font-bold text-ink-900 transition group-hover:text-brand-700">{{ product.name }}</h3>
            <p class="mt-2 line-clamp-2 text-sm text-ink-500">{{ product.description }}</p>
            <div class="mt-auto flex items-center justify-between pt-4">
                <span class="text-sm font-bold text-brand-700">{{ product.price_formatted || 'Hubungi kami' }}</span>
                <span class="inline-flex items-center gap-1 text-xs font-semibold text-ink-400 transition group-hover:text-brand-600">
                    Detail <i class="pi pi-arrow-right text-[10px]" />
                </span>
            </div>
        </div>
    </Link>
</template>
