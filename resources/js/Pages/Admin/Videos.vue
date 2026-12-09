<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';
import FileField from '../../Components/Admin/FileField.vue';
import VideoPlayer from '../../Components/VideoPlayer.vue';
import { resolveVideoSource } from '../../Support/videoSource';

const props = defineProps({
    videos: { type: Array, default: () => [] },
});

const confirm = useConfirm();
const search = ref('');
const perPage = ref(8);
const dialog = ref(false);
const editing = ref(null);
const videoFileKey = ref(0);
const thumbFileKey = ref(0);

const previewDialog = ref(false);
const previewVideo = ref(null);

const form = useForm({
    title: '',
    description: '',
    video_url: '',
    is_published: true,
    sort: 0,
    video_file: null,
    thumbnail: null,
});

const localVideoUrl = ref(null);

const urlPreview = computed(() => resolveVideoSource(form.video_url));

const urlUnsupported = computed(() => {
    const source = urlPreview.value;

    return Boolean(source.provider) && !source.embed_url && !source.playback_url;
});

const formPreview = computed(() => {
    if (urlPreview.value.embed_url || urlPreview.value.playback_url) {
        return {
            title: form.title || 'Pratinjau video',
            provider_label: urlPreview.value.provider_label,
            playback_url: urlPreview.value.playback_url,
            embed_url: urlPreview.value.embed_url,
            watch_url: urlPreview.value.watch_url,
            thumbnail_url: null,
        };
    }

    if (localVideoUrl.value) {
        return {
            title: form.title || 'Pratinjau video',
            provider_label: 'File video',
            playback_url: localVideoUrl.value,
            embed_url: null,
            watch_url: null,
            thumbnail_url: null,
        };
    }

    if (editing.value?.playback_url) {
        return {
            title: form.title || 'Pratinjau video',
            provider_label: editing.value.provider_label,
            playback_url: editing.value.playback_url,
            embed_url: null,
            watch_url: null,
            thumbnail_url: editing.value.thumbnail_url,
        };
    }

    return null;
});

function clearLocalPreview() {
    if (localVideoUrl.value) {
        URL.revokeObjectURL(localVideoUrl.value);
        localVideoUrl.value = null;
    }
}

function onVideoFile(file) {
    form.video_file = file;
    clearLocalPreview();

    if (file) {
        // File yang baru dipilih menggantikan URL agar sumber video tidak ambigu.
        form.video_url = '';
        localVideoUrl.value = URL.createObjectURL(file);
    }
}

/*
 * Jika pengguna mengetik URL setelah memilih file, URL dianggap sumber utama.
 * File yang belum tersimpan dilepas kembali dari form.
 */
watch(() => form.video_url, (value) => {
    if (value && form.video_file) {
        form.video_file = null;
        clearLocalPreview();
        videoFileKey.value += 1;
    }
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.is_published = true;
    form.sort = props.videos.length + 1;
    clearLocalPreview();
    videoFileKey.value += 1;
    thumbFileKey.value += 1;
    dialog.value = true;
}

function openEdit(video) {
    editing.value = video;
    form.clearErrors();
    form.title = video.title;
    form.description = video.description || '';
    form.is_published = video.is_published;
    form.sort = video.sort || 0;
    form.video_file = null;
    form.thumbnail = null;
    clearLocalPreview();
    form.video_url = video.video_url || '';
    videoFileKey.value += 1;
    thumbFileKey.value += 1;
    dialog.value = true;
}

function close() {
    dialog.value = false;
    editing.value = null;
    form.reset();
    form.clearErrors();
    clearLocalPreview();
}

function submit() {
    const options = {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => close(),
    };

    form.transform((data) => (editing.value ? { ...data, _method: 'put' } : data));

    form.post(editing.value ? `/admin/videos/${editing.value.id}` : '/admin/videos', options);
}

function destroy(video) {
    confirm.require({
        message: `Hapus video "${video.title}"?`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        rejectClass: 'btn-outline btn-sm',
        acceptClass: 'btn-primary btn-sm !bg-red-600 hover:!bg-red-700',
        accept: () => router.delete(`/admin/videos/${video.id}`, { preserveScroll: true }),
    });
}

function openPreview(video) {
    previewVideo.value = video;
    previewDialog.value = true;
}

const severityByProvider = {
    youtube: 'danger',
    vimeo: 'info',
    instagram: 'warn',
    facebook: 'info',
    tiktok: 'contrast',
    dailymotion: 'warn',
    file: 'success',
    link: 'secondary',
};

function providerSeverity(video) {
    return severityByProvider[video.provider] || 'secondary';
}

function sourceLabel(video) {
    return video.provider_label || (video.video_url ? 'Tautan video' : 'File video');
}

onBeforeUnmount(clearLocalPreview);
</script>

<template>
    <AdminLayout title="Video" subtitle="Kelola dokumentasi video dari YouTube, sosial media, atau file yang tampil di beranda dan diputar dalam popup.">
        <template #actions>
            <button type="button" class="btn-primary btn-sm" @click="openCreate"><i class="pi pi-plus text-xs" /> Tambah Video</button>
        </template>

        <div class="admin-card table-card">
            <AdminTableToolbar
                v-model:search="search"
                v-model:perPage="perPage"
                placeholder="Cari video..."
                :count="videos.length"
                unit="video"
            />

            <DataTable
                :key="perPage"
                :value="videos"
                :global-filter="search"
                :global-filter-fields="['title', 'description', 'video_url', 'provider_label']"
                data-key="id"
                paginator
                :rows="perPage"
                paginator-template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
                current-page-report-template="{first}–{last} dari {totalRecords}"
                striped-rows
                scrollable
                table-style="min-width: 58rem"
            >
                <Column header="Video" sortable field="title" style="min-width: 20rem">
                    <template #body="{ data }">
                        <button type="button" class="flex w-full items-center gap-3 text-left" @click="openPreview(data)">
                            <div class="relative aspect-video w-28 shrink-0 overflow-hidden rounded-lg bg-ink-900">
                                <img v-if="data.thumbnail_url" :src="data.thumbnail_url" :alt="data.title" class="h-full w-full object-cover" />
                                <div v-else class="flex h-full w-full items-center justify-center text-white/50">
                                    <i class="pi pi-video text-lg" />
                                </div>
                                <span class="absolute inset-0 flex items-center justify-center">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-white/90 text-brand-700 shadow">
                                        <i class="pi pi-play text-[10px]" />
                                    </span>
                                </span>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ data.title }}</p>
                                <p class="line-clamp-2 text-xs text-ink-400">{{ data.description || 'Tanpa deskripsi' }}</p>
                            </div>
                        </button>
                    </template>
                </Column>
                <Column header="Sumber" style="width: 10rem">
                    <template #body="{ data }">
                        <Tag :value="sourceLabel(data)" :severity="providerSeverity(data)" />
                    </template>
                </Column>
                <Column header="Status" style="width: 8rem">
                    <template #body="{ data }">
                        <Tag :value="data.is_published ? 'Tampil' : 'Draf'" :severity="data.is_published ? 'success' : 'secondary'" />
                    </template>
                </Column>
                <Column header="Urutan" field="sort" sortable style="width: 6rem" />
                <Column header="Aksi" style="width: 10rem">
                    <template #body="{ data }">
                        <div class="flex items-center gap-1">
                            <Button icon="pi pi-play" text rounded size="small" severity="success" v-tooltip.top="'Putar video'" @click="openPreview(data)" />
                            <Button icon="pi pi-pencil" text rounded size="small" severity="secondary" v-tooltip.top="'Edit'" @click="openEdit(data)" />
                            <Button icon="pi pi-trash" text rounded size="small" severity="danger" v-tooltip.top="'Hapus'" @click="destroy(data)" />
                        </div>
                    </template>
                </Column>
                <template #empty>
                    <div class="py-10 text-center text-sm text-ink-400">
                        Belum ada video. Klik "Tambah Video" untuk menambahkan link YouTube/sosial media atau file video dari perangkat.
                    </div>
                </template>
            </DataTable>
        </div>

        <Dialog v-model:visible="dialog" modal :header="editing ? 'Edit Video' : 'Tambah Video'" :style="{ width: '44rem' }" :breakpoints="{ '768px': '95vw' }">
            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="field-label">Judul Video <span class="text-red-500">*</span></label>
                    <InputText v-model="form.title" class="w-full" placeholder="Contoh: Dokumentasi Proyek Instalasi" :invalid="!!form.errors.title" />
                    <p v-if="form.errors.title" class="field-error">{{ form.errors.title }}</p>
                </div>

                <div>
                    <label class="field-label">Deskripsi</label>
                    <Textarea v-model="form.description" rows="3" class="w-full" placeholder="Keterangan singkat video" :invalid="!!form.errors.description" />
                    <p v-if="form.errors.description" class="field-error">{{ form.errors.description }}</p>
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2">
                        <label class="field-label">URL Video (YouTube / Sosial Media)</label>
                        <Tag v-if="urlPreview.provider_label" :value="urlPreview.provider_label" :severity="providerSeverity(urlPreview)" />
                    </div>
                    <InputText
                        v-model="form.video_url"
                        class="w-full"
                        placeholder="https://www.youtube.com/watch?v=... atau https://www.instagram.com/reel/..."
                        :invalid="!!form.errors.video_url"
                    />
                    <p class="field-hint">
                        Tempel link YouTube, Instagram, Facebook, TikTok, Vimeo, atau Dailymotion. Untuk TikTok,
                        gunakan tautan lengkap <code>.../@user/video/...</code> dan pastikan akun sosial media publik.
                        Mengisi URL akan menggantikan file baru yang dipilih. Video akan diputar otomatis di popup
                        saat kartu video diklik.
                    </p>
                    <p v-if="form.errors.video_url" class="field-error">{{ form.errors.video_url }}</p>
                    <p v-else-if="urlUnsupported" class="field-hint text-amber-600">
                        Link ini belum dikenali sebagai video yang bisa diputar langsung. Gunakan link YouTube,
                        Instagram, Facebook, TikTok lengkap, Vimeo, Dailymotion, atau unggah file video.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-2">
                        <FileField
                            :key="`video-${videoFileKey}`"
                            label="Atau Unggah File Video"
                            accept="video/mp4,video/webm,video/ogg,video/quicktime,video/x-m4v"
                            :current="null"
                            hint="MP4/WebM/OGG/MOV/M4V, maksimal 100 MB. Memilih file akan menggantikan URL."
                            @update:file="onVideoFile"
                        />
                        <p v-if="form.errors.video_file" class="field-error">{{ form.errors.video_file }}</p>
                    </div>
                    <div class="space-y-2">
                        <FileField
                            :key="`thumb-${thumbFileKey}`"
                            label="Thumbnail (opsional)"
                            :current="editing?.thumbnail_url"
                            hint="JPG/PNG/WEBP, maksimal 4 MB."
                            @update:file="form.thumbnail = $event"
                        />
                        <p v-if="form.errors.thumbnail" class="field-error">{{ form.errors.thumbnail }}</p>
                    </div>
                </div>

                <div v-if="formPreview" class="space-y-2">
                    <p class="field-label">Pratinjau</p>
                    <div class="aspect-video overflow-hidden rounded-xl border border-ink-200 bg-black">
                        <VideoPlayer :video="formPreview" :autoplay="false" />
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Urutan</label>
                        <InputNumber v-model="form.sort" :min="0" :use-grouping="false" fluid />
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center gap-2 text-sm font-medium text-ink-700">
                            <ToggleSwitch v-model="form.is_published" /> Tampilkan di website
                        </label>
                    </div>
                </div>
            </form>

            <template #footer>
                <div class="flex justify-end gap-2">
                    <button type="button" class="btn-outline btn-sm" @click="close">Batal</button>
                    <button type="button" class="btn-primary btn-sm" :disabled="form.processing" @click="submit">
                        <i :class="form.processing ? 'pi pi-spin pi-spinner' : 'pi pi-save'" /> Simpan
                    </button>
                </div>
            </template>
        </Dialog>

        <Dialog
            v-model:visible="previewDialog"
            modal
            :header="previewVideo?.title || 'Pratinjau Video'"
            :style="{ width: '56rem' }"
            :breakpoints="{ '768px': '95vw' }"
            @hide="previewVideo = null"
        >
            <div v-if="previewVideo" class="space-y-3">
                <div class="aspect-video overflow-hidden rounded-xl bg-black">
                    <VideoPlayer :video="previewVideo" />
                </div>
                <p v-if="previewVideo.description" class="text-sm leading-relaxed text-ink-500">{{ previewVideo.description }}</p>
                <div class="flex flex-wrap items-center gap-2 text-xs text-ink-400">
                    <Tag :value="sourceLabel(previewVideo)" :severity="providerSeverity(previewVideo)" />
                    <a
                        v-if="previewVideo.watch_url"
                        :href="previewVideo.watch_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1 font-semibold text-brand-600 hover:text-brand-700"
                    >
                        <i class="pi pi-external-link text-[10px]" /> Buka sumber asli
                    </a>
                </div>
            </div>
        </Dialog>
    </AdminLayout>
</template>
