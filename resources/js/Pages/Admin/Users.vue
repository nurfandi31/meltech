<script setup>
import { ref } from 'vue';
import { router, useForm, usePage } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';

const props = defineProps({
    users: { type: Array, default: () => [] },
});

const page = usePage();
const confirm = useConfirm();
const search = ref('');
const perPage = ref(8);
const dialog = ref(false);
const editing = ref(null);

const roleOptions = [
    { label: 'Administrator', value: 'admin' },
    { label: 'Editor', value: 'editor' },
];

const form = useForm({
    name: '',
    username: '',
    email: '',
    password: '',
    role: 'editor',
    is_active: true,
});

function currentUserId() {
    return page.props.auth?.user?.id;
}

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    form.role = 'editor';
    form.is_active = true;
    dialog.value = true;
}

function openEdit(user) {
    editing.value = user;
    form.clearErrors();
    form.name = user.name;
    form.username = user.username;
    form.email = user.email || '';
    form.password = '';
    form.role = user.role || 'editor';
    form.is_active = user.is_active;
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
        preserveScroll: true,
        onSuccess: () => close(),
    };

    form.transform((data) => (editing.value ? { ...data, _method: 'put' } : data));

    form.post(editing.value ? `/admin/users/${editing.value.id}` : '/admin/users', options);
}

function destroy(user) {
    confirm.require({
        message: `Hapus pengguna "${user.name}"?`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        rejectClass: 'btn-outline btn-sm',
        acceptClass: 'btn-primary btn-sm !bg-red-600 hover:!bg-red-700',
        accept: () => router.delete(`/admin/users/${user.id}`, { preserveScroll: true }),
    });
}

function formatDate(value) {
    if (!value) return '—';
    return new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }).format(new Date(value));
}
</script>

<template>
    <AdminLayout title="Pengguna" subtitle="Kelola akun yang dapat mengakses panel administrasi.">
        <template #actions>
            <button type="button" class="btn-primary btn-sm" @click="openCreate"><i class="pi pi-plus text-xs" /> Tambah Pengguna</button>
        </template>

        <div class="admin-card table-card">
            <AdminTableToolbar
                v-model:search="search"
                v-model:perPage="perPage"
                placeholder="Cari pengguna..."
                :count="users.length"
                unit="pengguna"
            />

            <DataTable
                :key="perPage"
                :value="users"
                :global-filter="search"
                :global-filter-fields="['name', 'username', 'email', 'role']"
                data-key="id"
                paginator
                :rows="perPage"
                paginator-template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
                current-page-report-template="{first}–{last} dari {totalRecords}"
                striped-rows
                scrollable
                table-style="min-width: 52rem"
            >
                <Column header="Pengguna" sortable field="name" style="min-width: 16rem">
                    <template #body="{ data }">
                        <div class="flex items-center gap-3">
                            <Avatar :label="data.name.charAt(0).toUpperCase()" shape="circle" class="!bg-brand-100 !text-sm !font-bold !text-brand-700" />
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-ink-900">
                                    {{ data.name }}
                                    <Tag v-if="data.id === currentUserId()" value="Anda" severity="info" class="ml-1" />
                                </p>
                                <p class="truncate text-xs text-ink-400">@{{ data.username }}</p>
                            </div>
                        </div>
                    </template>
                </Column>
                <Column header="Email" field="email" style="min-width: 14rem">
                    <template #body="{ data }">
                        <span class="text-sm text-ink-500">{{ data.email || '—' }}</span>
                    </template>
                </Column>
                <Column header="Peran" style="width: 9rem">
                    <template #body="{ data }">
                        <Tag :value="data.role === 'admin' ? 'Administrator' : 'Editor'" :severity="data.role === 'admin' ? 'info' : 'secondary'" />
                    </template>
                </Column>
                <Column header="Status" style="width: 8rem">
                    <template #body="{ data }">
                        <Tag :value="data.is_active ? 'Aktif' : 'Nonaktif'" :severity="data.is_active ? 'success' : 'danger'" />
                    </template>
                </Column>
                <Column header="Dibuat" style="width: 9rem">
                    <template #body="{ data }">
                        <span class="text-xs text-ink-400">{{ formatDate(data.created_at) }}</span>
                    </template>
                </Column>
                <Column header="Aksi" style="width: 8rem">
                    <template #body="{ data }">
                        <div class="flex items-center gap-1">
                            <Button icon="pi pi-pencil" text rounded size="small" severity="secondary" @click="openEdit(data)" />
                            <Button
                                icon="pi pi-trash"
                                text
                                rounded
                                size="small"
                                severity="danger"
                                :disabled="data.id === currentUserId()"
                                @click="destroy(data)"
                            />
                        </div>
                    </template>
                </Column>
                <template #empty>
                    <div class="py-10 text-center text-sm text-ink-400">Belum ada pengguna.</div>
                </template>
            </DataTable>
        </div>

        <Dialog v-model:visible="dialog" modal :header="editing ? 'Edit Pengguna' : 'Tambah Pengguna'" :style="{ width: '38rem' }" :breakpoints="{ '768px': '95vw' }">
            <form class="space-y-4" @submit.prevent="submit">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Nama Lengkap <span class="text-red-500">*</span></label>
                        <InputText v-model="form.name" class="w-full" placeholder="Nama pengguna" :invalid="!!form.errors.name" />
                        <p v-if="form.errors.name" class="field-error">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label class="field-label">Username <span class="text-red-500">*</span></label>
                        <InputText v-model="form.username" class="w-full" placeholder="username" :invalid="!!form.errors.username" />
                        <p v-if="form.errors.username" class="field-error">{{ form.errors.username }}</p>
                    </div>
                </div>

                <div>
                    <label class="field-label">Email</label>
                    <InputText v-model="form.email" type="email" class="w-full" placeholder="email@contoh.com" :invalid="!!form.errors.email" />
                    <p v-if="form.errors.email" class="field-error">{{ form.errors.email }}</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Peran <span class="text-red-500">*</span></label>
                        <Select v-model="form.role" :options="roleOptions" option-label="label" option-value="value" class="w-full" :invalid="!!form.errors.role" />
                        <p v-if="form.errors.role" class="field-error">{{ form.errors.role }}</p>
                    </div>
                    <div>
                        <label class="field-label">Status</label>
                        <div class="flex h-[2.65rem] items-center">
                            <label class="flex items-center gap-2 text-sm font-medium text-ink-700">
                                <ToggleSwitch v-model="form.is_active" /> Akun aktif
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="field-label">{{ editing ? 'Password Baru' : 'Password' }} <span v-if="!editing" class="text-red-500">*</span></label>
                    <Password v-model="form.password" toggle-mask :feedback="false" class="w-full" input-class="w-full" placeholder="Minimal 5 karakter" :invalid="!!form.errors.password" />
                    <p v-if="editing" class="field-hint">Biarkan kosong jika tidak ingin mengubah password.</p>
                    <p v-if="form.errors.password" class="field-error">{{ form.errors.password }}</p>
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
