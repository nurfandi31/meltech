<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';

const props = defineProps({
    categories: { type: Array, default: () => [] },
});

const confirm = useConfirm();
const search = ref('');
const perPage = ref(8);
const dialog = ref(false);
const editing = ref(null);

const form = useForm({
    name: '',
    description: '',
    sort: 0,
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.sort = props.categories.length + 1;
    dialog.value = true;
}

function openEdit(category) {
    editing.value = category;
    form.clearErrors();
    form.name = category.name;
    form.description = category.description || '';
    form.sort = category.sort || 0;
    dialog.value = true;
}

function close() {
    dialog.value = false;
    editing.value = null;
    form.reset();
    form.clearErrors();
}

function submit() {
    const options = { preserveScroll: true, onSuccess: () => close() };

    if (editing.value) {
        form.put(`/admin/categories/${editing.value.id}`, options);
    } else {
        form.post('/admin/categories', options);
    }
}

function destroy(category) {
    confirm.require({
        message: `Hapus kategori "${category.name}"?`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        rejectClass: 'btn-outline btn-sm',
        acceptClass: 'btn-primary btn-sm !bg-red-600 hover:!bg-red-700',
        accept: () => router.delete(`/admin/categories/${category.id}`, { preserveScroll: true }),
    });
}
</script>

<template>
    <AdminLayout title="Kategori" subtitle="Kelola kategori portofolio seperti desain dan pelaksanaan.">
        <template #actions>
            <button type="button" class="btn-primary btn-sm" @click="openCreate"><i class="pi pi-plus text-xs" /> Tambah Kategori</button>
        </template>

        <div class="admin-card table-card">
            <AdminTableToolbar
                v-model:search="search"
                v-model:perPage="perPage"
                placeholder="Cari kategori..."
                :count="categories.length"
                unit="kategori"
            />

            <DataTable
                :key="perPage"
                :value="categories"
                :global-filter="search"
                :global-filter-fields="['name', 'description', 'slug']"
                data-key="id"
                paginator
                :rows="perPage"
                paginator-template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
                current-page-report-template="{first}–{last} dari {totalRecords}"
                striped-rows
                responsive-layout="scroll"
            >
                <Column header="Nama" field="name" sortable>
                    <template #body="{ data }">
                        <p class="font-semibold text-ink-900">{{ data.name }}</p>
                        <p class="text-xs text-ink-400">/{{ data.slug }}</p>
                    </template>
                </Column>
                <Column header="Deskripsi" field="description">
                    <template #body="{ data }">
                        <span class="text-sm text-ink-500">{{ data.description || '—' }}</span>
                    </template>
                </Column>
                <Column header="Portofolio" field="portfolios_count" sortable style="width: 8rem">
                    <template #body="{ data }">
                        <Tag :value="`${data.portfolios_count} item`" severity="info" />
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
                    <div class="py-10 text-center text-sm text-ink-400">Belum ada kategori.</div>
                </template>
            </DataTable>
        </div>

        <Dialog v-model:visible="dialog" modal :header="editing ? 'Edit Kategori' : 'Tambah Kategori'" :style="{ width: '32rem' }" :breakpoints="{ '768px': '95vw' }">
            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="field-label">Nama Kategori <span class="text-red-500">*</span></label>
                    <InputText v-model="form.name" class="w-full" placeholder="Contoh: Desain" :invalid="!!form.errors.name" />
                    <p v-if="form.errors.name" class="field-error">{{ form.errors.name }}</p>
                </div>
                <div>
                    <label class="field-label">Deskripsi</label>
                    <Textarea v-model="form.description" rows="3" class="w-full" placeholder="Deskripsi singkat kategori" />
                    <p v-if="form.errors.description" class="field-error">{{ form.errors.description }}</p>
                </div>
                <div>
                    <label class="field-label">Urutan</label>
                    <InputNumber v-model="form.sort" :min="0" :use-grouping="false" fluid />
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
