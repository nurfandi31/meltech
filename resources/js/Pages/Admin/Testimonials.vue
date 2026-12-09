<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';
import FileField from '../../Components/Admin/FileField.vue';

const props = defineProps({
    testimonials: { type: Array, default: () => [] },
});

const confirm = useConfirm();
const search = ref('');
const perPage = ref(8);
const dialog = ref(false);
const editing = ref(null);

const form = useForm({
    name: '',
    role: '',
    company: '',
    message: '',
    rating: 5,
    is_active: true,
    sort: 0,
    avatar: null,
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.rating = 5;
    form.is_active = true;
    form.sort = props.testimonials.length + 1;
    dialog.value = true;
}

function openEdit(item) {
    editing.value = item;
    form.clearErrors();
    form.name = item.name;
    form.role = item.role || '';
    form.company = item.company || '';
    form.message = item.message;
    form.rating = item.rating || 5;
    form.is_active = item.is_active;
    form.sort = item.sort || 0;
    form.avatar = null;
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

    form.post(editing.value ? `/admin/testimonials/${editing.value.id}` : '/admin/testimonials', options);
}

function destroy(item) {
    confirm.require({
        message: `Hapus testimoni dari "${item.name}"?`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        rejectClass: 'btn-outline btn-sm',
        acceptClass: 'btn-primary btn-sm !bg-red-600 hover:!bg-red-700',
        accept: () => router.delete(`/admin/testimonials/${item.id}`, { preserveScroll: true }),
    });
}
</script>

<template>
    <AdminLayout title="Testimoni" subtitle="Kelola ulasan dan testimoni yang ditampilkan di website.">
        <template #actions>
            <button type="button" class="btn-primary btn-sm" @click="openCreate"><i class="pi pi-plus text-xs" /> Tambah Testimoni</button>
        </template>

        <div class="admin-card table-card">
            <AdminTableToolbar
                v-model:search="search"
                v-model:perPage="perPage"
                placeholder="Cari testimoni..."
                :count="testimonials.length"
                unit="testimoni"
            />

            <DataTable
                :key="perPage"
                :value="testimonials"
                :global-filter="search"
                :global-filter-fields="['name', 'role', 'company', 'message']"
                data-key="id"
                paginator
                :rows="perPage"
                paginator-template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
                current-page-report-template="{first}–{last} dari {totalRecords}"
                striped-rows
                scrollable
                table-style="min-width: 56rem"
            >
                <Column header="Nama" sortable field="name" style="min-width: 16rem">
                    <template #body="{ data }">
                        <div class="flex items-center gap-3">
                            <Avatar v-if="data.avatar_url" :image="data.avatar_url" shape="circle" size="large" />
                            <Avatar v-else :label="data.name.charAt(0).toUpperCase()" shape="circle" size="large" class="!bg-brand-100 !text-brand-700 !font-bold" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ data.name }}</p>
                                <p class="truncate text-xs text-ink-400">{{ data.role || '—' }}<span v-if="data.company"> · {{ data.company }}</span></p>
                            </div>
                        </div>
                    </template>
                </Column>
                <Column header="Testimoni" style="min-width: 20rem">
                    <template #body="{ data }">
                        <p class="line-clamp-2 text-sm text-ink-500">{{ data.message }}</p>
                    </template>
                </Column>
                <Column header="Rating" style="width: 9rem">
                    <template #body="{ data }">
                        <Rating :model-value="data.rating" readonly :cancel="false" class="!text-xs" />
                    </template>
                </Column>
                <Column header="Status" style="width: 8rem">
                    <template #body="{ data }">
                        <Tag :value="data.is_active ? 'Aktif' : 'Nonaktif'" :severity="data.is_active ? 'success' : 'danger'" />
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
                    <div class="py-10 text-center text-sm text-ink-400">Belum ada testimoni.</div>
                </template>
            </DataTable>
        </div>

        <Dialog v-model:visible="dialog" modal :header="editing ? 'Edit Testimoni' : 'Tambah Testimoni'" :style="{ width: '42rem' }" :breakpoints="{ '768px': '95vw' }">
            <form class="space-y-4" @submit.prevent="submit">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Nama <span class="text-red-500">*</span></label>
                        <InputText v-model="form.name" class="w-full" placeholder="Nama pemberi testimoni" :invalid="!!form.errors.name" />
                        <p v-if="form.errors.name" class="field-error">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label class="field-label">Jabatan / Peran</label>
                        <InputText v-model="form.role" class="w-full" placeholder="Contoh: Facility Manager" :invalid="!!form.errors.role" />
                        <p v-if="form.errors.role" class="field-error">{{ form.errors.role }}</p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Perusahaan / Instansi</label>
                        <InputText v-model="form.company" class="w-full" placeholder="Nama perusahaan" :invalid="!!form.errors.company" />
                        <p v-if="form.errors.company" class="field-error">{{ form.errors.company }}</p>
                    </div>
                    <div>
                        <label class="field-label">Rating</label>
                        <div class="flex h-[2.65rem] items-center rounded-lg border border-ink-200 px-3">
                            <Rating v-model="form.rating" :cancel="false" />
                        </div>
                        <p v-if="form.errors.rating" class="field-error">{{ form.errors.rating }}</p>
                    </div>
                </div>

                <div>
                    <label class="field-label">Isi Testimoni <span class="text-red-500">*</span></label>
                    <Textarea v-model="form.message" rows="4" class="w-full" placeholder="Tulis testimoni..." :invalid="!!form.errors.message" />
                    <p v-if="form.errors.message" class="field-error">{{ form.errors.message }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <FileField label="Foto (opsional)" :current="editing?.avatar_url" @update:file="form.avatar = $event" />
                    <div class="space-y-4">
                        <div>
                            <label class="field-label">Urutan</label>
                            <InputNumber v-model="form.sort" :min="0" :use-grouping="false" fluid />
                        </div>
                        <div class="flex items-end">
                            <label class="flex items-center gap-2 text-sm font-medium text-ink-700">
                                <ToggleSwitch v-model="form.is_active" /> Tampilkan di website
                            </label>
                        </div>
                    </div>
                </div>
                <p v-if="form.errors.avatar" class="field-error">{{ form.errors.avatar }}</p>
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
