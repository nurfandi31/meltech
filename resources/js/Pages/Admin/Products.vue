<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';
import FileField from '../../Components/Admin/FileField.vue';

const props = defineProps({
    products: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
});

const confirm = useConfirm();
const search = ref(props.filters.q || '');
const perPage = ref(8);
const dialog = ref(false);
const editing = ref(null);

const form = useForm({
    name: '',
    brand: '',
    description: '',
    specifications: '',
    price: null,
    unit: '',
    is_active: true,
    is_featured: false,
    sort: 0,
    image: null,
    brochure: null,
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.is_active = true;
    form.is_featured = false;
    form.sort = props.products.length + 1;
    dialog.value = true;
}

function openEdit(product) {
    editing.value = product;
    form.clearErrors();
    form.name = product.name;
    form.brand = product.brand || '';
    form.description = product.description || '';
    form.specifications = product.specifications || '';
    form.price = product.price !== null ? Number(product.price) : null;
    form.unit = product.unit || '';
    form.is_active = product.is_active;
    form.is_featured = product.is_featured;
    form.sort = product.sort || 0;
    form.image = null;
    form.brochure = null;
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

    form.post(editing.value ? `/admin/products/${editing.value.id}` : '/admin/products', options);
}

function destroy(product) {
    confirm.require({
        message: `Hapus produk "${product.name}"? Tindakan ini tidak dapat dibatalkan.`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        rejectClass: 'btn-outline btn-sm',
        acceptClass: 'btn-primary btn-sm !bg-red-600 hover:!bg-red-700',
        accept: () => router.delete(`/admin/products/${product.id}`, { preserveScroll: true }),
    });
}

function rupiah(value) {
    if (value === null || value === undefined) return '—';
    return 'Rp ' + Number(value).toLocaleString('id-ID');
}
</script>

<template>
    <AdminLayout title="Produk" subtitle="Kelola katalog produk dan merek yang ditampilkan di website.">
        <template #actions>
            <button type="button" class="btn-primary btn-sm" @click="openCreate"><i class="pi pi-plus text-xs" /> Tambah Produk</button>
        </template>

        <div class="admin-card table-card">
            <AdminTableToolbar
                v-model:search="search"
                v-model:perPage="perPage"
                placeholder="Cari produk..."
                :count="products.length"
                unit="produk"
            />

            <DataTable
                :key="perPage"
                :value="products"
                :global-filter="search"
                :global-filter-fields="['name', 'brand']"
                data-key="id"
                paginator
                :rows="perPage"
                paginator-template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
                current-page-report-template="{first}–{last} dari {totalRecords}"
                striped-rows
                scrollable
                table-style="min-width: 56rem"
            >
                <Column header="Produk" sortable field="name" style="min-width: 16rem">
                    <template #body="{ data }">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-ink-100 bg-ink-50 p-1">
                                <img v-if="data.image_url" :src="data.image_url" :alt="data.name" class="h-full w-full object-contain" />
                                <i v-else class="pi pi-box text-ink-400" />
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ data.name }}</p>
                                <p class="truncate text-xs text-ink-400">{{ data.brand || 'Tanpa merek' }}</p>
                            </div>
                        </div>
                    </template>
                </Column>
                <Column header="Harga" style="min-width: 9rem">
                    <template #body="{ data }">
                        <span class="text-sm font-semibold text-ink-700">{{ rupiah(data.price) }}</span>
                        <span v-if="data.unit" class="text-xs text-ink-400"> / {{ data.unit }}</span>
                    </template>
                </Column>
                <Column header="Status" style="min-width: 8rem">
                    <template #body="{ data }">
                        <Tag :value="data.is_active ? 'Aktif' : 'Nonaktif'" :severity="data.is_active ? 'success' : 'danger'" />
                        <Tag v-if="data.is_featured" value="Unggulan" severity="warn" class="ml-1" />
                    </template>
                </Column>
                <Column header="Urutan" field="sort" sortable style="width: 6rem" />
                <Column header="Aksi" style="width: 8rem" frozen align-frozen="right">
                    <template #body="{ data }">
                        <div class="flex items-center gap-1">
                            <Button icon="pi pi-pencil" text rounded size="small" severity="secondary" @click="openEdit(data)" />
                            <Button icon="pi pi-trash" text rounded size="small" severity="danger" @click="destroy(data)" />
                        </div>
                    </template>
                </Column>
                <template #empty>
                    <div class="py-10 text-center text-sm text-ink-400">Belum ada produk. Klik "Tambah Produk".</div>
                </template>
            </DataTable>
        </div>

        <Dialog v-model:visible="dialog" modal :header="editing ? 'Edit Produk' : 'Tambah Produk'" :style="{ width: '44rem' }" :breakpoints="{ '768px': '95vw' }">
            <form class="space-y-4" @submit.prevent="submit">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Nama Produk <span class="text-red-500">*</span></label>
                        <InputText v-model="form.name" class="w-full" placeholder="Nama produk" :invalid="!!form.errors.name" />
                        <p v-if="form.errors.name" class="field-error">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label class="field-label">Merek</label>
                        <InputText v-model="form.brand" class="w-full" placeholder="Merek / pabrikan" :invalid="!!form.errors.brand" />
                        <p v-if="form.errors.brand" class="field-error">{{ form.errors.brand }}</p>
                    </div>
                </div>

                <div>
                    <label class="field-label">Deskripsi</label>
                    <Textarea v-model="form.description" rows="3" class="w-full" placeholder="Deskripsi singkat produk" :invalid="!!form.errors.description" />
                    <p v-if="form.errors.description" class="field-error">{{ form.errors.description }}</p>
                </div>

                <div>
                    <label class="field-label">Spesifikasi / Cakupan</label>
                    <Textarea v-model="form.specifications" rows="2" class="w-full" placeholder="Contoh: MCB, MCCB, ACB" :invalid="!!form.errors.specifications" />
                    <p v-if="form.errors.specifications" class="field-error">{{ form.errors.specifications }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label class="field-label">Harga (Rupiah)</label>
                        <InputNumber
                            v-model="form.price"
                            mode="currency"
                            currency="IDR"
                            locale="id-ID"
                            :min="0"
                            :min-fraction-digits="0"
                            :max-fraction-digits="0"
                            placeholder="0"
                            fluid
                            :invalid="!!form.errors.price"
                        />
                        <p class="field-hint">Kosongkan bila harga menyesuaikan kebutuhan.</p>
                        <p v-if="form.errors.price" class="field-error">{{ form.errors.price }}</p>
                    </div>
                    <div>
                        <label class="field-label">Satuan</label>
                        <InputText v-model="form.unit" class="w-full" placeholder="unit, set" :invalid="!!form.errors.unit" />
                        <p v-if="form.errors.unit" class="field-error">{{ form.errors.unit }}</p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <FileField label="Gambar Produk" :current="editing?.image_url" @update:file="form.image = $event" />
                    <FileField
                        label="Brosur (PDF)"
                        accept=".pdf,.doc,.docx"
                        :current="null"
                        hint="PDF/DOC maksimal 10 MB."
                        @update:file="form.brochure = $event"
                    />
                </div>
                <p v-if="form.errors.image" class="field-error">{{ form.errors.image }}</p>
                <p v-if="form.errors.brochure" class="field-error">{{ form.errors.brochure }}</p>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="field-label">Urutan</label>
                        <InputNumber v-model="form.sort" :min="0" :use-grouping="false" fluid />
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center gap-2 text-sm font-medium text-ink-700">
                            <ToggleSwitch v-model="form.is_active" /> Aktif
                        </label>
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center gap-2 text-sm font-medium text-ink-700">
                            <ToggleSwitch v-model="form.is_featured" /> Unggulan
                        </label>
                    </div>
                </div>
            </form>

            <template #footer>
                <div class="flex justify-end gap-2">
                    <button type="button" class="btn-outline btn-sm" @click="close">Batal</button>
                    <button type="button" class="btn-primary btn-sm" :disabled="form.processing" @click="submit">
                        <i :class="form.processing ? 'pi pi-spin pi-spinner' : 'pi pi-save'" />
                        {{ editing ? 'Simpan Perubahan' : 'Simpan Produk' }}
                    </button>
                </div>
            </template>
        </Dialog>
    </AdminLayout>
</template>
