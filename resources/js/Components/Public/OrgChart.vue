<script setup>
import { computed } from 'vue';
import OrgCard from './OrgCard.vue';

const props = defineProps({
    members: { type: Array, default: () => [] },
});

const tiers = computed(() => {
    const groups = { 1: [], 2: [], 3: [] };

    props.members.forEach((member) => {
        const tier = Number(member.tier) || 2;
        (groups[tier] ||= []).push(member);
    });

    return [groups[1], groups[2], groups[3]];
});

function centers(count) {
    if (count <= 0) {
        return [];
    }

    return Array.from({ length: count }, (_, index) => `${((index + 0.5) / count) * 100}%`);
}

const tierTwoCenters = computed(() => centers(tiers.value[1].length));
const tierThreeCenters = computed(() => centers(tiers.value[2].length));

function busStyle(centersList) {
    if (!centersList.length) {
        return {};
    }

    if (centersList.length === 1) {
        return { left: '50%', right: '50%' };
    }

    return {
        left: centersList[0],
        right: `calc(100% - ${centersList[centersList.length - 1]})`,
    };
}
</script>

<template>
    <div>
        <div v-if="tiers[0].length" class="flex flex-wrap justify-center gap-4">
            <OrgCard
                v-for="member in tiers[0]"
                :key="member.id"
                :member="member"
                variant="director"
                class="w-full max-w-md"
            />
        </div>

        <template v-if="tiers[1].length">
            <div class="relative mx-auto hidden h-10 w-full max-w-3xl sm:block">
                <span class="absolute left-1/2 top-0 h-5 w-px bg-brand-200" />
                <span
                    v-if="tiers[1].length > 1"
                    class="absolute top-5 h-px bg-brand-200"
                    :style="busStyle(tierTwoCenters)"
                />
                <span
                    v-for="(center, index) in tierTwoCenters"
                    :key="`two-${index}`"
                    class="absolute top-5 h-5 w-px bg-brand-200"
                    :style="{ left: center }"
                />
                <span v-if="tiers[1].length === 1" class="absolute left-1/2 top-0 h-10 w-px bg-brand-200" />
            </div>

            <div
                class="mt-8 grid gap-5 sm:mt-0 sm:grid-cols-2 sm:gap-6"
                :class="tiers[1].length === 1 ? 'mx-auto max-w-md' : 'mx-auto max-w-3xl'"
            >
                <OrgCard v-for="member in tiers[1]" :key="member.id" :member="member" />
            </div>
        </template>

        <template v-if="tiers[2].length">
            <div class="relative mx-auto hidden h-10 w-full max-w-5xl sm:block">
                <span class="absolute left-1/2 top-0 h-5 w-px bg-brand-200" />
                <span
                    v-if="tiers[2].length > 1"
                    class="absolute top-5 h-px bg-brand-200"
                    :style="busStyle(tierThreeCenters)"
                />
                <span
                    v-for="(center, index) in tierThreeCenters"
                    :key="`three-${index}`"
                    class="absolute top-5 h-5 w-px bg-brand-200"
                    :style="{ left: center }"
                />
                <span v-if="tiers[2].length === 1" class="absolute left-1/2 top-0 h-10 w-px bg-brand-200" />
            </div>

            <div class="mx-auto mt-8 grid max-w-5xl gap-5 sm:mt-0 sm:grid-cols-2 lg:grid-cols-3">
                <OrgCard v-for="member in tiers[2]" :key="member.id" :member="member" />
            </div>
        </template>

        <div v-if="!members.length" class="rounded-2xl border border-dashed border-ink-200 bg-white px-6 py-12 text-center text-sm text-ink-500">
            Struktur organisasi belum tersedia.
        </div>
    </div>
</template>
