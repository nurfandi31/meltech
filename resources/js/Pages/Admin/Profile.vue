<script setup>
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../Components/Admin/AdminLayout.vue';
import ImageLayoutField from '../../Components/Admin/ImageLayoutField.vue';

const props = defineProps({
    profile: { type: Object, default: null },
});

const source = props.profile || {};
const current = computed(() => props.profile || {});
const socials = source.socials || {};

const form = useForm({
    name: source.name || '',
    tagline: source.tagline || '',
    about: source.about || '',
    vision: source.vision || '',
    mission: source.mission || '',
    founded_year: source.founded_year ? Number(source.founded_year) : null,
    address: source.address || '',
    phone: source.phone || '',
    whatsapp: source.whatsapp || '',
    email: source.email || '',
    website: source.website || '',
    bank: source.bank || '',
    maps_embed: source.maps_embed || '',
    socials: {
        facebook: socials.facebook || '',
        instagram: socials.instagram || '',
        linkedin: socials.linkedin || '',
        youtube: socials.youtube || '',
    },
    logo: null,
    logo_position: source.logo_position || 'center',
    logo_fit: source.logo_fit || 'contain',
    hero_image: null,
    hero_position: source.hero_position || 'center',
    hero_fit: source.hero_fit || 'cover',
    about_image: null,
    about_position: source.about_position || 'center',
    about_fit: source.about_fit || 'cover',
    org_image: null,
    org_position: source.org_position || 'center',
    org_fit: source.org_fit || 'contain',
});

function submit() {
    form.transform((data) => ({ ...data, _method: 'put' }));

    form.post('/admin/profil', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.logo = null;
            form.hero_image = null;
            form.about_image = null;
            form.org_image = null;
        },
    });
}
</script>

<template>
    <AdminLayout title="Profil Perusahaan" subtitle="Perbarui identitas, konten, dan aset visual perusahaan.">
        <template #actions>
            <button type="button" class="btn-primary btn-sm" :disabled="form.processing" @click="submit">
                <i :class="form.processing ? 'pi pi-spin pi-spinner' : 'pi pi-save'" /> Simpan Perubahan
            </button>
        </template>

        <form class="space-y-5" @submit.prevent="submit">
            <section class="admin-card p-5 sm:p-6">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i class="pi pi-building" /></span>
                    <div>
                        <h3 class="font-display text-base font-bold text-ink-900">Identitas Perusahaan</h3>
                        <p class="text-xs text-ink-400">Nama, tagline, dan tahun berdiri.</p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Nama Perusahaan <span class="text-red-500">*</span></label>
                        <InputText v-model="form.name" class="w-full" :invalid="!!form.errors.name" />
                        <p v-if="form.errors.name" class="field-error">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label class="field-label">Tahun Berdiri</label>
                        <InputNumber v-model="form.founded_year" :use-grouping="false" :min="1900" :max="2100" fluid />
                        <p v-if="form.errors.founded_year" class="field-error">{{ form.errors.founded_year }}</p>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="field-label">Tagline</label>
                    <InputText v-model="form.tagline" class="w-full" placeholder="Deskripsi singkat perusahaan" :invalid="!!form.errors.tagline" />
                    <p v-if="form.errors.tagline" class="field-error">{{ form.errors.tagline }}</p>
                </div>
            </section>

            <section class="admin-card p-5 sm:p-6">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i class="pi pi-align-left" /></span>
                    <div>
                        <h3 class="font-display text-base font-bold text-ink-900">Konten</h3>
                        <p class="text-xs text-ink-400">Tentang perusahaan, visi, dan misi.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="field-label">Tentang Perusahaan</label>
                        <Textarea v-model="form.about" rows="5" class="w-full" :invalid="!!form.errors.about" />
                        <p v-if="form.errors.about" class="field-error">{{ form.errors.about }}</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="field-label">Visi</label>
                            <Textarea v-model="form.vision" rows="4" class="w-full" :invalid="!!form.errors.vision" />
                            <p v-if="form.errors.vision" class="field-error">{{ form.errors.vision }}</p>
                        </div>
                        <div>
                            <label class="field-label">Misi</label>
                            <Textarea v-model="form.mission" rows="4" class="w-full" :invalid="!!form.errors.mission" />
                            <p v-if="form.errors.mission" class="field-error">{{ form.errors.mission }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="admin-card p-5 sm:p-6">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i class="pi pi-phone" /></span>
                    <div>
                        <h3 class="font-display text-base font-bold text-ink-900">Kontak &amp; Pembayaran</h3>
                        <p class="text-xs text-ink-400">Informasi yang tampil pada halaman kontak.</p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label">Telepon</label>
                        <InputText v-model="form.phone" class="w-full" :invalid="!!form.errors.phone" />
                        <p v-if="form.errors.phone" class="field-error">{{ form.errors.phone }}</p>
                    </div>
                    <div>
                        <label class="field-label">WhatsApp</label>
                        <InputText v-model="form.whatsapp" class="w-full" placeholder="62812xxxxxxx" :invalid="!!form.errors.whatsapp" />
                        <p v-if="form.errors.whatsapp" class="field-error">{{ form.errors.whatsapp }}</p>
                    </div>
                    <div>
                        <label class="field-label">Email</label>
                        <InputText v-model="form.email" type="email" class="w-full" :invalid="!!form.errors.email" />
                        <p v-if="form.errors.email" class="field-error">{{ form.errors.email }}</p>
                    </div>
                    <div>
                        <label class="field-label">Website</label>
                        <InputText v-model="form.website" class="w-full" :invalid="!!form.errors.website" />
                        <p v-if="form.errors.website" class="field-error">{{ form.errors.website }}</p>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="field-label">Alamat</label>
                    <Textarea v-model="form.address" rows="2" class="w-full" :invalid="!!form.errors.address" />
                    <p v-if="form.errors.address" class="field-error">{{ form.errors.address }}</p>
                </div>

                <div class="mt-4">
                    <label class="field-label">Rekening Pembayaran</label>
                    <Textarea v-model="form.bank" rows="2" class="w-full" :invalid="!!form.errors.bank" />
                    <p v-if="form.errors.bank" class="field-error">{{ form.errors.bank }}</p>
                </div>

                <div class="mt-4">
                    <label class="field-label">Google Maps Embed URL</label>
                    <Textarea v-model="form.maps_embed" rows="2" class="w-full" placeholder="https://www.google.com/maps?q=...&output=embed" :invalid="!!form.errors.maps_embed" />
                    <p class="field-hint">Gunakan tautan embed Google Maps (diakhiri &amp;output=embed).</p>
                    <p v-if="form.errors.maps_embed" class="field-error">{{ form.errors.maps_embed }}</p>
                </div>
            </section>

            <section class="admin-card p-5 sm:p-6">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i class="pi pi-share-alt" /></span>
                    <div>
                        <h3 class="font-display text-base font-bold text-ink-900">Media Sosial</h3>
                        <p class="text-xs text-ink-400">Tautan sosial media perusahaan.</p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="field-label"><i class="pi pi-facebook mr-1" /> Facebook</label>
                        <InputText v-model="form.socials.facebook" class="w-full" placeholder="https://facebook.com/..." />
                    </div>
                    <div>
                        <label class="field-label"><i class="pi pi-instagram mr-1" /> Instagram</label>
                        <InputText v-model="form.socials.instagram" class="w-full" placeholder="https://instagram.com/..." />
                    </div>
                    <div>
                        <label class="field-label"><i class="pi pi-linkedin mr-1" /> LinkedIn</label>
                        <InputText v-model="form.socials.linkedin" class="w-full" placeholder="https://linkedin.com/..." />
                    </div>
                    <div>
                        <label class="field-label"><i class="pi pi-youtube mr-1" /> YouTube</label>
                        <InputText v-model="form.socials.youtube" class="w-full" placeholder="https://youtube.com/..." />
                    </div>
                </div>
            </section>

            <section class="admin-card p-5 sm:p-6">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600"><i class="pi pi-image" /></span>
                    <div>
                        <h3 class="font-display text-base font-bold text-ink-900">Aset Visual</h3>
                        <p class="text-xs text-ink-400">Logo, gambar hero, tentang, dan gambar cadangan struktur organisasi.</p>
                    </div>
                </div>

                <div class="grid gap-4 xl:grid-cols-2">
                    <ImageLayoutField
                        label="Logo"
                        :current="current.logo_url"
                        aspect="96 / 44"
                        hint="Logo tampil di header, footer, dan halaman login. Atur fokus agar bagian penting tidak terpotong."
                        v-model:position="form.logo_position"
                        v-model:fit="form.logo_fit"
                        @update:file="form.logo = $event"
                    />
                    <ImageLayoutField
                        label="Gambar Hero"
                        :current="current.hero_image_url"
                        aspect="16 / 9"
                        hint="Gambar utama di beranda dan halaman login. JPG/PNG/WEBP. Maks. 8 MB."
                        v-model:position="form.hero_position"
                        v-model:fit="form.hero_fit"
                        @update:file="form.hero_image = $event"
                    />
                    <ImageLayoutField
                        label="Gambar Tentang"
                        :current="current.about_image_url"
                        aspect="4 / 3"
                        hint="Gambar pada bagian Tentang Kami. JPG/PNG/WEBP. Maks. 8 MB."
                        v-model:position="form.about_position"
                        v-model:fit="form.about_fit"
                        @update:file="form.about_image = $event"
                    />
                    <ImageLayoutField
                        label="Gambar Struktur (cadangan)"
                        :current="current.org_image_url"
                        aspect="4 / 3"
                        hint="Dipakai hanya jika belum ada anggota struktur. JPG/PNG/WEBP. Maks. 8 MB."
                        v-model:position="form.org_position"
                        v-model:fit="form.org_fit"
                        @update:file="form.org_image = $event"
                    />
                </div>
                <p v-if="form.errors.logo" class="field-error">{{ form.errors.logo }}</p>
                <p v-if="form.errors.logo_position || form.errors.logo_fit" class="field-error">Pengaturan tampilan logo tidak valid.</p>
                <p v-if="form.errors.hero_image" class="field-error">{{ form.errors.hero_image }}</p>
                <p v-if="form.errors.hero_position || form.errors.hero_fit" class="field-error">Pengaturan tampilan gambar hero tidak valid.</p>
                <p v-if="form.errors.about_image" class="field-error">{{ form.errors.about_image }}</p>
                <p v-if="form.errors.about_position || form.errors.about_fit" class="field-error">Pengaturan tampilan gambar tentang tidak valid.</p>
                <p v-if="form.errors.org_image" class="field-error">{{ form.errors.org_image }}</p>
                <p v-if="form.errors.org_position || form.errors.org_fit" class="field-error">Pengaturan tampilan gambar struktur tidak valid.</p>
            </section>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary" :disabled="form.processing">
                    <i :class="form.processing ? 'pi pi-spin pi-spinner' : 'pi pi-save'" />
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                </button>
            </div>
        </form>
    </AdminLayout>
</template>
