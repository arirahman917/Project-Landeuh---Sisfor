{{-- MODAL LIBURKAN PAKET CORPORATE --}}
<div id="modalLiburkanPaket"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm hidden"
>
    <div class="relative w-full max-w-2xl mx-4 bg-[#fdf6e3] rounded-3xl shadow-2xl border border-amber-200/60 overflow-hidden
                animate-[modalIn_0.25s_ease-out_forwards] max-h-[92vh] flex flex-col" style="font-family:'Georgia',serif;">
        <div class="h-1 w-full bg-red-500"></div>
        <div class="flex items-center justify-between px-8 pt-7 pb-0">
            <div>
                <h2 class="text-xl font-bold text-stone-800 tracking-tight">Liburkan Paket (Blokir Tanggal)</h2>
                <p class="text-xs text-stone-400 mt-0.5">Tentukan paket corporate dan tanggal yang ingin diliburkan</p>
            </div>
            <button onclick="closeLiburPaketModal()" class="p-2 rounded-xl text-stone-400 hover:bg-stone-200/60 hover:text-stone-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Form Content --}}
        <div id="liburPaketFormWrap" class="px-8 pt-5 pb-3 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Pilih Paket yang Akan Diliburkan</label>
                <div id="liburPaketCheckboxes" class="grid grid-cols-1 gap-2.5 p-3.5 bg-white rounded-xl border border-stone-200 transition-colors">
                    <!-- Checkboxes rendered dynamically -->
                </div>
                <p id="liburPaket_categories_err" class="hidden text-xs text-red-600 font-medium mt-1.5 flex items-center gap-1.5">
                    <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                    <span></span>
                </p>
            </div>

            <div>
                <label for="liburPaket_name" class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Nama Periode Libur / Alasan</label>
                <input type="text" id="liburPaket_name" placeholder="Misal: Event Tertutup, Libur Seasonal"
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 text-sm
                           focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"/>
                <p id="liburPaket_name_err" class="hidden text-xs text-red-600 font-medium mt-1.5 flex items-center gap-1.5">
                    <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                    <span></span>
                </p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Pilih Tanggal Libur</label>
                <input type="text" id="liburPaket_dates" class="hidden">
                <button type="button" id="btnOpenKalenderLiburPaket"
                    class="w-full px-5 py-3.5 rounded-2xl border-2 border-dashed border-red-300 bg-red-50/50 hover:bg-red-100/50 text-red-700 font-bold flex items-center justify-center gap-2 transition shadow-sm active:scale-[0.98]">
                    <iconify-icon icon="lucide:calendar-plus" class="text-xl"></iconify-icon>
                    Pilih Tanggal Blokir
                </button>
                <p id="liburPaket_dates_err" class="hidden text-xs text-red-600 font-medium mt-1.5 flex items-center gap-1.5">
                    <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0"></iconify-icon>
                    <span></span>
                </p>
            </div>
        </div>

        {{-- Conflict Content (Shown only if conflict exists) --}}
        <div id="liburPaketConflictWrap" class="px-6 sm:px-8 pt-5 pb-3 hidden overflow-y-auto flex-1">
            <div class="p-3 bg-red-50 text-red-700 rounded-xl border border-red-200 text-xs font-semibold mb-4 flex items-start gap-2">
                <iconify-icon icon="lucide:triangle-alert" class="text-base shrink-0 mt-0.5"></iconify-icon>
                <p class="leading-relaxed">Ditemukan pesanan aktif pada paket & tanggal terpilih. Silakan reschedule/hubungi tamu terlebih dahulu.</p>
            </div>
            <div id="liburPaketConflictList" class="space-y-3 p-0.5">
                <!-- Conflicts list -->
            </div>
        </div>

        {{-- Footer Actions --}}
        <div class="flex items-center justify-end gap-3 px-8 pb-7 pt-2">
            <button onclick="closeLiburPaketModal()"
                class="px-6 py-2.5 rounded-full text-sm font-semibold text-stone-600 bg-stone-100 hover:bg-stone-200 transition">Batal</button>
            
            <button id="btnSaveLiburPaket" onclick="submitLiburPaket()"
                class="px-8 py-2.5 rounded-full text-sm font-bold text-[#fdf6e3] bg-gradient-to-r from-red-500 to-red-600
                       hover:from-red-600 hover:to-red-700 shadow-lg shadow-red-900/20 transition-all active:scale-[0.98] flex items-center gap-2">
                <iconify-icon icon="lucide:check" class="text-base"></iconify-icon> Terapkan Libur
            </button>

            <button id="btnSaveAfterLiburPaketConflictsCleared" onclick="submitLiburPaket()" class="hidden px-8 py-2.5 rounded-full text-sm font-bold text-white bg-green-600 hover:bg-green-700 transition-all shadow-md active:scale-95">
                Konflik Bersih, Simpan Libur
            </button>
        </div>
    </div>
</div>

{{-- MODAL ALERT VALIDASI / ERROR MODERN (LIBURKAN PAKET) --}}
<div id="modalLiburPaketAlert"
    class="fixed inset-0 z-[250] flex items-center justify-center bg-black/55 backdrop-blur-sm hidden"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="liburPaketAlertTitle"
    aria-describedby="liburPaketAlertMsg"
    onclick="if(event.target===this) closeLiburPaketAlert()"
>
    <div id="liburPaketAlertBox"
         class="relative w-full max-w-sm mx-4 bg-[#fdf6e3] rounded-3xl shadow-2xl border border-amber-200/70 overflow-hidden
                animate-[modalIn_0.22s_ease-out_forwards]"
         style="font-family:'Georgia',serif;">
        {{-- Top gradient accent bar --}}
        <div id="liburPaketAlertBar" class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-orange-500 to-red-500"></div>

        <div class="p-7 text-center">
            <div id="liburPaketAlertIconWrap"
                 class="w-16 h-16 bg-amber-100/90 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner ring-4 ring-amber-50">
                <iconify-icon id="liburPaketAlertIcon" icon="lucide:alert-triangle" class="text-3xl"></iconify-icon>
            </div>

            <h3 id="liburPaketAlertTitle" class="text-lg font-bold text-stone-800 tracking-tight mb-2">
                Data Belum Lengkap
            </h3>
            <p id="liburPaketAlertMsg" class="text-sm text-stone-600 leading-relaxed mb-6">
                Mohon lengkapi semua data yang diperlukan sebelum menerapkan libur.
            </p>

            <button type="button" id="btnCloseLiburPaketAlert" onclick="closeLiburPaketAlert()"
                class="w-full px-6 py-2.5 rounded-full text-sm font-bold text-[#fdf6e3]
                       bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a]
                       shadow-lg shadow-green-900/20 transition-all active:scale-[0.98]
                       flex items-center justify-center gap-2 cursor-pointer">
                <iconify-icon icon="lucide:check" class="text-base"></iconify-icon>
                <span id="liburPaketAlertBtnText">Mengerti, Lengkapi</span>
            </button>
        </div>
    </div>
</div>

<style>
@keyframes modalIn {
    from { opacity: 0; transform: scale(0.94) translateY(8px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}
@keyframes liburShake {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-4px); }
    40%, 80% { transform: translateX(4px); }
}
.libur-field-shake {
    animation: liburShake 0.32s ease-in-out;
}
</style>
