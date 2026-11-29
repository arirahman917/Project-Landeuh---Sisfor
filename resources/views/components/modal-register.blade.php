<div id="registerModalOverlay"
     data-google-url="{{ route('auth.google') }}"
     data-register-url="{{ route('register.post') }}"
     data-verification-url="{{ route('verification.send') }}"
     class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black/50 opacity-0 invisible transition-opacity duration-300 px-4">

    <div id="modalRegisterMain" class="relative w-full max-w-md bg-[#F8EDD8] rounded-[1.5rem] shadow-2xl p-6 md:p-8 transform scale-95 transition-transform duration-300 hidden">
        <button type="button" onclick="closeRegisterModal()" aria-label="Tutup modal daftar" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800 z-10 cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-8 relative z-10">Daftar</h2>

        <div class="space-y-4 relative z-10">
            <a href="{{ route('auth.google') }}" id="btnGoogleRegister" class="w-full flex items-center justify-center gap-3 bg-white hover:bg-gray-50 text-gray-700 py-3 rounded-full font-semibold shadow-sm border border-gray-200">
                <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Google
            </a>
            <div class="text-center mt-6">
                <button type="button" onclick="showManualForm()" class="text-blue-500 font-semibold hover:text-blue-700 cursor-pointer">Metode lain</button>
            </div>
        </div>

        <div class="text-center mt-4 relative z-10">
            <p class="text-sm text-gray-600">Sudah punya akun? <button type="button" onclick="closeRegisterModal(true); setTimeout(() => openLoginModal('preserve'), 300)" class="text-blue-500 font-bold hover:text-blue-700 cursor-pointer">Klik Log In</button></p>
        </div>

        <p class="text-center text-xs text-gray-500 mt-4 relative z-10">
            Dengan melanjutkan, kamu setuju dengan aturan penggunaan aplikasi ini.
        </p>
    </div>

    <div id="modalRegisterManual" class="relative w-full max-w-lg bg-[#F8EDD8] rounded-[1.5rem] shadow-2xl p-6 md:p-8 transform scale-95 transition-transform duration-300 hidden">
        <button type="button" onclick="closeRegisterModal()" aria-label="Tutup modal daftar manual" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800 z-10 cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6 relative z-10">Daftar</h2>

        <form id="formRegisterManual" onsubmit="handleRegisterSubmit(event)" class="space-y-4 relative z-10">
            <div>
                <label for="regName" class="block text-xs font-bold text-gray-800 mb-1">Nama Lengkap sesuai KTP</label>
                <input type="text" id="regName" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-[#3a523a] focus:ring-1 focus:ring-[#3a523a] text-sm" placeholder="Masukkan Nama Lengkap sesuai KTP">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="regEmail" class="block text-xs font-bold text-gray-800 mb-1">Email</label>
                    <input type="email" id="regEmail" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-[#3a523a] focus:ring-1 focus:ring-[#3a523a] text-sm" placeholder="Masukkan Email">
                </div>
                <div>
                    <label for="regPhone" class="block text-xs font-bold text-gray-800 mb-1">No. Telfon</label>
                    <input type="tel" id="regPhone" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-[#3a523a] focus:ring-1 focus:ring-[#3a523a] text-sm" placeholder="Masukkan No. Telfon">
                </div>
            </div>

            <div>
                <label for="regPassword" class="block text-xs font-bold text-gray-800 mb-1">Password</label>
                <div class="relative">
                    <input type="password" id="regPassword" required class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-[#3a523a] focus:ring-1 focus:ring-[#3a523a] text-sm pr-10" placeholder="Masukkan Password">
                    <button type="button" onclick="togglePasswordVisibility('regPassword')" aria-label="Tampilkan password" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 cursor-pointer">
                        <svg id="regPassword-eye" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="regPassword-eye-slash" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" id="regSubmitBtn" class="w-full flex items-center justify-center gap-2 bg-[#2f4f4f] hover:bg-[#233b3b] text-white font-bold py-3.5 rounded-full shadow-md disabled:bg-gray-400 disabled:cursor-not-allowed cursor-pointer">
                    <span id="regBtnText">Daftar</span>
                    <svg id="regBtnSpinner" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
            <div class="text-center mt-2">
                <button type="button" onclick="showMainRegister()" class="text-blue-500 font-semibold hover:text-blue-700 cursor-pointer">Kembali</button>
            </div>
        </form>

        <div class="text-center mt-3 relative z-10">
            <p class="text-sm text-gray-600">Sudah punya akun? <button type="button" onclick="closeRegisterModal(true); setTimeout(() => openLoginModal('preserve'), 300)" class="text-blue-500 font-bold hover:text-blue-700 cursor-pointer">Klik Log In</button></p>
        </div>

        <p class="text-center text-xs text-gray-500 mt-4 relative z-10">
            Dengan melanjutkan, kamu setuju dengan aturan penggunaan aplikasi ini.
        </p>
    </div>

    <div id="modalVerification" class="relative w-full max-w-sm bg-[#F8EDD8] rounded-2xl shadow-2xl p-8 transform scale-95 transition-transform duration-300 hidden text-center border border-white/50">
        <h2 class="text-xl font-bold text-gray-800 mb-4 relative z-10">Cek Email Anda</h2>
        <div class="mb-6 relative z-10">
            <div class="w-16 h-16 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <p class="text-sm text-gray-600 leading-relaxed" id="verifStatusText">
                Email verifikasi sedang dikirim ke <br>
                <span id="verifEmailDisplay" class="text-blue-600 font-bold">xxxxxx@gmail.com</span>
            </p>
            <p class="text-xs text-gray-500 mt-2">Silakan periksa kotak masuk atau folder spam Anda.</p>
        </div>
        <div class="flex flex-col gap-3 relative z-10">
            <button type="button" onclick="window.finishVerification()" class="w-full bg-[#2f4f4f] hover:bg-[#233b3b] text-white font-bold py-2.5 rounded-full shadow-md text-sm cursor-pointer">
                OK, Mengerti
            </button>
            <button type="button" id="resendVerifBtn" onclick="window.resendVerification()" disabled class="w-full text-blue-500 font-semibold hover:text-blue-700 text-sm disabled:text-gray-400 disabled:cursor-not-allowed cursor-pointer">
                Kirim Ulang (60s)
            </button>
        </div>
    </div>

    <div id="modalSuccess" class="relative w-full max-w-xs bg-white rounded-2xl shadow-2xl p-8 transform scale-95 transition-transform duration-300 hidden text-center">
        <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-4 relative">
            <div class="w-14 h-14 bg-[#34c759] rounded-full flex items-center justify-center z-10">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
        </div>
        <h2 class="text-xl font-bold text-gray-800">Daftar Berhasil</h2>
    </div>

    <div id="modalFailed" class="relative w-full max-w-xs bg-white rounded-2xl shadow-2xl p-8 transform scale-95 transition-transform duration-300 hidden text-center">
        <div class="mx-auto w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mb-4 relative">
            <div class="w-14 h-14 bg-[#ff3b30] rounded-full flex items-center justify-center z-10">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </div>
        </div>
        <h2 class="text-xl font-bold text-gray-800 mb-4">Daftar Gagal</h2>
        <button type="button" onclick="showManualForm()" class="text-blue-500 font-bold hover:text-blue-700 text-sm cursor-pointer">Coba Lagi</button>
    </div>
</div>
