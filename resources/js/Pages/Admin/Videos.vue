<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';
import FileField from '../../Components/Admin/FileField.vue';

const props = defineProps({
    videos: { type: Array, default: () => [] },
});

const confirm = useConfirm();
const search = ref('');
const perPage = ref(8);
const dialog = ref(false);
const editing = ref(null);

const form = useForm({
    title: '',
    description: '',
    youtube_url: '',
    is_published: true,
    sort: 0,
    video_file: null,
    thumbnail: null,
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.is_published = true;
    form.sort = props.videos.length + 1;
    dialog.value = true;
}

function openEdit(video) {
    editing.value = video;
    form.clearErrors();
    form.title = video.title;
    form.description = video.description || '';
    form.youtube_url = video.youtube_url || '';
    form.is_published = video.is_published;
    form.sort = video.sort || 0;
    form.video_file = null;
    form.thumbnail = null;
    dialog.value = true;
}

function close() {
    dialog.value = false;
    editing.value = null;
    form.reset();
    form.clearErrors();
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

function sourceLabel(video) {
    return video.youtube_url ? 'YouTube' : 'File video';
}
</script>

<template>
    <AdminLayout title="Video" subtitle="Kelola dokumentasi video yang tampil di beranda dan diputar dalam popup.">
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
                :global-filter-fields="['title', 'description', 'youtube_url']"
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
                        <div class="flex items-center gap-3">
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
                        </div>
                    </template>
                </Column>
                <Column header="Sumber" style="width: 9rem">
                    <template #body="{ data }">
                        <Tag :value="sourceLabel(data)" :severity="data.youtube_url ? 'danger' : 'info'" />
                    </template>
                </Column>
                <Column header="Status" style="width: 8rem">
                    <template #body="{ data }">
                        <Tag :value="data.is_published ? 'Tampil' : 'Draf'" :severity="data.is_published ? 'success' : 'secondary'" />
                    </template>
                </Column>
                <Column header="Urutan" field="sort" sortable style="width: 6rem" />
                <Column header="Aksi" style="width: 8rem">
                    <template #body="{ data }">
                        <div class="flex items-center gap-1">
                            <Button icon="pi pi-pencil" text rounded size="small" severity="secondary" @click="openEdit(data)" />
                            <Button icon="pi pi-trash" text rounded size="small" severity="danger" @click="destroy(data)" />
                        </div>
                    </template>
                </Column>
                <template #empty>
                    <div class="py-10 text-center text-sm text-ink-400">
                        Belum ada video. Klik "Tambah Video" untuk menambahkan link YouTube atau file video.
                    </div>
                </template>
            </DataTable>
        </div>

        <Dialog v-model:visible="dialog" modal :header="editing ? 'Edit Video' : 'Tambah Video'" :style="{ width: '42rem' }" :breakpoints="{ '768px': '95vw' }">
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
                    <label class="field-label">URL YouTube</label>
                    <InputText v-model="form.youtube_url" class="w-full" placeholder="https://www.youtube.com/watch?v=..." :invalid="!!form.errors.youtube_url" />
                    <p class="field-hint">Tempel link YouTube. Video akan diputar otomatis di popup saat kartu video diklik.</p>
                    <p v-if="form.errors.youtube_url" class="field-error">{{ form.errors.youtube_url }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <FileField
                        label="Atau Unggah File Video"
                        accept="video/mp4,video/webm,video/ogg,video/quicktime"
                        :current="null"
                        hint="MP4/WebM/OGG/MOV, maksimal 50 MB."
                        @update:file="form.video_file = $event"
                    />
                    <FileField
                        label="Thumbnail (opsional)"
                        :current="editing?.thumbnail_url"
                        hint="JPG/PNG/WEBP, maksimal 4 MB."
                        @update:file="form.thumbnail = $event"
                    />
                </div>
                <p v-if="form.errors.video_file" class="field-error">{{ form.errors.video_file }}</p>
                <p v-if="form.errors.thumbnail" class="field-error">{{ form.errors.thumbnail }}</p>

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
    </AdminLayout>
</template>
