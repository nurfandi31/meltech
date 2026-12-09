<script setup>
import { computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import CreatorCredit from '../../Components/CreatorCredit.vue';

const page = usePage();
const profile = computed(() => page.props.profile || {});

const form = useForm({
    username: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Login Admin" />

    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-brand-950 text-white lg:block">
            <div class="absolute inset-0 hero-grid opacity-60" />
            <div class="absolute inset-0 radial-fade" />
            <img
                :src="profile.hero_image_url || '/images/slider-bg.jpg'"
                alt="Meltech Solusindo"
                class="absolute inset-0 h-full w-full object-cover opacity-25"
                :style="{ objectFit: profile.hero_fit || 'cover', objectPosition: profile.hero_position_css || 'center center' }"
            />
            <div class="relative flex h-full flex-col justify-between p-12">
                <Link href="/" class="flex items-center gap-3">
                    <img
                        :src="profile.logo_url || '/images/logo.png'"
                        alt="Meltech"
                        class="h-12 w-28 rounded-xl bg-white object-contain p-1.5"
                        :style="{ objectFit: profile.logo_fit || 'contain', objectPosition: profile.logo_position_css || 'center center' }"
                    />
                    <div class="leading-tight">
                        <p class="font-display text-lg font-extrabold text-white">MELTECH</p>
                        <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-accent-400">Solusindo</p>
                    </div>
                </Link>

                <div class="max-w-md">
                    <p class="eyebrow-light"><span class="h-px w-6 bg-accent-400" /> Panel Administrasi</p>
                    <h1 class="mt-4 font-display text-4xl font-extrabold leading-tight text-white">
                        Kelola konten website dalam satu tempat.
                    </h1>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300">
                        Perbarui profil perusahaan, produk, portofolio, proyek, layanan, testimoni, hingga pesan masuk.
                    </p>
                </div>

                <div class="space-y-2 text-xs text-slate-400">
                    <p>© {{ new Date().getFullYear() }} CV. Meltech Solusindo</p>
                    <CreatorCredit tone="dark" />
                </div>
            </div>
        </div>

        <div class="flex items-center justify-center bg-ink-50 px-4 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <img
                        :src="profile.logo_url || '/images/logo.png'"
                        alt="Meltech"
                        class="h-11 w-28 object-contain"
                        :style="{ objectFit: profile.logo_fit || 'contain', objectPosition: profile.logo_position_css || 'center center' }"
                    />
                    <div class="leading-tight">
                        <p class="font-display text-base font-extrabold text-ink-900">MELTECH</p>
                        <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-brand-600">Solusindo</p>
                    </div>
                </div>

                <div class="card p-7 sm:p-9">
                    <h2 class="font-display text-2xl font-extrabold tracking-tight text-ink-900">Masuk ke Admin</h2>
                    <p class="mt-1 text-sm text-ink-500">Gunakan username dan password yang terdaftar.</p>

                    <form class="mt-7 space-y-4" @submit.prevent="submit">
                        <div>
                            <label class="field-label">Username</label>
                            <IconField>
                                <InputIcon class="pi pi-user" />
                                <InputText v-model="form.username" class="w-full" placeholder="Username" autocomplete="username" autofocus />
                            </IconField>
                            <p v-if="form.errors.username" class="field-error">{{ form.errors.username }}</p>
                        </div>

                        <div>
                            <label class="field-label">Password</label>
                            <IconField>
                                <InputIcon class="pi pi-lock" />
                                <Password v-model="form.password" :feedback="false" toggle-mask class="w-full" input-class="w-full" placeholder="Password" :input-props="{ autocomplete: 'current-password' }" />
                            </IconField>
                            <p v-if="form.errors.password" class="field-error">{{ form.errors.password }}</p>
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 text-sm text-ink-600">
                                <Checkbox v-model="form.remember" binary />
                                Ingat saya
                            </label>
                        </div>

                        <button type="submit" class="btn-primary w-full" :disabled="form.processing">
                            <i :class="form.processing ? 'pi pi-spin pi-spinner' : 'pi pi-sign-in'" />
                            {{ form.processing ? 'Memproses...' : 'Masuk' }}
                        </button>
                    </form>

                    <div class="mt-6 flex items-center justify-between text-xs text-ink-400">
                        <Link href="/" class="inline-flex items-center gap-1 font-semibold text-brand-700 hover:text-brand-800">
                            <i class="pi pi-arrow-left text-[10px]" /> Kembali ke website
                        </Link>
                    </div>
                </div>

                <div class="mt-6 flex flex-col items-center gap-2 text-center text-xs text-ink-400">
                    <p>Area terbatas. Hanya pengguna terdaftar yang dapat mengakses panel.</p>
                    <CreatorCredit tone="light" />
                </div>
            </div>
        </div>
    </div>
</template>
