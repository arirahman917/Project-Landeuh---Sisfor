@extends('layouts.blank')
@section('content')

<div class="relative min-h-screen w-full flex items-center justify-center overflow-hidden font-sans py-4 sm:py-6 px-4">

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

    <div class="absolute top-16 left-16 w-64 h-64 rounded-full border border-amber-400/20 animate-[spin_30s_linear_infinite] hidden md:block pointer-events-none"></div>
    <div class="absolute bottom-20 right-20 w-96 h-96 rounded-full border border-amber-400/10 animate-[spin_45s_linear_infinite_reverse] hidden md:block pointer-events-none"></div>

    <div id="registerFormCard" class="relative z-10 w-full max-w-lg sm:max-w-xl mx-auto">
        <div class="bg-[#fdf6e3]/95 backdrop-blur-xl rounded-3xl shadow-2xl shadow-black/40 overflow-hidden border border-amber-200/60">

            <div class="h-1 w-full bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-600"></div>

            <div class="px-6 sm:px-8 py-5 sm:py-6">

                <div class="text-center mb-4 sm:mb-5">
                    <div class="flex justify-center gap-2 mb-2 opacity-60">
                        <svg width="44" height="20" viewBox="0 0 52 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 20 Q8 6 18 12 Q20 2 28 8 Q34 2 42 10 Q46 4 52 16" stroke="#d97706" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        </svg>
                        <svg width="44" height="20" viewBox="0 0 52 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="-scale-x-100">
                            <path d="M2 20 Q8 6 18 12 Q20 2 28 8 Q34 2 42 10 Q46 4 52 16" stroke="#d97706" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl sm:text-[26px] font-bold tracking-tight text-stone-800 font-serif">
                        Daftar Admin Baru
                    </h1>
                    <p class="text-stone-500 text-xs sm:text-sm mt-0.5 tracking-wide">Pendaftaran Akun Pengelola Akomodasi</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-x-4 sm:gap-y-3.5">

                    <div class="sm:col-span-7">
                        <label for="regName" class="block text-[11px] font-semibold text-stone-600 mb-1 tracking-wider uppercase">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-amber-600 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </span>
                            <input
                                id="regName"
                                type="text"
                                placeholder="Nama Lengkap Anda"
                                class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 placeholder-stone-400 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                            />
                        </div>
                    </div>

                    <div class="sm:col-span-5">
                        <label for="btnGenderSelect" class="block text-[11px] font-semibold text-stone-600 mb-1 tracking-wider uppercase">Jenis Kelamin</label>
                        <div class="relative" id="genderDropdownContainer">
                            <span class="absolute inset-y-0 left-3 flex items-center text-amber-600 pointer-events-none z-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </span>

                            <button
                                id="btnGenderSelect"
                                type="button"
                                class="w-full pl-9 pr-8 py-2.5 rounded-xl border border-stone-200 hover:border-amber-300 hover:bg-white bg-white/80 text-left text-xs sm:text-sm transition-all duration-200 flex items-center justify-between shadow-2xs cursor-pointer select-none"
                                aria-haspopup="listbox"
                                aria-expanded="false"
                            >
                                <span id="genderDisplayLabel" class="truncate text-stone-400">Pilih Gender</span>
                            </button>

                            <span id="genderChevronWrap" class="absolute inset-y-0 right-2.5 flex items-center pointer-events-none transition-transform duration-200 z-10 text-stone-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </span>

                            <div
                                id="genderDropdownMenu"
                                class="hidden absolute left-0 right-0 mt-1.5 z-30 bg-white/95 backdrop-blur-md rounded-2xl shadow-xl shadow-stone-900/10 border border-amber-200/80 p-1.5 space-y-1 min-w-[150px]"
                                role="listbox"
                            >
                                <button
                                    type="button"
                                    data-gender-option="Laki-laki"
                                    class="gender-option-btn w-full px-3 py-2 rounded-xl text-left text-xs flex items-center justify-between transition-colors duration-150 group cursor-pointer text-stone-700 hover:bg-amber-50/60 hover:text-stone-900"
                                    role="option"
                                    aria-selected="false"
                                >
                                    <div class="flex items-center gap-2">
                                        <span class="gender-icon-badge w-5 h-5 rounded-md flex items-center justify-center transition-colors shrink-0 bg-stone-100 text-stone-500 group-hover:bg-amber-100 group-hover:text-amber-700">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <circle cx="10" cy="14" r="5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 5l-5.4 5.4M19 5h-4M19 5v4"/>
                                            </svg>
                                        </span>
                                        <span>Laki-laki</span>
                                    </div>
                                    <svg class="gender-check w-3.5 h-3.5 text-amber-600 shrink-0 hidden" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>

                                <button
                                    type="button"
                                    data-gender-option="Perempuan"
                                    class="gender-option-btn w-full px-3 py-2 rounded-xl text-left text-xs flex items-center justify-between transition-colors duration-150 group cursor-pointer text-stone-700 hover:bg-amber-50/60 hover:text-stone-900"
                                    role="option"
                                    aria-selected="false"
                                >
                                    <div class="flex items-center gap-2">
                                        <span class="gender-icon-badge w-5 h-5 rounded-md flex items-center justify-center transition-colors shrink-0 bg-stone-100 text-stone-500 group-hover:bg-amber-100 group-hover:text-amber-700">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <circle cx="12" cy="9" r="5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v7M9 18h6"/>
                                            </svg>
                                        </span>
                                        <span>Perempuan</span>
                                    </div>
                                    <svg class="gender-check w-3.5 h-3.5 text-amber-600 shrink-0 hidden" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="regPhone" class="block text-[11px] font-semibold text-stone-600 mb-1 tracking-wider uppercase">No. WhatsApp</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-amber-600 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </span>
                            <input
                                id="regPhone"
                                type="text"
                                placeholder="Contoh: 08123456789"
                                class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 placeholder-stone-400 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                            />
                        </div>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="regEmail" class="block text-[11px] font-semibold text-stone-600 mb-1 tracking-wider uppercase">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-amber-600 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input
                                id="regEmail"
                                type="email"
                                placeholder="admin@contoh.com"
                                class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 placeholder-stone-400 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                            />
                        </div>
                    </div>

                    <div class="sm:col-span-12">
                        <label for="regPassword" class="block text-[11px] font-semibold text-stone-600 mb-1 tracking-wider uppercase">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-amber-600 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </span>
                            <input
                                id="regPassword"
                                type="password"
                                placeholder="Masukkan Password (min. 6 karakter)"
                                class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 placeholder-stone-400 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"
                            />
                            <button
                                id="btnToggleRegPass"
                                type="button"
                                class="absolute inset-y-0 right-3.5 flex items-center text-stone-400 hover:text-amber-600 transition cursor-pointer"
                                tabindex="-1"
                                aria-label="Tampilkan password"
                            >
                                <svg id="regEyeOpen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="regEyeClosed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="sm:col-span-12 pt-1">
                        <button
                            id="btnAdminRegisterSubmit"
                            type="button"
                            class="w-full py-2.5 sm:py-3 rounded-xl bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a] text-[#fdf6e3] font-bold text-sm sm:text-base tracking-wide shadow-md shadow-green-900/25 transition-all duration-200 active:scale-[0.98] disabled:opacity-60 flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <svg id="regSpinner" class="animate-spin w-4 h-4 shrink-0 hidden" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                            </svg>
                            <span id="regBtnText">Daftar Sekarang</span>
                        </button>
                    </div>

                </div>

                <div class="text-center mt-3 sm:mt-4">
                    <p class="text-xs text-stone-500">
                        Sudah punya akun?
                        <a href="{{ route('admin.login') }}" class="font-bold text-amber-700 hover:text-amber-900 hover:underline transition">Login di sini</a>
                    </p>
                </div>

            </div>
        </div>
    </div>

    <div id="registerModalOverlay" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm px-4 hidden">

        <div id="modalRegisterSuccess" class="relative w-full max-w-sm bg-white rounded-2xl shadow-2xl p-8 text-center hidden">
            <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-4 relative">
                <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-20"></div>
                <div class="w-14 h-14 bg-[#34c759] rounded-full flex items-center justify-center z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Pendaftaran Berhasil</h2>
            <p id="regSuccessMessage" class="text-gray-500 text-sm mt-2 mb-4"></p>
            <a href="{{ route('admin.login') }}" class="inline-block px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-xl font-bold text-sm transition">
                Ke Halaman Login
            </a>
        </div>

        <div id="modalRegisterFailed" class="relative w-full max-w-xs bg-white rounded-2xl shadow-2xl p-8 text-center hidden">
            <div class="mx-auto w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mb-4 relative">
                <div class="absolute inset-0 bg-red-200 rounded-full animate-ping opacity-20"></div>
                <div class="w-14 h-14 bg-[#ff3b30] rounded-full flex items-center justify-center z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
            </div>
            <h2 class="text-xl font-bold text-gray-800 mb-1">Registrasi Gagal</h2>
            <p id="regErrorMessage" class="text-gray-500 text-sm mb-4"></p>
            <button id="btnRetryRegister" type="button" class="text-blue-500 font-bold hover:text-blue-700 transition text-sm cursor-pointer">
                Coba Lagi
            </button>
        </div>

    </div>

</div>

<script nonce="{{ $cspNonce ?? '' }}">
    (function () {
        const formCard = document.getElementById('registerFormCard');
        const overlay = document.getElementById('registerModalOverlay');
        const successModal = document.getElementById('modalRegisterSuccess');
        const failedModal = document.getElementById('modalRegisterFailed');
        const successMsgEl = document.getElementById('regSuccessMessage');
        const errorMsgEl = document.getElementById('regErrorMessage');

        const nameInput = document.getElementById('regName');
        const phoneInput = document.getElementById('regPhone');
        const emailInput = document.getElementById('regEmail');
        const passwordInput = document.getElementById('regPassword');

        const genderContainer = document.getElementById('genderDropdownContainer');
        const genderBtn = document.getElementById('btnGenderSelect');
        const genderLabel = document.getElementById('genderDisplayLabel');
        const genderChevron = document.getElementById('genderChevronWrap');
        const genderMenu = document.getElementById('genderDropdownMenu');
        const genderOptions = document.querySelectorAll('.gender-option-btn');

        const togglePassBtn = document.getElementById('btnToggleRegPass');
        const eyeOpen = document.getElementById('regEyeOpen');
        const eyeClosed = document.getElementById('regEyeClosed');
        const submitBtn = document.getElementById('btnAdminRegisterSubmit');
        const spinner = document.getElementById('regSpinner');
        const btnText = document.getElementById('regBtnText');
        const retryBtn = document.getElementById('btnRetryRegister');

        let selectedGender = '';
        let genderOpen = false;
        let showPass = false;
        let loading = false;

        function setView(view) {
            formCard.classList.toggle('hidden', view !== 'form');
            overlay.classList.toggle('hidden', view === 'form');
            successModal.classList.toggle('hidden', view !== 'success');
            failedModal.classList.toggle('hidden', view !== 'failed');
        }

        function setGenderOpen(open) {
            genderOpen = open;
            genderMenu.classList.toggle('hidden', !open);
            genderBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            genderBtn.classList.toggle('border-amber-400', open);
            genderBtn.classList.toggle('ring-2', open);
            genderBtn.classList.toggle('ring-amber-400/30', open);
            genderBtn.classList.toggle('bg-white', open);
            genderBtn.classList.toggle('border-stone-200', !open);
            genderChevron.classList.toggle('rotate-180', open);
            genderChevron.classList.toggle('text-amber-600', open);
            genderChevron.classList.toggle('text-stone-400', !open);
        }

        function selectGender(value) {
            selectedGender = value;
            genderLabel.textContent = value;
            genderLabel.classList.remove('text-stone-400');
            genderLabel.classList.add('text-stone-800', 'font-medium');
            genderOptions.forEach(function (btn) {
                const isSelected = btn.dataset.genderOption === value;
                btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                btn.classList.toggle('bg-amber-100/70', isSelected);
                btn.classList.toggle('text-amber-900', isSelected);
                btn.classList.toggle('font-semibold', isSelected);
                btn.classList.toggle('text-stone-700', !isSelected);
                const badge = btn.querySelector('.gender-icon-badge');
                if (badge) {
                    badge.classList.toggle('bg-amber-200/80', isSelected);
                    badge.classList.toggle('text-amber-800', isSelected);
                    badge.classList.toggle('bg-stone-100', !isSelected);
                    badge.classList.toggle('text-stone-500', !isSelected);
                }
                const chk = btn.querySelector('.gender-check');
                if (chk) chk.classList.toggle('hidden', !isSelected);
            });
            setGenderOpen(false);
        }

        genderBtn?.addEventListener('click', function () {
            setGenderOpen(!genderOpen);
        });
        genderBtn?.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setGenderOpen(false);
        });
        genderOptions.forEach(function (btn) {
            btn.addEventListener('click', function () {
                selectGender(btn.dataset.genderOption || '');
            });
        });
        document.addEventListener('click', function (e) {
            if (genderOpen && genderContainer && !genderContainer.contains(e.target)) {
                setGenderOpen(false);
            }
        });

        togglePassBtn?.addEventListener('click', function () {
            showPass = !showPass;
            passwordInput.type = showPass ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', showPass);
            eyeClosed.classList.toggle('hidden', !showPass);
            togglePassBtn.setAttribute('aria-label', showPass ? 'Sembunyikan password' : 'Tampilkan password');
        });

        function setLoading(state) {
            loading = state;
            submitBtn.disabled = state;
            spinner.classList.toggle('hidden', !state);
            btnText.textContent = state ? 'Memproses...' : 'Daftar Sekarang';
        }

        async function doRegister() {
            if (loading) return;
            const name = nameInput.value.trim();
            const phone = phoneInput.value.trim();
            const email = emailInput.value.trim();
            const password = passwordInput.value;

            if (!name || !selectedGender || !phone || !email || !password) {
                errorMsgEl.textContent = 'Semua field wajib diisi.';
                setView('failed');
                return;
            }
            if (password.length < 6) {
                errorMsgEl.textContent = 'Password minimal 6 karakter.';
                setView('failed');
                return;
            }

            setLoading(true);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            try {
                const response = await fetch('{{ route("admin.register.post") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        name: name,
                        gender: selectedGender,
                        phone: phone,
                        email: email,
                        password: password,
                    }),
                });

                setLoading(false);
                const data = await response.json();

                if (response.ok) {
                    successMsgEl.textContent = data.message;
                    setView('success');
                } else {
                    let msg = data.message || 'Pendaftaran gagal.';
                    if (data.errors) {
                        msg = Object.values(data.errors).flat().join(' ');
                    }
                    errorMsgEl.textContent = msg;
                    setView('failed');
                }
            } catch (err) {
                setLoading(false);
                errorMsgEl.textContent = 'Terjadi kesalahan jaringan.';
                setView('failed');
            }
        }

        submitBtn?.addEventListener('click', doRegister);
        retryBtn?.addEventListener('click', function () {
            setView('form');
        });
    })();
</script>

@endsection
