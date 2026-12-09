<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';
import FileField from '../../Components/Admin/FileField.vue';

const props = defineProps({
    documents: { type: Array, default: () => [] },
});

const confirm = useConfirm();
const search = ref('');
const perPage = ref(8);
const dialog = ref(false);
const editing = ref(null);

const iconOptions = [
    'pi pi-id-card', 'pi pi-building', 'pi pi-shopping-cart', 'pi pi-file',
    'pi pi-verified', 'pi pi-file-edit', 'pi pi-shield', 'pi pi-certificate',
    'pi pi-briefcase', 'pi pi-check-circle', 'pi pi-star', 'pi pi-book',
];

const form = useForm({
    title: '',
    number: '',
    description: '',
    icon: 'pi pi-file',
    sort: 0,
    file: null,
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.icon = 'pi pi-file';
    form.sort = props.documents.length + 1;
    dialog.value = true;
}

function openEdit(item) {
    editing.value = item;
    form.clearErrors();
    form.title = item.title;
    form.number = item.number || '';
    form.description = item.description || '';
    form.icon = item.icon || 'pi pi-file';
    form.sort = item.sort || 0;
    form.file = null;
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

    form.post(editing.value ? `/admin/documents/${editing.value.id}` : '/admin/documents', options);
}

function destroy(item) {
    confirm.require({
        message: `Hapus dokumen "${item.title}"?`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        rejectClass: 'btn-outline btn-sm',
        acceptClass: 'btn-primary btn-sm !bg-red-600 hover:!bg-red-700',
        accept: () => router.delete(`/admin/documents/${item.id}`, { preserveScroll: true }),
    });
}
</script>

<template>
    <AdminLayout title="Legalitas" subtitle="Kelola dokumen legal dan perizinan perusahaan.">
        <template #actions>
            <button type="button" class="btn-primary btn-sm" @click="openCreate"><i class="pi pi-plus text-xs" /> Tambah Dokumen</button>
        </template>

        <div class="admin-card table-card">
            <AdminTableToolbar
                v-model:search="search"
                v-model:perPage="perPage"
                placeholder="Cari dokumen..."
                :count="documents.length"
                unit="dokumen"
            />

            <DataTable
                :key="perPage"
                :value="documents"
                :global-filter="search"
                :global-filter-fields="['title', 'number', 'description']"
                data-key="id"
                paginator
                :rows="perPage"
                paginator-template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
                current-page-report-template="{first}–{last} dari {totalRecords}"
                striped-rows
                scrollable
                table-style="min-width: 56rem"
            >
                <Column header="Dokumen" sortable field="title" style="min-width: 20rem">
                    <template #body="{ data }">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                <i :class="data.icon || 'pi pi-file'" class="text-lg" />
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ data.title }}</p>
                                <p class="truncate text-xs text-ink-400">{{ data.number || '—' }}</p>
                            </div>
                        </div>
                    </template>
                </Column>
                <Column header="Keterangan" style="min-width: 16rem">
                    <template #body="{ data }">
                        <span class="text-sm text-ink-500">{{ data.description || '—' }}</span>
                    </template>
                </Column>
                <Column header="Berkas" style="width: 8rem">
                    <template #body="{ data }">
                        <a v-if="data.file_url" :href="data.file_url" target="_blank" rel="noopener" class="btn-outline btn-sm">
                            <i class="pi pi-download text-xs" /> Lihat
                        </a>
                        <span v-else class="text-xs text-ink-400">Belum ada</span>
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
                    <div class="py-10 text-center text-sm text-ink-400">Belum ada dokumen legalitas.</div>
                </template>
            </DataTable>
        </div>

        <Dialog v-model:visible="dialog" modal :header="editing ? 'Edit Dokumen' : 'Tambah Dokumen'" :style="{ width: '40rem' }" :breakpoints="{ '768px': '95vw' }">
            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="field-label">Nama Dokumen <span class="text-red-500">*</span></label>
                    <InputText v-model="form.title" class="w-full" placeholder="Contoh: Nomor Induk Berusaha (NIB)" :invalid="!!form.errors.title" />
                    <p v-if="form.errors.title" class="field-error">{{ form.errors.title }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-[1fr_14rem]">
                    <div>
                        <label class="field-label">Nomor / Keterangan Singkat</label>
                        <InputText v-model="form.number" class="w-full" placeholder="Nomor dokumen" :invalid="!!form.errors.number" />
                        <p v-if="form.errors.number" class="field-error">{{ form.errors.number }}</p>
                    </div>
                    <div>
                        <label class="field-label">Ikon</label>
                        <Select v-model="form.icon" :options="iconOptions" filter editable placeholder="Pilih ikon" class="w-full">
                            <template #option="{ option }">
                                <span class="flex items-center gap-2"><i :class="option" /> {{ option.replace('pi pi-', '') }}</span>
                            </template>
                            <template #value="{ value }">
                                <span v-if="value" class="flex items-center gap-2"><i :class="value" /> {{ value.replace('pi pi-', '') }}</span>
                                <span v-else class="text-ink-400">Pilih ikon</span>
                            </template>
                        </Select>
                    </div>
                </div>

                <div>
                    <label class="field-label">Deskripsi</label>
                    <Textarea v-model="form.description" rows="3" class="w-full" placeholder="Keterangan tambahan dokumen" :invalid="!!form.errors.description" />
                    <p v-if="form.errors.description" class="field-error">{{ form.errors.description }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <FileField
                        label="Berkas Dokumen"
                        accept=".pdf,.jpg,.jpeg,.png,.webp"
                        :current="editing?.file_url"
                        hint="PDF atau gambar, maksimal 10 MB."
                        @update:file="form.file = $event"
                    />
                    <div>
                        <label class="field-label">Urutan</label>
                        <InputNumber v-model="form.sort" :min="0" :use-grouping="false" fluid />
                    </div>
                </div>
                <p v-if="form.errors.file" class="field-error">{{ form.errors.file }}</p>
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
