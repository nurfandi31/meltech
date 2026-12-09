<script setup>
import { computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import PublicLayout from '../Components/Public/PublicLayout.vue';
import PageHero from '../Components/Public/PageHero.vue';

const page = usePage();
const profile = computed(() => page.props.profile || {});

const form = useForm({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: '',
});

function submit() {
    form.post('/kontak', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}

const whatsapp = computed(() => {
    const digits = (profile.value.whatsapp || profile.value.phone || '').replace(/\D/g, '');
    if (!digits) return null;
    return `https://wa.me/${digits.startsWith('0') ? '62' + digits.slice(1) : digits}`;
});
</script>

<template>
    <PublicLayout>
        <PageHero
            eyebrow="Kontak"
            title="Mari diskusikan kebutuhan proyek Anda"
            description="Sampaikan kebutuhan Anda melalui formulir atau hubungi kami langsung. Tim kami siap membantu."
            :breadcrumb="[{ label: 'Kontak' }]"
        />

        <section class="section bg-white">
            <div class="container-page">
                <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
                    <div class="space-y-4">
                        <div class="card flex items-start gap-4 p-5">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                <i class="pi pi-map-marker" />
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wide text-ink-400">Alamat</p>
                                <p class="mt-1 text-sm font-medium leading-relaxed text-ink-700">{{ profile.address }}</p>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <a :href="profile.phone ? `tel:${profile.phone.replace(/\s/g, '')}` : '#'" class="card flex items-start gap-3 p-5 transition hover:border-brand-200">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                    <i class="pi pi-phone" />
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold uppercase tracking-wide text-ink-400">Telepon</p>
                                    <p class="mt-1 break-words text-sm font-semibold text-ink-700">{{ profile.phone }}</p>
                                </div>
                            </a>
                            <a :href="`mailto:${profile.email}`" class="card flex items-start gap-3 p-5 transition hover:border-brand-200">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-accent-500/10 text-accent-600">
                                    <i class="pi pi-envelope" />
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold uppercase tracking-wide text-ink-400">Email</p>
                                    <p class="mt-1 break-all text-sm font-semibold text-ink-700">{{ profile.email }}</p>
                                </div>
                            </a>
                        </div>

                        <div class="card p-5">
                            <p class="text-xs font-bold uppercase tracking-wide text-ink-400">Website</p>
                            <p class="mt-1 break-all text-sm font-semibold text-brand-700">{{ profile.website }}</p>
                        </div>

                        <a v-if="whatsapp" :href="whatsapp" target="_blank" rel="noopener" class="btn-primary w-full">
                            <i class="pi pi-whatsapp" /> Chat via WhatsApp
                        </a>

                        <div class="card overflow-hidden">
                            <iframe
                                v-if="profile.maps_embed"
                                :src="profile.maps_embed"
                                class="h-64 w-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Lokasi Meltech Solusindo"
                            />
                            <div v-else class="flex h-64 items-center justify-center bg-ink-50 text-sm text-ink-400">
                                <i class="pi pi-map mr-2" /> {{ profile.address }}
                            </div>
                        </div>
                    </div>

                    <div class="card p-7 sm:p-9">
                        <h2 class="heading-3">Kirim Pesan</h2>
                        <p class="mt-1 text-sm text-ink-500">Isi formulir berikut, kami akan segera menghubungi Anda.</p>

                        <form class="mt-6 space-y-4" @submit.prevent="submit">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="field-label">Nama <span class="text-red-500">*</span></label>
                                    <InputText v-model="form.name" class="w-full" placeholder="Nama lengkap" :invalid="!!form.errors.name" />
                                    <p v-if="form.errors.name" class="field-error">{{ form.errors.name }}</p>
                                </div>
                                <div>
                                    <label class="field-label">Email <span class="text-red-500">*</span></label>
                                    <InputText v-model="form.email" type="email" class="w-full" placeholder="nama@email.com" :invalid="!!form.errors.email" />
                                    <p v-if="form.errors.email" class="field-error">{{ form.errors.email }}</p>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="field-label">Telepon</label>
                                    <InputText v-model="form.phone" class="w-full" placeholder="08xxxxxxxxxx" :invalid="!!form.errors.phone" />
                                    <p v-if="form.errors.phone" class="field-error">{{ form.errors.phone }}</p>
                                </div>
                                <div>
                                    <label class="field-label">Subjek</label>
                                    <InputText v-model="form.subject" class="w-full" placeholder="Topik pesan" :invalid="!!form.errors.subject" />
                                    <p v-if="form.errors.subject" class="field-error">{{ form.errors.subject }}</p>
                                </div>
                            </div>

                            <div>
                                <label class="field-label">Pesan <span class="text-red-500">*</span></label>
                                <Textarea v-model="form.message" rows="5" class="w-full" placeholder="Tuliskan kebutuhan atau pertanyaan Anda..." :invalid="!!form.errors.message" />
                                <p v-if="form.errors.message" class="field-error">{{ form.errors.message }}</p>
                            </div>

                            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-xs text-ink-400">Data Anda hanya digunakan untuk keperluan komunikasi.</p>
                                <button type="submit" class="btn-primary" :disabled="form.processing">
                                    <i :class="form.processing ? 'pi pi-spin pi-spinner' : 'pi pi-send'" />
                                    {{ form.processing ? 'Mengirim...' : 'Kirim Pesan' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </PublicLayout>
</template>
