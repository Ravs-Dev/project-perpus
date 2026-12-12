<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    books: { type: Array, default: () => [] }
});

// State untuk efek 3D interaktif mengikuti gerakan kursor
const rotateX = ref(0);
const rotateY = ref(0);

const handleMouseMove = (e) => {
    const rect = e.currentTarget.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    const centerX = rect.width / 2;
    const centerY = rect.height / 2;

    rotateX.value = ((y - centerY) / centerY) * -15;
    rotateY.value = ((x - centerX) / centerX) * 15;
};

const handleMouseLeave = () => {
    rotateX.value = 0;
    rotateY.value = 0;
};
</script>

<template>
    <!-- Latar Belakang Foto dengan Overlay Biru -->
    <div  
        class="min-h-screen bg-cover bg-center bg-fixed text-white flex flex-col relative overflow-hidden selection:bg-sky-400 selection:text-blue-950"
        style="background-image: url('/images/bg-ubbg.jpg');"
    >
        <!-- Overlay Biru Gelap Transparan agar Konten Tetap Jelas -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-950/85 via-blue-900/80 to-indigo-950/85 pointer-events-none"></div>

        <!-- Elemen Latar Hidup (Floating 3D Orbs Nuansa Biru) -->
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>

        <!-- Partikel Cahaya Biru Mengambang -->
        <div class="particles pointer-events-none">
            <span class="particle" style="left: 12%; animation-duration: 14s; animation-delay: 0s;"></span>
            <span class="particle" style="left: 28%; animation-duration: 18s; animation-delay: 2s;"></span>
            <span class="particle" style="left: 45%; animation-duration: 12s; animation-delay: 4s;"></span>
            <span class="particle" style="left: 65%; animation-duration: 16s; animation-delay: 1s;"></span>
            <span class="particle" style="left: 82%; animation-duration: 15s; animation-delay: 3s;"></span>
            <span class="particle" style="left: 92%; animation-duration: 19s; animation-delay: 5s;"></span>
        </div>

        <!-- Navbar Glassmorphism Biru -->
        <nav class="bg-blue-950/70 backdrop-blur-md border-b border-blue-400/30 sticky top-0 z-20 shadow-lg shadow-blue-950/40">
            <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
                <!-- Logo Kecil di Navbar -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 flex items-center justify-center drop-shadow-md">
                        <img src="/images/logo-ubbg.png" alt="Logo UBBG" class="w-full h-full object-contain" />
                    </div>
                    <span class="text-lg font-extrabold tracking-wide text-blue-50">
                        Perpustakaan <span class="text-sky-400">UBBG</span>
                    </span>
                </div>

                <!-- Tombol Login / Dashboard Nuansa Biru -->
                <div v-if="canLogin" class="flex items-center">
                    <Link v-if="$page.props.auth.user"
                        :href="$page.props.auth.user.role === 'admin' ? '/admin/dashboard' : '/mahasiswa/dashboard'"
                        class="bg-sky-500 hover:bg-sky-400 text-blue-950 px-5 py-2.5 rounded-xl text-sm font-bold shadow-md shadow-sky-500/20 transition transform hover:-translate-y-0.5">
                        Buka Dashboard
                    </Link>
                    <Link v-else href="/login"
                        class="inline-flex items-center gap-2 bg-blue-800/80 hover:bg-blue-700 border border-blue-400/40 text-blue-100 px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm transition transform hover:-translate-y-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-sky-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Masuk
                    </Link>
                </div>
            </div>
        </nav>

        <!-- Konten Utama dengan Perspektif 3D -->
        <main class="flex-1 flex flex-col items-center justify-center px-6 py-12 text-center z-10 perspective-container">
            
            <!-- Kartu Kaca 3D Interaktif Berwarna Biru -->
            <div 
                @mousemove="handleMouseMove"
                @mouseleave="handleMouseLeave"
                :style="{
                    transform: `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`
                }"
                class="card-3d max-w-2xl w-full bg-blue-900/55 backdrop-blur-2xl border border-blue-400/40 rounded-3xl p-8 sm:p-12 shadow-[0_25px_60px_-15px_rgba(3,7,18,0.65)] cursor-default"
            >
                <!-- Elemen 1: Logo 3D Mengambang -->
                <div class="layer-logo mb-8 relative inline-block">
                    <!-- Pendaran cahaya biru lembut di belakang logo -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-sky-400/40 via-blue-400/30 to-indigo-400/40 rounded-full blur-2xl scale-110 animate-pulse"></div>
                    
                    <div class="relative w-44 h-44 sm:w-52 sm:h-52 mx-auto flex items-center justify-center animate-float">
                        <img 
                            src="/images/logo-ubbg.png" 
                            alt="Logo Universitas Bina Bangsa Getsempena" 
                            class="w-full h-full object-contain drop-shadow-[0_16px_20px_rgba(2,6,23,0.5)]"
                        />
                    </div>
                </div>

                <!-- Elemen 2: Teks Sambutan Nuansa Biru Terang -->
                <div class="layer-text">
                    <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-sky-200 via-blue-100 to-sky-300 tracking-tight leading-snug capitalize drop-shadow-sm">
                        Selamat datang di perpustakaan universitas bina bangsa getsempena
                    </h1>
                </div>

                <!-- Elemen 3: Tombol Login 3D -->
                <div v-if="canLogin && !$page.props.auth.user" class="layer-button mt-10">
                    <Link href="/login" 
                        class="btn-3d inline-flex items-center gap-2.5 bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-500 hover:to-sky-400 text-blue-50 px-8 py-3.5 rounded-2xl font-bold text-sm sm:text-base tracking-wide">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Masuk ke Perpustakaan
                    </Link>
                </div>
            </div>

        </main>
    </div>
</template>

<style scoped>
/* Orbs Mengambang Nuansa Biru di Latar Belakang */
.orb {
    position: absolute;
    border-radius: 9999px;
    filter: blur(75px);
    pointer-events: none;
    opacity: 0.45;
}

.orb-1 {
    width: 420px;
    height: 420px;
    background: rgba(56, 189, 248, 0.45); /* Sky Blue */
    top: -100px;
    left: -100px;
    animation: drift 12s ease-in-out infinite alternate;
}

.orb-2 {
    width: 380px;
    height: 380px;
    background: rgba(37, 99, 235, 0.5); /* Royal Blue */
    bottom: -90px;
    right: -80px;
    animation: drift 15s ease-in-out infinite alternate-reverse;
}

.orb-3 {
    width: 300px;
    height: 300px;
    background: rgba(99, 102, 241, 0.45); /* Indigo Blue */
    top: 40%;
    left: 60%;
    animation: drift 18s ease-in-out infinite alternate;
}

@keyframes drift {
    0% { transform: translate(0, 0) scale(1); }
    100% { transform: translate(45px, -35px) scale(1.12); }
}

/* Partikel Cahaya Biru Naik ke Atas */
.particle {
    position: absolute;
    bottom: -20px;
    width: 10px;
    height: 10px;
    background: radial-gradient(circle, rgba(186, 230, 253, 0.9) 0%, rgba(56, 189, 248, 0.25) 100%);
    border-radius: 50%;
    box-shadow: 0 0 12px rgba(56, 189, 248, 0.7);
    animation: rise linear infinite;
}

@keyframes rise {
    0% {
        transform: translateY(0) scale(0.8);
        opacity: 0;
    }
    20% {
        opacity: 0.85;
    }
    80% {
        opacity: 0.6;
    }
    100% {
        transform: translateY(-105vh) scale(1.4);
        opacity: 0;
    }
}

/* Perspektif & Efek 3D Kartu */
.perspective-container {
    perspective: 1200px;
}

.card-3d {
    transform-style: preserve-3d;
    transition: transform 0.15s ease-out;
}

.layer-logo {
    transform: translateZ(65px);
}

.layer-text {
    transform: translateZ(35px);
}

.layer-button {
    transform: translateZ(50px);
}

@keyframes float {
    0%, 100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-12px);
    }
}

.animate-float {
    animation: float 4s ease-in-out infinite;
}

/* Tombol 3D Tactile Nuansa Biru */
.btn-3d {
    box-shadow: 0 6px 0 #172554, 0 15px 25px -5px rgba(14, 165, 233, 0.35);
    transition: all 0.15s ease;
}

.btn-3d:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 0 #172554, 0 20px 30px -5px rgba(14, 165, 233, 0.5);
}

.btn-3d:active {
    transform: translateY(4px);
    box-shadow: 0 2px 0 #172554, 0 5px 10px -3px rgba(14, 165, 233, 0.3);
}
</style>