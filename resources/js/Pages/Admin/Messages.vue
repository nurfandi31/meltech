<script setup>
import { computed, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { useConfirm } from 'primevue/useconfirm';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import AdminTableToolbar from '../../Components/Admin/AdminTableToolbar.vue';

const props = defineProps({
    messages: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({}) },
    unread: { type: Number, default: 0 },
});

const confirm = useConfirm();
const dialog = ref(false);
const selectedId = ref(null);
const search = ref('');
const perPage = ref(8);
const first = ref(0);

const status = computed(() => props.filters.status || 'all');

const filteredMessages = computed(() => {
    const keyword = search.value.trim().toLowerCase();

    if (!keyword) {
        return props.messages;
    }

    return props.messages.filter((message) => [
        message.name, message.email, message.phone, message.subject, message.message,
    ].join(' ').toLowerCase().includes(keyword));
});

const visibleMessages = computed(() => filteredMessages.value.slice(first.value, first.value + perPage.value));

watch([search, perPage], () => {
    first.value = 0;
});

const selected = computed(() => props.messages.find((message) => message.id === selectedId.value) || null);

const filters = [
    { label: 'Semua', value: 'all' },
    { label: 'Belum Dibaca', value: 'unread' },
    { label: 'Sudah Dibaca', value: 'read' },
];

function applyFilter(value) {
    router.get('/admin/messages', value === 'all' ? {} : { status: value }, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function open(message) {
    selectedId.value = message.id;
    dialog.value = true;
}

function close() {
    dialog.value = false;
    selectedId.value = null;
}

function toggleRead(message) {
    router.patch(`/admin/messages/${message.id}/toggle`, {}, { preserveScroll: true });
}

function destroy(message) {
    confirm.require({
        message: `Hapus pesan dari "${message.name}"?`,
        header: 'Konfirmasi Hapus',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Hapus',
        rejectClass: 'btn-outline btn-sm',
        acceptClass: 'btn-primary btn-sm !bg-red-600 hover:!bg-red-700',
        accept: () => {
            router.delete(`/admin/messages/${message.id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    if (selected.value?.id === message.id) close();
                },
            });
        },
    });
}

function formatDate(value) {
    if (!value) return '—';
    return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit',
    }).format(new Date(value));
}

function initials(name) {
    return (name || '?')
        .split(' ')
        .map((part) => part.charAt(0))
        .slice(0, 2)
        .join('')
        .toUpperCase();
}
</script>

<template>
    <AdminLayout title="Pesan Masuk" subtitle="Pesan yang dikirim melalui formulir kontak website.">
        <div class="admin-card mb-4">
            <AdminTableToolbar
                v-model:search="search"
                v-model:perPage="perPage"
                placeholder="Cari pesan, nama, atau email..."
                :count="filteredMessages.length"
                unit="pesan"
            />
        </div>

        <div class="mb-4 flex flex-wrap items-center gap-2">
            <button
                v-for="item in filters"
                :key="item.value"
                type="button"
                class="btn-sm"
                :class="status === item.value ? 'btn-primary' : 'btn-outline'"
                @click="applyFilter(item.value)"
            >
                {{ item.label }}
                <span v-if="item.value === 'unread' && unread" class="ml-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-white/25 px-1 text-[10px] font-bold">
                    {{ unread }}
                </span>
            </button>
        </div>

        <div v-if="visibleMessages.length" class="space-y-3">
            <article
                v-for="message in visibleMessages"
                :key="message.id"
                class="admin-card cursor-pointer p-4 transition hover:border-brand-200 hover:shadow-md sm:p-5"
                :class="{ '!border-brand-200 !bg-brand-50/40': !message.is_read }"
                @click="open(message)"
            >
                <div class="flex items-start gap-3">
                    <Avatar :label="initials(message.name)" shape="circle" class="!bg-brand-100 !text-sm !font-bold !text-brand-700" />
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-bold text-ink-900">{{ message.name }}</p>
                            <Tag v-if="!message.is_read" value="Baru" severity="warn" />
                            <span class="text-xs text-ink-400">{{ formatDate(message.created_at) }}</span>
                        </div>
                        <p class="mt-0.5 truncate text-xs text-ink-400">{{ message.email }}<span v-if="message.phone"> · {{ message.phone }}</span></p>
                        <p class="mt-2 text-sm font-semibold text-ink-700">{{ message.subject || 'Tanpa subjek' }}</p>
                        <p class="mt-1 line-clamp-2 text-sm text-ink-500">{{ message.message }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-1" @click.stop>
                        <Button
                            :icon="message.is_read ? 'pi pi-envelope' : 'pi pi-check'"
                            text
                            rounded
                            size="small"
                            severity="secondary"
                            v-tooltip.top="message.is_read ? 'Tandai belum dibaca' : 'Tandai sudah dibaca'"
                            @click="toggleRead(message)"
                        />
                        <Button icon="pi pi-trash" text rounded size="small" severity="danger" v-tooltip.top="'Hapus'" @click="destroy(message)" />
                    </div>
                </div>
            </article>
        </div>

        <div v-else class="admin-card flex flex-col items-center justify-center gap-3 py-16 text-center">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-ink-100 text-ink-400">
                <i class="pi pi-inbox text-2xl" />
            </div>
            <p class="font-semibold text-ink-700">{{ search ? 'Pesan tidak ditemukan' : 'Tidak ada pesan' }}</p>
            <p class="max-w-sm text-sm text-ink-400">{{ search ? 'Coba kata kunci lain.' : 'Pesan dari pengunjung website akan muncul di sini.' }}</p>
        </div>

        <div v-if="filteredMessages.length > perPage" class="mt-4 flex justify-end">
            <Paginator
                v-model:first="first"
                :rows="perPage"
                :total-records="filteredMessages.length"
                template="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink"
            />
        </div>

        <Dialog v-model:visible="dialog" modal header="Detail Pesan" :style="{ width: '38rem' }" :breakpoints="{ '768px': '95vw' }">
            <div v-if="selected" class="space-y-4">
                <div class="flex items-start gap-3">
                    <Avatar :label="initials(selected.name)" shape="circle" class="!bg-brand-100 !text-base !font-bold !text-brand-700" />
                    <div class="min-w-0 flex-1">
                        <p class="font-bold text-ink-900">{{ selected.name }}</p>
                        <p class="text-xs text-ink-400">{{ formatDate(selected.created_at) }}</p>
                        <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-ink-500">
                            <span class="inline-flex items-center gap-1"><i class="pi pi-envelope text-[10px]" /> {{ selected.email }}</span>
                            <span v-if="selected.phone" class="inline-flex items-center gap-1"><i class="pi pi-phone text-[10px]" /> {{ selected.phone }}</span>
                        </div>
                    </div>
                    <Tag :value="selected.is_read ? 'Sudah dibaca' : 'Belum dibaca'" :severity="selected.is_read ? 'success' : 'warn'" />
                </div>

                <Divider class="!my-2" />

                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-ink-400">Subjek</p>
                    <p class="mt-1 text-sm font-semibold text-ink-800">{{ selected.subject || 'Tanpa subjek' }}</p>
                </div>

                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-ink-400">Pesan</p>
                    <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-ink-700">{{ selected.message }}</p>
                </div>
            </div>

            <template #footer>
                <div class="flex flex-wrap justify-end gap-2">
                    <a v-if="selected" :href="`mailto:${selected.email}?subject=Re: ${encodeURIComponent(selected.subject || 'Pesan Anda')}`" class="btn-outline btn-sm">
                        <i class="pi pi-reply text-xs" /> Balas via Email
                    </a>
                    <button v-if="selected" type="button" class="btn-outline btn-sm" @click="toggleRead(selected)">
                        <i :class="selected.is_read ? 'pi pi-envelope' : 'pi pi-check'" /> {{ selected.is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca' }}
                    </button>
                    <button type="button" class="btn-primary btn-sm" @click="close">Tutup</button>
                </div>
            </template>
        </Dialog>
    </AdminLayout>
</template>
