<script setup>
defineProps({
    service: { type: Object, required: true },
    index: { type: Number, default: 0 },
});
</script>

<template>
    <article class="group card card-hover flex h-full flex-col p-6">
        <div class="mb-4 flex items-center justify-between">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-xl text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
                <i :class="service.icon || 'pi pi-cog'" />
            </div>
            <span class="font-display text-3xl font-extrabold text-ink-100 transition group-hover:text-brand-100">
                {{ String(index + 1).padStart(2, '0') }}
            </span>
        </div>
        <h3 class="text-lg font-bold leading-snug text-ink-900">{{ service.title }}</h3>
        <p class="mt-2 text-sm leading-relaxed text-ink-500">{{ service.short_description }}</p>
        <ul v-if="service.items?.length" class="mt-4 space-y-1.5 border-t border-ink-100 pt-4">
            <li v-for="item in service.items.slice(0, 3)" :key="item.id" class="flex items-start gap-2 text-xs text-ink-500">
                <i class="pi pi-check-circle mt-0.5 text-[11px] text-brand-500" />
                <span>{{ item.name }}</span>
            </li>
            <li v-if="service.items.length > 3" class="pl-5 text-xs font-semibold text-brand-600">
                +{{ service.items.length - 3 }} item lainnya
            </li>
        </ul>
    </article>
</template>
