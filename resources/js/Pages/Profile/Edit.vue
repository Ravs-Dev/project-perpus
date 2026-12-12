<script setup>
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import SidebarNav from '@/Components/SidebarNav.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    profile: {
        type: Object,
        required: true,
    },
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    photoStatus: {
        type: String,
    },
});
</script>

<template>
    <Head title="Profil Akun" />

    <div class="min-h-screen bg-[#09090b] text-zinc-100">
        <SidebarNav />

        <main class="min-h-screen px-4 pb-8 pt-20 sm:px-6 md:ml-64 md:pt-8 lg:p-8">
            <div class="mx-auto max-w-6xl space-y-6">
                <header class="rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-7">
                    <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.18em] text-sky-400">Pengaturan Akun</p>
                    <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">Profil &amp; Keamanan</h1>
                    <p class="mt-2 text-sm text-zinc-400">Kelola foto profil, data akun, dan keamanan akun kampusmu.</p>
                </header>

                <section id="profile-information" class="scroll-mt-6 rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-7">
                    <UpdateProfileInformationForm
                        :profile="profile"
                        :must-verify-email="mustVerifyEmail"
                        :status="status"
                        :photo-status="photoStatus"
                    />
                </section>

                <section id="password-settings" class="scroll-mt-6 rounded-2xl border border-zinc-800 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-7">
                    <UpdatePasswordForm />
                </section>

                <section id="account-settings" class="scroll-mt-6 rounded-2xl border border-rose-900/50 bg-zinc-900 p-5 shadow-lg shadow-black/10 sm:p-7">
                    <DeleteUserForm />
                </section>
            </div>
        </main>
    </div>
</template>
