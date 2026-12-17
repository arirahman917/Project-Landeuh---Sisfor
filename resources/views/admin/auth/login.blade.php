@extends('layouts.blank')
@section('content')

<div class="relative min-h-screen w-full flex items-center justify-center overflow-hidden font-sans py-4 sm:py-6 px-4">

    {{-- ── BACKGROUND ──────────────────────────────────────────── --}}
    <div class="absolute inset-0 z-0">
        <img
            src="{{ asset('images/akomodasi/carousel/a.webp') }}"
            alt="Background akomodasi"
            class="w-full h-full object-cover"
        />
        <div class="absolute inset-0 bg-gradient-to-br from-stone-900/70 via-stone-800/50 to-amber-900/60 backdrop-blur-[2px]"></div>
        <svg class="absolute inset-0 w-full h-full opacity-[0.04] pointer-events-none" xmlns="http://www.w3.org/2000/svg">
            <filter id="noise">
                <feTurbulence type="fractalNoise" baseFrequency="0.65" numOctaves="3" stitchTiles="stitch"/>
                <feColorMatrix type="saturate" values="0"/>
            </filter>
            <rect width="100%" height="100%" filter="url(#noise)"/>
        </svg>
    </div>

    {{-- ── DECORATIVE RINGS ────────────────────────────────────── --}}
    <div class="absolute top-16 left-16 w-64 h-64 rounded-full border border-amber-400/20 animate-[spin_30s_linear_infinite] hidden md:block pointer-events-none"></div>
    <div class="absolute bottom-20 right-20 w-96 h-96 rounded-full border border-amber-400/10 animate-[spin_45s_linear_infinite_reverse] hidden md:block pointer-events-none"></div>

    {{-- ══════════════════════════════════════════════════════════
         FORM CARD
         ══════════════════════════════════════════════════════════ --}}
    <div id="loginFormCard" class="relative z-10 w-full max-w-[420px] mx-auto transition duration-300 ease-out">
        <div class="bg-[#fdf6e3]/95 backdrop-blur-xl rounded-3xl shadow-2xl shadow-black/40 overflow-hidden border border-amber-200/60">

            <div class="h-1 w-full bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-600"></div>

            <div class="px-7 sm:px-8 py-6 sm:py-7">

                <div class="text-center mb-5 sm:mb-6">
                    <div class="flex justify-center gap-2 mb-2 opacity-60">
                        <svg width="44" height="20" viewBox="0 0 52 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 20 Q8 6 18 12 Q20 2 28 8 Q34 2 42 10 Q46 4 52 16" stroke="#d97706" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M0 22 Q7 12 14 16 Q17 8 24 12" stroke="#f59e0b" stroke-width="1.5" fill="none" stroke-linecap="round" opacity="0.5"/>
                        </svg>
                        <svg width="44" height="20" viewBox="0 0 52 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="-scale-x-100">
                            <path d="M2 20 Q8 6 18 12 Q20 2 28 8 Q34 2 42 10 Q46 4 52 16" stroke="#d97706" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M0 22 Q7 12 14 16 Q17 8 24 12" stroke="#f59e0b" stroke-width="1.5" fill="none" stroke-linecap="round" opacity="0.5"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl sm:text-[26px] font-bold tracking-tight text-stone-800 font-serif">
                        Login Admin
                    </h1>
                    <p class="text-stone-500 text-xs sm:text-sm mt-0.5 tracking-wide">Dashboard Reservasi Akomodasi</p>
                </div>

                <form id="adminLoginForm" method="POST" action="{{ route('admin.login.post') }}" novalidate class="space-y-3.5 sm:space-y-4">

                    <div>
                        <label for="adminLoginEmail" class="block text-[11px] font-semibold text-stone-600 mb-1 tracking-wider uppercase">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-amber-600 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input
                                id="adminLoginEmail"
                                name="email"
                                type="email"
                                placeholder="Masukkan Email"
                                autocomplete="username"
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 placeholder-stone-400 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                            />
                        </div>
                    </div>

                    <div>
                        <label for="adminLoginPassword" class="block text-[11px] font-semibold text-stone-600 mb-1 tracking-wider uppercase">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-amber-600 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </span>
                            <input
                                id="adminLoginPassword"
                                name="password"
                                type="password"
                                placeholder="Masukkan Password"
                                autocomplete="current-password"
                                class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 placeholder-stone-400 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                            />
                            <button
                                type="button"
                                id="btnToggleAdminPass"
                                class="absolute inset-y-0 right-3.5 flex items-center text-stone-400 hover:text-amber-600 transition cursor-pointer"
                                tabindex="-1"
                                aria-label="Tampilkan password"
                            >
                                <svg id="iconEyeOpen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="iconEyeClosed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        id="btnAdminLoginSubmit"
                        class="w-full py-2.5 sm:py-3 rounded-xl bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a] text-[#fdf6e3] font-bold text-sm sm:text-base tracking-wide shadow-md shadow-green-900/25 transition-all duration-200 active:scale-[0.98] disabled:opacity-60 flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <svg id="adminLoginSpinner" class="animate-spin w-4 h-4 shrink-0 hidden" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                        </svg>
                        <span id="adminLoginBtnText">Log In</span>
                    </button>

                    <div class="text-center mt-3">
                        <p class="text-xs text-stone-500">
                            Belum punya akun admin?
                            <a href="{{ route('admin.register') }}" class="font-bold text-amber-700 hover:text-amber-900 hover:underline transition">Daftar di sini</a>
                        </p>
                    </div>

                </form>

                <p class="text-center text-stone-400 text-[11px] mt-4 leading-relaxed">
                    Dengan melanjutkan, kamu setuju dengan aturan penggunaan aplikasi ini.
                </p>

                <div class="flex justify-center mt-3 opacity-30">
                    <svg width="60" height="14" viewBox="0 0 72 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M2 12 Q12 2 22 8 Q27 0 36 6 Q44 0 50 8 Q60 2 70 12" stroke="#d97706" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    </svg>
                </div>

            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════
         MODAL OVERLAY
         ══════════════════════════════════════════════════════════ --}}
    <div id="adminLoginModalOverlay" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm px-4 hidden">

        <div id="modalLoginSuccess" class="relative w-full max-w-xs bg-white rounded-2xl shadow-2xl p-8 text-center hidden">
            <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-4 relative">
                <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-20"></div>
                <div class="w-14 h-14 bg-[#34c759] rounded-full flex items-center justify-center z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Log In Berhasil</h2>
            <p class="text-gray-400 text-sm mt-1 mb-3">Mengalihkan ke dashboard…</p>
            <div class="h-1 rounded-full bg-gray-100 overflow-hidden">
                <div class="h-full bg-[#34c759] rounded-full login-progress-fill"></div>
            </div>
        </div>

        <div id="modalLoginFailed" class="relative w-full max-w-xs bg-white rounded-2xl shadow-2xl p-8 text-center hidden">
            <div class="mx-auto w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mb-4 relative">
                <div class="absolute inset-0 bg-red-200 rounded-full animate-ping opacity-20"></div>
                <div class="w-14 h-14 bg-[#ff3b30] rounded-full flex items-center justify-center z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-xl font-bold text-gray-800 mb-1">Log In Gagal</h2>
            <p id="adminLoginErrorText" class="text-gray-400 text-sm mb-4">Email atau password tidak valid.</p>
            <button type="button" id="btnRetryAdminLogin" class="text-blue-500 font-bold hover:text-blue-700 transition text-sm cursor-pointer">
                Coba Lagi
            </button>
        </div>

    </div>

</div>

<style nonce="{{ $cspNonce ?? '' }}">
    @keyframes grow {
        from { width: 0%; }
        to   { width: 100%; }
    }
    .login-progress-fill {
        animation: grow 1.6s ease-in-out forwards;
    }
</style>

<script nonce="{{ $cspNonce ?? '' }}">
    (function () {
        const formCard = document.getElementById('loginFormCard');
        const loginForm = document.getElementById('adminLoginForm');
        const overlay = document.getElementById('adminLoginModalOverlay');
        const successModal = document.getElementById('modalLoginSuccess');
        const failedModal = document.getElementById('modalLoginFailed');
        const emailInput = document.getElementById('adminLoginEmail');
        const passwordInput = document.getElementById('adminLoginPassword');
        const togglePassBtn = document.getElementById('btnToggleAdminPass');
        const iconEyeOpen = document.getElementById('iconEyeOpen');
        const iconEyeClosed = document.getElementById('iconEyeClosed');
        const submitBtn = document.getElementById('btnAdminLoginSubmit');
        const spinner = document.getElementById('adminLoginSpinner');
        const btnText = document.getElementById('adminLoginBtnText');
        const errorText = document.getElementById('adminLoginErrorText');
        const retryBtn = document.getElementById('btnRetryAdminLogin');

        let loading = false;
        let showPass = false;

        function setView(view) {
            formCard.classList.toggle('hidden', view !== 'form');
            overlay.classList.toggle('hidden', view === 'form');
            successModal.classList.toggle('hidden', view !== 'success');
            failedModal.classList.toggle('hidden', view !== 'failed');
        }

        function setLoading(state) {
            loading = state;
            submitBtn.disabled = state;
            spinner.classList.toggle('hidden', !state);
            btnText.textContent = state ? 'Memproses...' : 'Log In';
        }

        function retryLogin() {
            setView('form');
            passwordInput.value = '';
        }

        window.showLoginManualForm = retryLogin;

        togglePassBtn?.addEventListener('click', function () {
            showPass = !showPass;
            passwordInput.type = showPass ? 'text' : 'password';
            iconEyeOpen.classList.toggle('hidden', showPass);
            iconEyeClosed.classList.toggle('hidden', !showPass);
            togglePassBtn.setAttribute('aria-label', showPass ? 'Sembunyikan password' : 'Tampilkan password');
        });

        async function doLogin() {
            if (loading) return;
            setLoading(true);

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const response = await fetch('/admin/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        email: emailInput.value.trim(),
                        password: passwordInput.value,
                    }),
                });

                setLoading(false);
                const data = await response.json();

                if (response.ok) {
                    setView('success');
                    setTimeout(function () {
                        window.location.href = data.redirect || '/admin/dashboard';
                    }, 1800);
                } else {
                    errorText.textContent = data.message || 'Email atau password tidak valid.';
                    setView('failed');
                }
            } catch (err) {
                setLoading(false);
                errorText.textContent = 'Terjadi kesalahan koneksi.';
                setView('failed');
            }
        }

        loginForm?.addEventListener('submit', function (e) {
            e.preventDefault();
            doLogin();
        });
        retryBtn?.addEventListener('click', retryLogin);
    })();
</script>

@endsection
