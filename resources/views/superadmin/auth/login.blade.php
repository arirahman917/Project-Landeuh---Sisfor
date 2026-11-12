@extends('layouts.blank')
@section('content')

<style>
    [x-cloak] { display: none !important; }
</style>

<div
    x-data="superLoginApp()"
    class="relative min-h-screen w-full flex items-center justify-center overflow-hidden font-sans py-4 sm:py-6 px-4"
>

    {{-- ── BACKGROUND ──────────────────────────────────────────── --}}
    <div class="absolute inset-0 z-0 bg-[#0c0f12]">
        {{-- Elegant subtle gradient overlay --}}
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-950/40 via-stone-900/60 to-amber-950/30"></div>
        {{-- subtle grain texture --}}
        <svg class="absolute inset-0 w-full h-full opacity-[0.05] pointer-events-none" xmlns="http://www.w3.org/2000/svg">
            <filter id="noise">
                <feTurbulence type="fractalNoise" baseFrequency="0.8" numOctaves="3" stitchTiles="stitch"/>
                <feColorMatrix type="saturate" values="0"/>
            </filter>
            <rect width="100%" height="100%" filter="url(#noise)"/>
        </svg>
    </div>

    {{-- ── DECORATIVE GOLDEN LIGHTS ────────────────────────────── --}}
    <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-amber-500/10 blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 rounded-full bg-yellow-500/10 blur-[120px] pointer-events-none"></div>

    {{-- ══════════════════════════════════════════════════════════
         FORM CARD
         ══════════════════════════════════════════════════════════ --}}
    <div
        x-cloak
        class="relative z-10 w-full max-w-[400px] mx-auto"
        x-show="view === 'form'"
        x-transition:enter="transition duration-500 ease-out"
        x-transition:enter-start="opacity-0 translate-y-6"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition duration-200 ease-in"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        {{-- ── BACKLIGHT GLOW (Efek Disinari Lampu Oranye dari Belakang) ── --}}
        <!-- Outer diffuse amber glow -->
        <div class="absolute -inset-4 sm:-inset-6 bg-gradient-to-r from-amber-600/35 via-orange-500/40 to-amber-500/35 rounded-[36px] blur-2xl opacity-75 pointer-events-none -z-10"></div>
        <!-- Wide radial spotlight behind form -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[125%] h-[125%] bg-gradient-to-tr from-amber-600/25 via-orange-500/35 to-amber-400/25 rounded-full blur-[85px] pointer-events-none -z-10"></div>
        <!-- Upper soft backlight -->
        <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-4/5 h-36 bg-amber-500/35 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="bg-stone-900/85 backdrop-blur-2xl rounded-3xl shadow-[0_25px_60px_-15px_rgba(0,0,0,0.85)] border border-amber-500/20 overflow-hidden">

            <div class="px-7 sm:px-8 py-6 sm:py-7">

                {{-- ── HEADER ──────────────────────────────────── --}}
                <div class="text-center mb-4 sm:mb-5">
                    <div class="flex justify-center mb-2.5">
                        <div class="relative flex items-center justify-center">
                            <!-- Ambient glow behind icon -->
                            <div class="absolute inset-0 bg-amber-500/25 rounded-full blur-xl scale-125 pointer-events-none"></div>
                            <img
                                src="{{ asset('images/icon-superadmin.png') }}"
                                alt="Superadmin Icon"
                                class="relative w-12 h-12 sm:w-14 sm:h-14 object-contain drop-shadow-[0_4px_16px_rgba(245,158,11,0.35)] transition-transform duration-300 hover:scale-105"
                            />
                        </div>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-stone-100" style="font-family:'Georgia',serif;">
                        Superadmin Login
                    </h1>
                    <p class="text-stone-400 text-xs mt-0.5">Sistem Informasi Landeuh Village</p>
                </div>

                {{-- ── FORM FIELDS ──────────────────────────────── --}}
                <div class="space-y-3.5">

                    {{-- Email --}}
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-300 mb-1 tracking-wider uppercase">Email Superadmin</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-amber-500 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input
                                x-model="email"
                                type="email"
                                placeholder="superadmin@landeuh.com"
                                @keydown.enter="doLogin"
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-stone-800 bg-stone-950/70 text-stone-200 placeholder-stone-600 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                            />
                        </div>
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-300 mb-1 tracking-wider uppercase">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-amber-500 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </span>
                            <input
                                x-model="password"
                                :type="showPass ? 'text' : 'password'"
                                placeholder="••••••••"
                                @keydown.enter="doLogin"
                                class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-stone-800 bg-stone-950/70 text-stone-200 placeholder-stone-600 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                            />
                            <button
                                type="button"
                                @click="showPass = !showPass"
                                class="absolute inset-y-0 right-3.5 flex items-center text-stone-500 hover:text-amber-400 transition cursor-pointer"
                                tabindex="-1"
                                :aria-label="showPass ? 'Sembunyikan password' : 'Tampilkan password'"
                            >
                                {{-- eye open --}}
                                <svg x-cloak x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                {{-- eye closed --}}
                                <svg x-cloak x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Submit button --}}
                    <button
                        type="button"
                        @click="doLogin"
                        :disabled="loading"
                        class="w-full py-2.5 sm:py-3 rounded-xl bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 text-stone-950 font-bold text-sm tracking-wide shadow-md shadow-amber-950/40 transition-all duration-200 active:scale-[0.98] disabled:opacity-60 flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <svg x-cloak x-show="loading" class="animate-spin w-4 h-4 shrink-0 text-stone-950" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                        </svg>
                        <span x-text="loading ? 'Memproses...' : 'Masuk Control Panel'"></span>
                    </button>

                </div>

                {{-- ── NAVIGATION LINKS ─────────────────────────── --}}
                <div class="text-center mt-4 sm:mt-5 space-y-1.5">
                    <div>
                        <a href="/" class="text-[11px] text-stone-400 hover:text-stone-200 transition inline-flex items-center gap-1.5 group">
                            <span class="transition-transform group-hover:-translate-x-0.5">&larr;</span>
                            <span>Kembali ke Website</span>
                        </a>
                    </div>
                    <div>
                        <a href="{{ route('admin.login') }}" class="text-[11px] text-amber-500/90 hover:text-amber-400 font-medium transition inline-flex items-center gap-1.5 group">
                            <span class="transition-transform group-hover:-translate-x-0.5">&larr;</span>
                            <span>Kembali ke Halaman Admin</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         MODAL OVERLAY
         ══════════════════════════════════════════════════════════ --}}
    <div
        x-cloak
        x-show="view === 'success' || view === 'failed'"
        x-transition:enter="transition duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm px-4"
    >

        {{-- ── Modal SUCCESS ──────────────────────────────────── --}}
        <div
            x-cloak
            x-show="view === 'success'"
            class="relative w-full max-w-xs bg-stone-900 rounded-2xl shadow-2xl p-8 text-center border border-stone-800"
        >
            <div class="mx-auto w-20 h-20 bg-green-950/50 border border-green-500/30 rounded-full flex items-center justify-center mb-4 relative">
                <div class="absolute inset-0 bg-green-500 rounded-full animate-ping opacity-10"></div>
                <div class="w-14 h-14 bg-green-600 rounded-full flex items-center justify-center z-10 text-white">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-xl font-bold text-stone-100">Login Berhasil</h2>
            <p class="text-stone-400 text-sm mt-1 mb-3">Mengalihkan ke Control Panel…</p>
            <div class="h-1 rounded-full bg-stone-800 overflow-hidden">
                <div class="h-full bg-amber-500 rounded-full" style="animation: grow 1.6s ease-in-out forwards;"></div>
            </div>
        </div>

        {{-- ── Modal FAILED ───────────────────────────────────── --}}
        <div
            x-cloak
            x-show="view === 'failed'"
            class="relative w-full max-w-xs bg-stone-900 rounded-2xl shadow-2xl p-8 text-center border border-stone-800"
        >
            <div class="mx-auto w-20 h-20 bg-red-950/50 border border-red-500/30 rounded-full flex items-center justify-center mb-4 relative">
                <div class="absolute inset-0 bg-red-500 rounded-full animate-ping opacity-10"></div>
                <div class="w-14 h-14 bg-red-600 rounded-full flex items-center justify-center z-10 text-white">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-xl font-bold text-stone-100 mb-1">Login Gagal</h2>
            <p class="text-stone-400 text-sm mb-4" x-text="errorMessage"></p>
            <button
                @click="view = 'form'; password = '';"
                class="text-amber-500 font-bold hover:text-amber-400 transition text-sm"
            >
                Coba Lagi
            </button>
        </div>

    </div>

</div>

<style>
    @keyframes grow {
        from { width: 0%; }
        to   { width: 100%; }
    }
</style>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
    function superLoginApp() {
        return {
            email: '',
            password: '',
            showPass: false,
            loading: false,
            view: 'form',
            errorMessage: 'Email atau password salah.',

            async doLogin() {
                if (!this.email || !this.password) return;
                this.loading = true;

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                try {
                    const response = await fetch('{{ route("superadmin.login.post") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            email: this.email.trim(),
                            password: this.password,
                        }),
                    });

                    this.loading = false;
                    const data = await response.json();

                    if (response.ok && data.success) {
                        this.view = 'success';
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1800);
                    } else {
                        this.errorMessage = data.message || 'Email atau password salah.';
                        this.view = 'failed';
                    }
                } catch (err) {
                    this.loading = false;
                    this.errorMessage = 'Terjadi kesalahan koneksi.';
                    this.view = 'failed';
                    console.error('Superadmin login error:', err);
                }
            }
        };
    }
</script>

@endsection
