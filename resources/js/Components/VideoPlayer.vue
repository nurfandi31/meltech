<script setup>
import { computed } from 'vue';

const props = defineProps({
    video: { type: Object, required: true },
    autoplay: { type: Boolean, default: true },
});

const iframeSrc = computed(() => {
    const url = props.video.embed_url;

    if (!url) {
        return null;
    }

    if (props.autoplay) {
        return url;
    }

    try {
        const parsed = new URL(url);
        parsed.searchParams.delete('autoplay');

        return parsed.toString();
    } catch {
        return url;
    }
});
</script>

<template>
    <div class="relative flex h-full w-full items-center justify-center bg-black">
        <iframe
            v-if="iframeSrc"
            :src="iframeSrc"
            :title="video.title"
            class="h-full w-full"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share; fullscreen"
            allowfullscreen
        />
        <video
            v-else-if="video.playback_url"
            :src="video.playback_url"
            :poster="video.thumbnail_url || undefined"
            :autoplay="autoplay"
            controls
            playsinline
            class="h-full w-full object-contain"
        />
        <div v-else class="flex h-full flex-col items-center justify-center gap-3 px-6 text-center text-sm text-white/70">
            <i class="pi pi-video text-3xl text-white/50" />
            <p>Video belum bisa diputar langsung di sini.</p>
            <a
                v-if="video.watch_url"
                :href="video.watch_url"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 rounded-lg bg-white/10 px-4 py-2 font-semibold text-white transition hover:bg-white/20"
            >
                <i class="pi pi-external-link text-xs" /> Buka di sumber asli
            </a>
        </div>
    </div>
</template>
