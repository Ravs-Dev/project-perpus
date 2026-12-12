<script setup>
import { computed, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth?.user || {});
const isAdmin = computed(() => user.value?.role === 'admin');
const currentUrl = computed(() => page.url);
const isCreateBookAction = computed(() => {
    const query = currentUrl.value.split('?')[1] || '';
    return new URLSearchParams(query).get('action') === 'create';
});
const isOpen = ref(false);

const closeSidebar = () => {
    isOpen.value = false;
};

watch(() => page.url, closeSidebar);

const isActive = (path, tabName = null) => {
    if (tabName) {
        return currentUrl.value.includes(`tab=${tabName}`);
    }
    return currentUrl.value === path || (path !== '/admin/dashboard' && currentUrl.value.startsWith(path));
};
</script>

<template>
    <button
        v-if="!isOpen"
        type="button"
        class="fixed left-4 top-4 z-50 inline-flex h-11 w-11 items-center justify-center rounded-xl border border-zinc-700 bg-zinc-900 text-white shadow-lg shadow-black/30 transition hover:bg-zinc-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-400 md:hidden"
        aria-label="Buka menu navigasi"
        aria-controls="primary-sidebar"
        :aria-expanded="isOpen"
        @click="isOpen = true"
    >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <button
        v-if="isOpen"
        type="button"
        class="fixed inset-0 z-30 cursor-default bg-black/60 backdrop-blur-[1px] md:hidden"
        aria-hidden="true"
        tabindex="-1"
        @click="closeSidebar"
    ></button>

    <aside
        id="primary-sidebar"
        :class="[
            'fixed left-0 top-0 z-40 flex h-screen w-72 max-w-[85vw] flex-col justify-between overflow-y-auto border-r border-zinc-800/80 bg-[#0f0f13] text-zinc-300 select-none transition-transform duration-300 ease-in-out md:w-64 md:translate-x-0',
            isOpen ? 'translate-x-0' : '-translate-x-full',
        ]"
    >
        <!-- Bagian Atas: Brand & Menu -->
        <div class="relative p-4">
            <button
                v-if="isOpen"
                type="button"
                class="absolute right-4 top-5 inline-flex h-9 w-9 items-center justify-center rounded-lg border border-zinc-700 text-zinc-300 transition hover:bg-zinc-800 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-400 md:hidden"
                aria-label="Tutup menu navigasi"
                @click="closeSidebar"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>

            <!-- Header Brand -->
            <div class="mb-6 flex items-center gap-3 px-3 py-3 pr-12">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 p-1.5 flex items-center justify-center shadow-lg shadow-sky-500/20">
                    <img src="/images/logo-ubbg.png" alt="Logo UBBG" class="w-full h-full object-contain" />
                </div>
                <div>
                    <h2 class="text-base font-extrabold text-white tracking-tight leading-none">
                        Perpus <span class="text-sky-400">UBBG</span>
                    </h2>
                    <span class="text-[11px] font-medium text-zinc-500 mt-1 block">
                        {{ isAdmin ? 'Studio & Sirkulasi' : 'Portal Mahasiswa' }}
                    </span>
                </div>
            </div>

            <!-- MENU ADMIN -->
            <div v-if="isAdmin" class="space-y-6">
                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-2">
                        Utama
                    </p>
                    <nav class="space-y-1">
                        <Link
                            href="/admin/dashboard"
                            :class="currentUrl === '/admin/dashboard' ? 'bg-zinc-800/90 text-white font-semibold' : 'text-zinc-400 hover:bg-zinc-900 hover:text-zinc-100'"
                            class="relative flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-150 group"
                        >
                            <span v-if="currentUrl === '/admin/dashboard'" class="absolute left-0 top-2 bottom-2 w-1 bg-sky-400 rounded-r-full"></span>
                            <svg class="w-5 h-5 shrink-0" :class="currentUrl === '/admin/dashboard' ? 'text-sky-400' : 'text-zinc-400 group-hover:text-white'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Dashboard & Grafik</span>
                        </Link>

                        <Link
                            href="/admin/dashboard?tab=scanner"
                            :class="isActive('/admin/dashboard', 'scanner') ? 'bg-zinc-800/90 text-white font-semibold' : 'text-zinc-400 hover:bg-zinc-900 hover:text-zinc-100'"
                            class="relative flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-150 group"
                        >
                            <span v-if="isActive('/admin/dashboard', 'scanner')" class="absolute left-0 top-2 bottom-2 w-1 bg-sky-400 rounded-r-full"></span>
                            <svg class="w-5 h-5 shrink-0" :class="isActive('/admin/dashboard', 'scanner') ? 'text-sky-400' : 'text-zinc-400 group-hover:text-white'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <span>Scanner QR & Manual</span>
                        </Link>
                    </nav>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-2">
                        Manajemen Data
                    </p>
                    <nav class="space-y-1">
                        <Link
                            href="/admin/dashboard?tab=books"
                            :class="isActive('/admin/dashboard', 'books') && !isCreateBookAction ? 'bg-zinc-800/90 text-white font-semibold' : 'text-zinc-400 hover:bg-zinc-900 hover:text-zinc-100'"
                            class="relative flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-150 group"
                        >
                            <span v-if="isActive('/admin/dashboard', 'books') && !isCreateBookAction" class="absolute left-0 top-2 bottom-2 w-1 bg-sky-400 rounded-r-full"></span>
                            <svg class="w-5 h-5 shrink-0" :class="isActive('/admin/dashboard', 'books') && !isCreateBookAction ? 'text-sky-400' : 'text-zinc-400 group-hover:text-white'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span>Katalog Buku</span>
                        </Link>

                        <Link
                            href="/admin/dashboard?tab=books&action=create"
                            :class="isCreateBookAction ? 'bg-zinc-800/90 text-white font-semibold' : 'text-zinc-400 hover:bg-zinc-900 hover:text-zinc-100'"
                            class="relative flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-150 group"
                        >
                            <span v-if="isCreateBookAction" class="absolute left-0 top-2 bottom-2 w-1 bg-sky-400 rounded-r-full"></span>
                            <svg class="w-5 h-5 shrink-0" :class="isCreateBookAction ? 'text-sky-400' : 'text-zinc-400 group-hover:text-white'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                            </svg>
                            <span>Tambah Buku</span>
                        </Link>

                        <Link
                            href="/admin/dashboard?tab=visitors"
                            :class="isActive('/admin/dashboard', 'visitors') ? 'bg-zinc-800/90 text-white font-semibold' : 'text-zinc-400 hover:bg-zinc-900 hover:text-zinc-100'"
                            class="relative flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-150 group"
                        >
                            <span v-if="isActive('/admin/dashboard', 'visitors')" class="absolute left-0 top-2 bottom-2 w-1 bg-sky-400 rounded-r-full"></span>
                            <svg class="w-5 h-5 shrink-0" :class="isActive('/admin/dashboard', 'visitors') ? 'text-sky-400' : 'text-zinc-400 group-hover:text-white'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Log Pengunjung</span>
                        </Link>

                        <Link
                            href="/admin/dashboard?tab=fines"
                            :class="isActive('/admin/dashboard', 'fines') ? 'bg-zinc-800/90 text-white font-semibold' : 'text-zinc-400 hover:bg-zinc-900 hover:text-zinc-100'"
                            class="relative flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-150 group"
                        >
                            <span v-if="isActive('/admin/dashboard', 'fines')" class="absolute left-0 top-2 bottom-2 w-1 bg-sky-400 rounded-r-full"></span>
                            <svg class="w-5 h-5 shrink-0" :class="isActive('/admin/dashboard', 'fines') ? 'text-sky-400' : 'text-zinc-400 group-hover:text-white'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Rekap Denda</span>
                        </Link>
                    </nav>
                </div>

                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-2">
                        Akun
                    </p>
                    <nav class="space-y-1">
                        <Link
                            href="/profile"
                            :class="isActive('/profile') ? 'bg-zinc-800/90 text-white font-semibold' : 'text-zinc-400 hover:bg-zinc-900 hover:text-zinc-100'"
                            class="relative flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-150 group"
                        >
                            <span v-if="isActive('/profile')" class="absolute left-0 top-2 bottom-2 w-1 bg-sky-400 rounded-r-full"></span>
                            <svg class="w-5 h-5 shrink-0" :class="isActive('/profile') ? 'text-sky-400' : 'text-zinc-400 group-hover:text-white'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Profil &amp; Pengaturan</span>
                        </Link>
                    </nav>
                </div>
            </div>

            <!-- MENU MAHASISWA -->
            <div v-else class="space-y-6">
                <div>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-2">
                        Menu Mahasiswa
                    </p>
                    <nav class="space-y-1">
                        <Link
                            href="/mahasiswa/dashboard"
                            :class="isActive('/mahasiswa/dashboard') ? 'bg-zinc-800/90 text-white font-semibold' : 'text-zinc-400 hover:bg-zinc-900 hover:text-zinc-100'"
                            class="relative flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-150 group"
                        >
                            <span v-if="isActive('/mahasiswa/dashboard')" class="absolute left-0 top-2 bottom-2 w-1 bg-sky-400 rounded-r-full"></span>
                            <svg class="w-5 h-5 shrink-0" :class="isActive('/mahasiswa/dashboard') ? 'text-sky-400' : 'text-zinc-400 group-hover:text-white'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            <span>Beranda & Sirkulasi</span>
                        </Link>

                        <Link
                            href="/profile"
                            :class="isActive('/profile') ? 'bg-zinc-800/90 text-white font-semibold' : 'text-zinc-400 hover:bg-zinc-900 hover:text-zinc-100'"
                            class="relative flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-150 group"
                        >
                            <span v-if="isActive('/profile')" class="absolute left-0 top-2 bottom-2 w-1 bg-sky-400 rounded-r-full"></span>
                            <svg class="w-5 h-5 shrink-0" :class="isActive('/profile') ? 'text-sky-400' : 'text-zinc-400 group-hover:text-white'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Profil Akun</span>
                        </Link>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Bagian Bawah: Kartu Profil & Tombol Keluar -->
        <div class="space-y-3 border-t border-zinc-800/80 p-4">
            <div class="flex items-center gap-3 rounded-2xl border border-zinc-800 bg-gradient-to-br from-zinc-900 to-zinc-950 p-3 shadow-lg shadow-black/10">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-sky-500 to-indigo-600 text-sm font-extrabold uppercase text-white shadow-lg shadow-sky-950/40">
                    <img v-if="user.profile_photo_url" :src="user.profile_photo_url" :alt="`Foto profil ${user.name || 'pengguna'}`" class="h-full w-full object-cover" />
                    <span v-else>{{ (user.name || 'U').charAt(0) }}</span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold text-white">{{ user.name || 'Pengguna' }}</p>
                    <p class="mt-0.5 truncate text-[10px] text-zinc-500">{{ user.nim || user.email }}</p>
                </div>
                <span class="rounded-lg border border-sky-400/20 bg-sky-400/10 px-2 py-1 text-[9px] font-bold uppercase tracking-wide text-sky-300">
                    {{ isAdmin ? 'Admin' : 'Mhs' }}
                </span>
            </div>

            <Link
                href="/logout"
                method="post"
                as="button"
                class="w-full flex items-center justify-center gap-2 bg-zinc-900 hover:bg-rose-600/20 text-zinc-400 hover:text-rose-400 border border-zinc-800 hover:border-rose-500/30 px-4 py-2.5 rounded-xl text-xs font-semibold transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar Sesi</span>
            </Link>
        </div>
    </aside>
</template>
