<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    login: '',
    password: '',
    remember: false,
});

const showPassword = ref(false);

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Masuk" />

    <div
        class="relative isolate min-h-screen overflow-hidden bg-[#08090d] bg-cover bg-center bg-fixed text-zinc-100 selection:bg-sky-400/30 selection:text-white"
        style="background-image: linear-gradient(135deg, rgba(8, 9, 13, 0.72), rgba(8, 9, 13, 0.55) 50%, rgba(8, 9, 13, 0.76)), url('/images/bg-latar-belakang-login.jpg');"
    >
        <div class="pointer-events-none absolute -left-40 -top-40 h-[28rem] w-[28rem] rounded-full bg-sky-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-48 -right-32 h-[30rem] w-[30rem] rounded-full bg-indigo-500/10 blur-3xl"></div>

        <main class="relative mx-auto flex min-h-screen w-full max-w-7xl items-center justify-center px-4 py-8 sm:px-8 lg:py-12">
            <div class="grid w-full max-w-5xl overflow-hidden rounded-[28px] border border-white/30 bg-transparent shadow-2xl shadow-black/50 lg:min-h-[650px] lg:grid-cols-2">
                <section class="relative hidden flex-col justify-between overflow-hidden border-r border-white/10 bg-zinc-950/25 p-10 backdrop-blur-xl lg:flex xl:p-14">
                    <div class="pointer-events-none absolute -right-24 top-24 h-72 w-72 rounded-full border border-sky-300/10"></div>
                    <div class="pointer-events-none absolute -right-12 top-36 h-48 w-48 rounded-full border border-indigo-300/10"></div>

                    <Link href="/" class="relative z-10 inline-flex w-fit items-center gap-3 rounded-2xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-sky-400">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl border border-white/10 bg-white/5 p-2 shadow-lg shadow-black/20">
                            <img src="/images/logo-ubbg.png" alt="" class="h-full w-full object-contain" />
                        </span>
                        <span>
                            <span class="block text-sm font-bold tracking-wide text-white">Perpustakaan UBBG</span>
                            <span class="mt-0.5 block text-xs text-zinc-500">Universitas Bina Bangsa Getsempena</span>
                        </span>
                    </Link>

                    <div class="relative z-10 py-12">
                        <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/5 px-3 py-1.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-sky-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
                            Ruang baca digital
                        </div>
                        <h2 class="max-w-md text-4xl font-bold leading-tight tracking-tight text-white xl:text-[2.75rem]">
                            Satu langkah kecil,
                            <span class="mt-1 block bg-gradient-to-r from-sky-300 to-indigo-300 bg-clip-text text-transparent">menuju banyak pengetahuan.</span>
                        </h2>
                        <p class="mt-5 max-w-sm text-sm leading-7 text-zinc-400">
                            Masuk untuk menjelajahi koleksi, melihat sirkulasi buku, dan melanjutkan aktivitas perpustakaanmu.
                        </p>
                    </div>

                    <div class="relative z-10 flex items-center gap-4 rounded-2xl border border-white/10 bg-black/20 p-4">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-sky-400/10 text-sky-300">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.75A2.75 2.75 0 0 1 6.75 3H20v16H6.75A2.75 2.75 0 0 0 4 21.75v-16Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 18.5A2.5 2.5 0 0 1 6.5 16H20M8 7h7" />
                            </svg>
                        </span>
                        <span>
                            <span class="block text-sm font-semibold text-zinc-100">Satu akun untuk semua kebutuhan</span>
                            <span class="mt-1 block text-xs text-zinc-500">Katalog, peminjaman, dan profil anggota.</span>
                        </span>
                    </div>
                </section>

                <section class="flex items-center justify-center bg-zinc-950/25 px-5 py-9 backdrop-blur-xl sm:px-10 lg:px-12">
                    <div class="w-full max-w-md">
                        <Link href="/" class="mb-9 inline-flex items-center gap-3 lg:hidden">
                            <span class="grid h-11 w-11 place-items-center rounded-xl border border-white/10 bg-white/5 p-2">
                                <img src="/images/logo-ubbg.png" alt="" class="h-full w-full object-contain" />
                            </span>
                            <span class="text-sm font-bold text-white">Perpustakaan <span class="text-sky-400">UBBG</span></span>
                        </Link>

                        <div class="mb-8">
                            <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.18em] text-sky-400">Akun Perpustakaan</p>
                            <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Selamat datang</h1>
                            <p class="mt-2 text-sm leading-6 text-zinc-400">Masuk menggunakan NIM atau email dan password akun kampus.</p>
                        </div>

                        <div v-if="status" class="mb-5 rounded-xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-300">
                            {{ status }}
                        </div>

                        <form @submit.prevent="submit" class="space-y-5">
                            <div>
                                <label for="login" class="block text-sm font-medium text-zinc-200">NIM atau email</label>
                                <div class="relative mt-2">
                                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-zinc-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <rect x="4" y="3.5" width="16" height="17" rx="2.5" />
                                        <circle cx="12" cy="9" r="2.5" />
                                        <path stroke-linecap="round" d="M8 16.5c.8-1.4 2.1-2 4-2s3.2.6 4 2" />
                                    </svg>
                                    <input
                                        id="login"
                                        v-model="form.login"
                                        type="text"
                                        autocomplete="username"
                                        autocapitalize="none"
                                        spellcheck="false"
                                        placeholder="Masukkan NIM atau email"
                                        required
                                        autofocus
                                        class="h-12 w-full rounded-xl border border-zinc-700 bg-zinc-900/80 pl-12 pr-4 text-sm text-white outline-none transition placeholder:text-zinc-600 focus:border-sky-400 focus:ring-4 focus:ring-sky-400/10"
                                    />
                                </div>
                                <InputError class="mt-2" :message="form.errors.login" />
                            </div>

                            <div>
                                <div class="flex items-center justify-between gap-3">
                                    <label for="password" class="block text-sm font-medium text-zinc-200">Password</label>
                                    <Link
                                        v-if="canResetPassword"
                                        :href="route('password.request')"
                                        class="text-xs font-medium text-sky-400 transition hover:text-sky-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-sky-400"
                                    >
                                        Lupa password?
                                    </Link>
                                </div>
                                <div class="relative mt-2">
                                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-zinc-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <rect x="4.5" y="10" width="15" height="10.5" rx="2" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 1 1 8 0v3m-4 4v2" />
                                    </svg>
                                    <input
                                        id="password"
                                        v-model="form.password"
                                        :type="showPassword ? 'text' : 'password'"
                                        autocomplete="current-password"
                                        placeholder="Masukkan password"
                                        required
                                        class="h-12 w-full rounded-xl border border-zinc-700 bg-zinc-900/80 pl-12 pr-14 text-sm text-white outline-none transition placeholder:text-zinc-600 focus:border-sky-400 focus:ring-4 focus:ring-sky-400/10"
                                    />
                                    <button
                                        type="button"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg px-2 py-1 text-xs font-medium text-zinc-500 transition hover:text-zinc-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-400"
                                        :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                        :aria-pressed="showPassword"
                                        @click="showPassword = !showPassword"
                                    >
                                        {{ showPassword ? 'Sembunyikan' : 'Lihat' }}
                                    </button>
                                </div>
                                <InputError class="mt-2" :message="form.errors.password" />
                            </div>

                            <div class="flex items-center justify-between pt-1">
                                <label class="inline-flex cursor-pointer items-center gap-2.5">
                                    <Checkbox name="remember" v-model:checked="form.remember" />
                                    <span class="text-sm text-zinc-400">Ingat saya</span>
                                </label>
                            </div>

                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-sky-500 to-indigo-500 px-4 text-sm font-bold text-white shadow-lg shadow-sky-950/30 transition hover:from-sky-400 hover:to-indigo-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-400 disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                <svg v-if="form.processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3" />
                                    <path class="opacity-90" fill="currentColor" d="M12 3a9 9 0 0 1 9 9h-3a6 6 0 0 0-6-6V3Z" />
                                </svg>
                                {{ form.processing ? 'Sedang masuk...' : 'Masuk ke akun' }}
                            </button>
                        </form>

                        <p class="mt-7 rounded-xl border border-zinc-800 bg-zinc-900/50 px-4 py-3 text-center text-xs leading-5 text-zinc-500">
                            Gunakan akun yang sudah terdaftar di database kampus. Untuk bantuan akses, hubungi admin perpustakaan.
                        </p>

                        <Link href="/" class="mt-8 inline-flex w-full items-center justify-center gap-2 text-xs font-medium text-zinc-600 transition hover:text-zinc-300">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m10 19-7-7 7-7M3 12h18" />
                            </svg>
                            Kembali ke beranda
                        </Link>
                    </div>
                </section>
            </div>
        </main>
    </div>
</template>
