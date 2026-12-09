<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';

const props = defineProps({
    services: { type: Array, default: () => [] },
});

const confirm = useConfirm();
const search = ref('');
const perPage = ref(8);
const dialog = ref(false);
const editing = ref(null);

const iconOptions = [
    'pi pi-sun', 'pi pi-bolt', 'pi pi-filter', 'pi pi-wifi', 'pi pi-heart',
    'pi pi-arrows-v', 'pi pi-exclamation-triangle', 'pi pi-cog', 'pi pi-wrench',
    'pi pi-tools', 'pi pi-building', 'pi pi-home', 'pi pi-shield', 'pi pi-star',
    'pi pi-check-circle', 'pi pi-file-edit', 'pi pi-id-card', 'pi pi-verified',
    'pi pi-shopping-cart', 'pi pi-file', 'pi pi-lightbulb', 'pi pi-chart-line',
];

const form = useForm({
    title: '',
    icon: 'pi pi-wrench',
    short_description: '',
    description: '',
    is_active: true,
    sort: 0,
    items: [''],
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.is_active = true;
    form.icon = 'pi pi-wrench';
    form.sort = props.services.length + 1;
    form.items = [''];
    dialog.value = true;
}

function openEdit(service) {
    editing.value = service;
    form.clearErrors();
    form.title = service.title;
    form.icon = service.icon || 'pi pi-wrench';
    form.short_description = service.short_description || '';
    form.description = service.description || '';
    form.is_active = service.is_active;
    form.sort = service.sort || 0;
    form.items = (service.items || []).map((item) => item.name);
    if (form.items.length === 0) {
        form.items = [''];
    }
    dialog.value = true;
}

function close() {
    dialog.value = false;
    editing.value = null;
    form.reset();
    form.clearErrors();
}

function addItem() {
    form.items.push('');
}

function removeItem(index) {
    form.items.splice(index, 1);
    if (form.items.length === 0) {
        form.items.push('');
    }
}

function submit() {
    const options = {
        preserveScroll: true,
        onSuccess: () => close(),
    };

    form.transform((data) => {
        const payload = {
            ...data,
            items: data.items.filter((item) => item && item.trim() !== ''),
        };

        return editing.value ? { ...payload, _method: 'put' } : payload;
    });

    form.post(editing.value ? `/admin/services/${editing.value.id}` : '/admin/services', options);
}

function destroy(service) {
    confirm.require({
        message: `Hapus layanan "${service.title}"?`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        rejectClass: 'btn-outline btn-sm',
        acceptClass: 'btn-primary btn-sm !bg-red-600 hover:!bg-red-700',
        accept: () => router.delete(`/admin/services/${service.id}`, { preserveScroll: true }),
    });
}
</script>

<template>
    <AdminLayout title="Layanan" subtitle="Kelola layanan mekanikal elektrikal beserta cakupan pekerjaannya.">
        <template #actions>
            <button type="button" class="btn-primary btn-sm" @click="openCreate"><i class="pi pi-plus text-xs" /> Tambah Layanan</button>
        </template>

        <div class="admin-card table-card">
            <AdminTableToolbar
                v-model:search="search"
                v-model:perPage="perPage"
                placeholder="Cari layanan..."
                :count="services.length"
                unit="layanan"
            />

            <DataTable
                :key="perPage"
                :value="services"
                :global-filter="search"
                :global-filter-fields="['title', 'short_description', 'description']"
                data-key="id"
                paginator
                :rows="perPage"
                paginator-template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
                current-page-report-template="{first}–{last} dari {totalRecords}"
                striped-rows
                scrollable
                table-style="min-width: 56rem"
            >
                <Column header="Layanan" sortable field="title" style="min-width: 20rem">
                    <template #body="{ data }">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                <i :class="data.icon || 'pi pi-wrench'" class="text-lg" />
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ data.title }}</p>
                                <p class="line-clamp-1 text-xs text-ink-400">{{ data.short_description || '—' }}</p>
                            </div>
                        </div>
                    </template>
                </Column>
                <Column header="Cakupan" style="min-width: 9rem">
                    <template #body="{ data }">
                        <Tag :value="`${data.items?.length || 0} item`" severity="info" />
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
                    <div class="py-10 text-center text-sm text-ink-400">Belum ada layanan.</div>
                </template>
            </DataTable>
        </div>

        <Dialog v-model:visible="dialog" modal :header="editing ? 'Edit Layanan' : 'Tambah Layanan'" :style="{ width: '46rem' }" :breakpoints="{ '768px': '95vw' }">
            <form class="space-y-4" @submit.prevent="submit">
                <div class="grid gap-4 sm:grid-cols-[1fr_14rem]">
                    <div>
                        <label class="field-label">Nama Layanan <span class="text-red-500">*</span></label>
                        <InputText v-model="form.title" class="w-full" placeholder="Contoh: Instalasi Penerangan" :invalid="!!form.errors.title" />
                        <p v-if="form.errors.title" class="field-error">{{ form.errors.title }}</p>
                    </div>
                    <div>
                        <label class="field-label">Ikon</label>
                        <Select
                            v-model="form.icon"
                            :options="iconOptions"
                            filter
                            editable
                            placeholder="Pilih ikon"
                            class="w-full"
                        >
                            <template #option="{ option }">
                                <span class="flex items-center gap-2"><i :class="option" /> {{ option.replace('pi pi-', '') }}</span>
                            </template>
                            <template #value="{ value }">
                                <span v-if="value" class="flex items-center gap-2"><i :class="value" /> {{ value.replace('pi pi-', '') }}</span>
                                <span v-else class="text-ink-400">Pilih ikon</span>
                            </template>
                        </Select>
                        <p v-if="form.errors.icon" class="field-error">{{ form.errors.icon }}</p>
                    </div>
                </div>

                <div>
                    <label class="field-label">Deskripsi Singkat</label>
                    <InputText v-model="form.short_description" class="w-full" placeholder="Ringkasan singkat layanan" :invalid="!!form.errors.short_description" />
                    <p v-if="form.errors.short_description" class="field-error">{{ form.errors.short_description }}</p>
                </div>

                <div>
                    <label class="field-label">Deskripsi Lengkap</label>
                    <Textarea v-model="form.description" rows="3" class="w-full" placeholder="Penjelasan lengkap layanan" :invalid="!!form.errors.description" />
                    <p v-if="form.errors.description" class="field-error">{{ form.errors.description }}</p>
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <label class="field-label !mb-0">Cakupan Pekerjaan</label>
                        <button type="button" class="btn-outline btn-sm" @click="addItem"><i class="pi pi-plus text-xs" /> Tambah Item</button>
                    </div>
                    <div class="space-y-2">
                        <div v-for="(item, index) in form.items" :key="index" class="flex items-center gap-2">
                            <InputText v-model="form.items[index]" class="w-full" :placeholder="`Item pekerjaan ${index + 1}`" />
                            <Button icon="pi pi-times" text rounded size="small" severity="danger" aria-label="Hapus item" @click="removeItem(index)" />
                        </div>
                    </div>
                    <p v-if="form.errors.items" class="field-error">{{ form.errors.items }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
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
