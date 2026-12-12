<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { computed, onUnmounted, ref } from 'vue';

const props = defineProps({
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

const form = useForm({
    name: props.profile.name || '',
    email: props.profile.email || '',
});
const photoForm = useForm({ profile_photo: null });

const photoInput = ref(null);
const photoPreview = ref('');
const displayedPhoto = computed(() => photoPreview.value || props.profile.profile_photo_url || '');
const profileInitials = computed(() => {
    const name = String(props.profile.name || '').trim();
    return name.split(/\s+/).filter(Boolean).slice(0, 2).map(part => part.charAt(0)).join('').toUpperCase() || 'U';
});

const selectPhoto = (event) => {
    const file = event.target.files?.[0];
    if (!file) return;

    if (photoPreview.value) URL.revokeObjectURL(photoPreview.value);
    photoPreview.value = URL.createObjectURL(file);

    photoForm.profile_photo = file;
    photoForm.post(route('profile.photo.update'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => clearPhotoPreview(),
        onError: () => clearPhotoPreview(),
    });
};

const clearPhotoPreview = () => {
    if (photoPreview.value) URL.revokeObjectURL(photoPreview.value);
    photoPreview.value = '';
    photoForm.reset('profile_photo');
    if (photoInput.value) photoInput.value.value = '';
};

const removePhoto = () => {
    if (photoForm.processing || !props.profile.profile_photo_url) return;

    photoForm.delete(route('profile.photo.destroy'), {
        preserveScroll: true,
        onSuccess: () => clearPhotoPreview(),
    });
};

const submit = () => {
    form.patch(route('profile.update'), {
        preserveScroll: true,
        onSuccess: () => {
            if (photoPreview.value) URL.revokeObjectURL(photoPreview.value);
            photoPreview.value = '';
            form.reset('profile_photo');
            if (photoInput.value) photoInput.value.value = '';
        },
    });
};

onUnmounted(() => {
    if (photoPreview.value) URL.revokeObjectURL(photoPreview.value);
});
</script>

<template>
    <section>
        <header>
            <h2 class="text-lg font-semibold text-white">
                Informasi Profil
            </h2>

            <p class="mt-1 text-sm text-zinc-400">
                Identitas kampus di bawah ini diambil dari akun yang tersimpan di database.
            </p>
        </header>

        <div class="mt-6 flex flex-wrap items-center gap-4">
            <div class="grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-full border border-zinc-700 bg-zinc-800 text-xl font-bold text-zinc-400">
                <img v-if="displayedPhoto" :src="displayedPhoto" :alt="`Foto profil ${props.profile.name || ''}`" class="h-full w-full object-cover" />
                <span v-else>{{ profileInitials }}</span>
            </div>
            <div>
                <p class="text-sm font-semibold text-zinc-100">Foto Profil</p>
                <p class="mt-1 text-xs text-zinc-500">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                <p class="mt-1 text-xs text-zinc-500">Foto tersimpan otomatis setelah dipilih.</p>
                <input
                    ref="photoInput"
                    id="profile-photo"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="hidden"
                    @change="selectPhoto"
                />
                <button
                    type="button"
                    :disabled="photoForm.processing"
                    class="mt-2 inline-flex items-center rounded-lg border border-zinc-700 px-3 py-1.5 text-xs font-semibold text-zinc-300 transition hover:bg-zinc-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-400"
                    @click="photoInput?.click()"
                >
                    {{ photoForm.processing ? 'Menyimpan...' : displayedPhoto ? 'Ganti Foto' : 'Pilih Foto' }}
                </button>
                <button
                    v-if="props.profile.profile_photo_url"
                    type="button"
                    :disabled="photoForm.processing"
                    class="ml-2 mt-2 inline-flex items-center rounded-lg border border-rose-900/70 px-3 py-1.5 text-xs font-semibold text-rose-300 transition hover:bg-rose-950/60 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-400 disabled:cursor-not-allowed disabled:opacity-50"
                    @click="removePhoto"
                >
                    {{ photoForm.processing ? 'Memproses...' : 'Hapus Foto' }}
                </button>
                <InputError class="mt-2" :message="photoForm.errors.profile_photo" />
            </div>
        </div>

        <p v-if="props.photoStatus === 'profile-photo-updated'" class="mt-4 text-sm font-medium text-emerald-400">
            Foto profil berhasil disimpan otomatis.
        </p>
        <p v-else-if="props.photoStatus === 'profile-photo-removed'" class="mt-4 text-sm font-medium text-emerald-400">
            Foto profil dihapus. Avatar kembali ke inisial nama.
        </p>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-zinc-800 bg-zinc-950/70 p-4">
                <InputLabel class="text-zinc-500" value="NIM Kampus" />
                <p class="mt-1 text-sm font-semibold text-zinc-100">{{ props.profile.nim || 'Belum tercatat' }}</p>
            </div>
            <div class="rounded-xl border border-zinc-800 bg-zinc-950/70 p-4">
                <InputLabel class="text-zinc-500" value="Jenis Akun" />
                <p class="mt-1 text-sm font-semibold capitalize text-zinc-100">
                    {{ props.profile.role === 'admin' ? 'Administrator' : props.profile.role || 'Belum tercatat' }}
                </p>
            </div>
        </div>

        <div class="mt-8 border-t border-zinc-800 pt-6">
            <h3 class="text-sm font-semibold text-zinc-100">Nama dan email</h3>
            <p class="mt-1 text-sm text-zinc-400">Perubahan yang disimpan akan memperbarui data akun ini.</p>
        </div>

        <form
            @submit.prevent="submit"
            class="mt-4 space-y-6"
        >
            <div>
                <InputLabel class="text-zinc-300" for="name" value="Nama" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full border-zinc-700 bg-zinc-950 text-white focus:border-sky-500 focus:ring-sky-500"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <InputLabel class="text-zinc-300" for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full border-zinc-700 bg-zinc-950 text-white focus:border-sky-500 focus:ring-sky-500"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div v-if="props.mustVerifyEmail && props.profile.email_verified_at === null">
                <p class="mt-2 text-sm text-zinc-300">
                    Email kamu belum diverifikasi.
                    <Link
                        :href="route('verification.send')"
                        method="post"
                        as="button"
                        class="rounded-md text-sm text-sky-400 underline hover:text-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 focus:ring-offset-zinc-900"
                    >
                        Klik untuk mengirim ulang email verifikasi.
                    </Link>
                </p>

                <div
                    v-show="props.status === 'verification-link-sent'"
                    class="mt-2 text-sm font-medium text-emerald-400"
                >
                        Tautan verifikasi baru sudah dikirim ke email kamu.
                </div>
            </div>

            <div class="flex items-center gap-4">
                <PrimaryButton :disabled="form.processing">Simpan Perubahan</PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm text-zinc-400"
                    >
                        Tersimpan.
                    </p>
                </Transition>
            </div>
        </form>
    </section>
</template>
