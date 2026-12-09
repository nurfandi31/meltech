<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';
import FileField from '../../Components/Admin/FileField.vue';

const props = defineProps({
    members: { type: Array, default: () => [] },
});

const confirm = useConfirm();
const search = ref('');
const perPage = ref(8);
const dialog = ref(false);
const editing = ref(null);

const tierOptions = [
    { label: 'Direktur', value: 1 },
    { label: 'Manajemen', value: 2 },
    { label: 'Divisi', value: 3 },
];

const form = useForm({
    name: '',
    position: '',
    tier: 2,
    is_active: true,
    sort: 0,
    photo: null,
});

function tierLabel(value) {
    return tierOptions.find((item) => item.value === Number(value))?.label || 'Manajemen';
}

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.tier = 2;
    form.is_active = true;
    form.sort = props.members.length + 1;
    dialog.value = true;
}

function openEdit(member) {
    editing.value = member;
    form.clearErrors();
    form.name = member.name;
    form.position = member.position;
    form.tier = Number(member.tier) || 2;
    form.is_active = member.is_active;
    form.sort = member.sort || 0;
    form.photo = null;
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

    form.post(editing.value ? `/admin/organization/${editing.value.id}` : '/admin/organization', options);
}

function destroy(member) {
    confirm.require({
        message: `Hapus "${member.name}" dari struktur organisasi?`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        rejectClass: 'btn-outline btn-sm',
        acceptClass: 'btn-primary btn-sm !bg-red-600 hover:!bg-red-700',
        accept: () => router.delete(`/admin/organization/${member.id}`, { preserveScroll: true }),
    });
}
</script>

<template>
    <AdminLayout title="Struktur Organisasi" subtitle="Kelola susunan pengurus dan divisi yang tampil di halaman Tentang Kami.">
        <template #actions>
            <button type="button" class="btn-primary btn-sm" @click="openCreate"><i class="pi pi-plus text-xs" /> Tambah Anggota</button>
        </template>

        <div class="admin-card table-card">
            <AdminTableToolbar
                v-model:search="search"
                v-model:perPage="perPage"
                placeholder="Cari anggota atau posisi..."
                :count="members.length"
                unit="anggota"
            />

            <DataTable
                :key="perPage"
                :value="members"
                :global-filter="search"
                :global-filter-fields="['name', 'position']"
                data-key="id"
                paginator
                :rows="perPage"
                paginator-template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
                current-page-report-template="{first}–{last} dari {totalRecords}"
                striped-rows
                scrollable
                table-style="min-width: 52rem"
            >
                <Column header="Anggota" sortable field="name" style="min-width: 20rem">
                    <template #body="{ data }">
                        <div class="flex items-center gap-3">
                            <Avatar v-if="data.photo_url" :image="data.photo_url" shape="circle" size="large" />
                            <Avatar v-else :label="data.initials" shape="circle" size="large" class="!bg-brand-100 !text-sm !font-bold !text-brand-700" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ data.name }}</p>
                                <p class="truncate text-xs text-ink-400">{{ data.position }}</p>
                            </div>
                        </div>
                    </template>
                </Column>
                <Column header="Tingkat" style="width: 10rem">
                    <template #body="{ data }">
                        <Tag
                            :value="tierLabel(data.tier)"
                            :severity="Number(data.tier) === 1 ? 'warn' : Number(data.tier) === 2 ? 'info' : 'secondary'"
                        />
                    </template>
                </Column>
                <Column header="Status" style="width: 8rem">
                    <template #body="{ data }">
                        <Tag :value="data.is_active ? 'Tampil' : 'Nonaktif'" :severity="data.is_active ? 'success' : 'danger'" />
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
                    <div class="py-10 text-center text-sm text-ink-400">Belum ada anggota struktur organisasi.</div>
                </template>
            </DataTable>
        </div>

        <Dialog v-model:visible="dialog" modal :header="editing ? 'Edit Anggota' : 'Tambah Anggota'" :style="{ width: '38rem' }" :breakpoints="{ '768px': '95vw' }">
            <form class="space-y-4" @submit.prevent="submit">
                <div>
                    <label class="field-label">Nama Lengkap <span class="text-red-500">*</span></label>
                    <InputText v-model="form.name" class="w-full" placeholder="Nama anggota / tim" :invalid="!!form.errors.name" />
                    <p v-if="form.errors.name" class="field-error">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="field-label">Jabatan / Divisi <span class="text-red-500">*</span></label>
                    <InputText v-model="form.position" class="w-full" placeholder="Contoh: Divisi Desain" :invalid="!!form.errors.position" />
                    <p v-if="form.errors.position" class="field-error">{{ form.errors.position }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Tingkat <span class="text-red-500">*</span></label>
                        <Select v-model="form.tier" :options="tierOptions" option-label="label" option-value="value" class="w-full" :invalid="!!form.errors.tier" />
                        <p class="field-hint">Direktur di atas, Manajemen di tengah, Divisi di bawah.</p>
                        <p v-if="form.errors.tier" class="field-error">{{ form.errors.tier }}</p>
                    </div>
                    <div>
                        <label class="field-label">Urutan</label>
                        <InputNumber v-model="form.sort" :min="0" :use-grouping="false" fluid />
                        <p v-if="form.errors.sort" class="field-error">{{ form.errors.sort }}</p>
                    </div>
                </div>

                <FileField :key="editing?.id || 'new'" label="Foto (opsional)" :current="editing?.photo_url" @update:file="form.photo = $event" />
                <p v-if="form.errors.photo" class="field-error">{{ form.errors.photo }}</p>

                <label class="flex items-center gap-2 text-sm font-medium text-ink-700">
                    <ToggleSwitch v-model="form.is_active" /> Tampilkan di website
                </label>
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
