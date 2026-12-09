<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';
import FileField from '../../Components/Admin/FileField.vue';

const props = defineProps({
    projects: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const confirm = useConfirm();
const search = ref(props.filters.q || '');
const perPage = ref(8);
const dialog = ref(false);
const editing = ref(null);

const form = useForm({
    title: '',
    client: '',
    location: '',
    sector: '',
    year: null,
    completed_at: null,
    description: '',
    is_published: true,
    is_featured: false,
    sort: 0,
    image: null,
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.is_published = true;
    form.is_featured = false;
    form.sort = props.projects.length + 1;
    dialog.value = true;
}

function openEdit(item) {
    editing.value = item;
    form.clearErrors();
    form.title = item.title;
    form.client = item.client || '';
    form.location = item.location || '';
    form.sector = item.sector || '';
    form.year = item.year ? Number(item.year) : null;
    form.completed_at = item.completed_at ? new Date(item.completed_at) : null;
    form.description = item.description || '';
    form.is_published = item.is_published;
    form.is_featured = item.is_featured;
    form.sort = item.sort || 0;
    form.image = null;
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

    if (form.completed_at instanceof Date) {
        form.completed_at = form.completed_at.toISOString().slice(0, 10);
    }

    form.transform((data) => (editing.value ? { ...data, _method: 'put' } : data));

    form.post(editing.value ? `/admin/projects/${editing.value.id}` : '/admin/projects', options);
}

function destroy(item) {
    confirm.require({
        message: `Hapus proyek "${item.title}"? Tindakan ini tidak dapat dibatalkan.`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        rejectClass: 'btn-outline btn-sm',
        acceptClass: 'btn-primary btn-sm !bg-red-600 hover:!bg-red-700',
        accept: () => router.delete(`/admin/projects/${item.id}`, { preserveScroll: true }),
    });
}
</script>

<template>
    <AdminLayout title="Proyek" subtitle="Kelola proyek yang telah dikerjakan dan tampilkan studi kasusnya.">
        <template #actions>
            <button type="button" class="btn-primary btn-sm" @click="openCreate"><i class="pi pi-plus text-xs" /> Tambah Proyek</button>
        </template>

        <div class="admin-card table-card">
            <AdminTableToolbar
                v-model:search="search"
                v-model:perPage="perPage"
                placeholder="Cari proyek..."
                :count="projects.length"
                unit="proyek"
            />

            <DataTable
                :key="perPage"
                :value="projects"
                :global-filter="search"
                :global-filter-fields="['title', 'client', 'location', 'sector']"
                data-key="id"
                paginator
                :rows="perPage"
                paginator-template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
                current-page-report-template="{first}–{last} dari {totalRecords}"
                striped-rows
                scrollable
                table-style="min-width: 60rem"
            >
                <Column header="Proyek" sortable field="title" style="min-width: 18rem">
                    <template #body="{ data }">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-ink-100">
                                <img v-if="data.image_url" :src="data.image_url" :alt="data.title" class="h-full w-full object-cover" />
                                <i v-else class="pi pi-briefcase text-ink-400" />
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ data.title }}</p>
                                <p class="truncate text-xs text-ink-400">{{ data.client || data.location || '—' }}</p>
                            </div>
                        </div>
                    </template>
                </Column>
                <Column header="Sektor" field="sector" style="min-width: 9rem">
                    <template #body="{ data }">
                        <Tag :value="data.sector || '—'" severity="info" />
                    </template>
                </Column>
                <Column header="Lokasi" field="location" style="min-width: 10rem">
                    <template #body="{ data }">
                        <span class="text-sm text-ink-500">{{ data.location || '—' }}</span>
                    </template>
                </Column>
                <Column header="Tahun" field="year" sortable style="width: 6rem" />
                <Column header="Status" style="width: 9rem">
                    <template #body="{ data }">
                        <Tag :value="data.is_published ? 'Terbit' : 'Draf'" :severity="data.is_published ? 'success' : 'secondary'" />
                        <Tag v-if="data.is_featured" value="Unggulan" severity="warn" class="ml-1" />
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
                    <div class="py-10 text-center text-sm text-ink-400">Belum ada proyek. Klik "Tambah Proyek".</div>
                </template>
            </DataTable>
        </div>

        <Dialog v-model:visible="dialog" modal :header="editing ? 'Edit Proyek' : 'Tambah Proyek'" :style="{ width: '46rem' }" :breakpoints="{ '768px': '95vw' }">
            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="field-label">Nama Proyek <span class="text-red-500">*</span></label>
                    <InputText v-model="form.title" class="w-full" placeholder="Nama proyek / paket pekerjaan" :invalid="!!form.errors.title" />
                    <p v-if="form.errors.title" class="field-error">{{ form.errors.title }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Klien / Pemberi Tugas</label>
                        <InputText v-model="form.client" class="w-full" placeholder="Nama klien / institusi" :invalid="!!form.errors.client" />
                        <p v-if="form.errors.client" class="field-error">{{ form.errors.client }}</p>
                    </div>
                    <div>
                        <label class="field-label">Lokasi</label>
                        <InputText v-model="form.location" class="w-full" placeholder="Kota / lokasi proyek" :invalid="!!form.errors.location" />
                        <p v-if="form.errors.location" class="field-error">{{ form.errors.location }}</p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="field-label">Sektor</label>
                        <InputText v-model="form.sector" class="w-full" placeholder="Hotel, Kampus, RS..." :invalid="!!form.errors.sector" />
                        <p v-if="form.errors.sector" class="field-error">{{ form.errors.sector }}</p>
                    </div>
                    <div>
                        <label class="field-label">Tahun</label>
                        <InputNumber v-model="form.year" :use-grouping="false" :min="1900" :max="2100" placeholder="2024" fluid />
                        <p v-if="form.errors.year" class="field-error">{{ form.errors.year }}</p>
                    </div>
                    <div>
                        <label class="field-label">Tanggal Selesai</label>
                        <DatePicker v-model="form.completed_at" date-format="dd M yy" show-icon show-button-bar fluid placeholder="Pilih tanggal" />
                        <p v-if="form.errors.completed_at" class="field-error">{{ form.errors.completed_at }}</p>
                    </div>
                </div>

                <div>
                    <label class="field-label">Deskripsi</label>
                    <Textarea v-model="form.description" rows="4" class="w-full" placeholder="Lingkup pekerjaan dan hasil proyek" :invalid="!!form.errors.description" />
                    <p v-if="form.errors.description" class="field-error">{{ form.errors.description }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <FileField label="Foto Proyek" :current="editing?.image_url" @update:file="form.image = $event" />
                    <div class="space-y-4">
                        <div>
                            <label class="field-label">Urutan</label>
                            <InputNumber v-model="form.sort" :min="0" :use-grouping="false" fluid />
                        </div>
                        <label class="flex items-center gap-2 text-sm font-medium text-ink-700">
                            <ToggleSwitch v-model="form.is_published" /> Terbitkan proyek
                        </label>
                        <label class="flex items-center gap-2 text-sm font-medium text-ink-700">
                            <ToggleSwitch v-model="form.is_featured" /> Tampilkan sebagai unggulan
                        </label>
                    </div>
                </div>
                <p v-if="form.errors.image" class="field-error">{{ form.errors.image }}</p>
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
