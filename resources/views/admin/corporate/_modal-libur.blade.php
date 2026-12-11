{{-- MODAL LIBURKAN PAKET CORPORATE --}}
<div id="modalLiburkanPaket"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm p-3 sm:p-4 hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalLiburkanPaketTitle"
>
    <div class="relative w-full max-w-2xl bg-[#fdf6e3] rounded-2xl sm:rounded-3xl shadow-2xl border border-amber-200/60 overflow-hidden
                animate-[modalIn_0.25s_ease-out_forwards] max-h-[92dvh] flex flex-col" style="font-family:'Georgia',serif;">
        <div class="h-1 w-full shrink-0 bg-red-500"></div>
        <div class="shrink-0 flex items-start sm:items-center justify-between gap-3 px-5 sm:px-8 pt-5 sm:pt-7 pb-3.5 border-b border-amber-200/50">
            <div>
                <h2 id="modalLiburkanPaketTitle" class="text-lg sm:text-xl font-bold text-stone-900 tracking-tight">Liburkan Paket (Blokir Tanggal)</h2>
                <p class="text-xs text-stone-600 mt-0.5 font-sans">Tentukan paket corporate dan tanggal yang ingin diliburkan</p>
            </div>
            <button type="button" onclick="closeLiburPaketModal()"
                aria-label="Tutup modal liburkan paket"
                class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-stone-600 hover:bg-stone-200/70 hover:text-stone-900 transition shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Form Content --}}
        <div id="liburPaketFormWrap" class="flex-1 min-h-0 overflow-y-auto custom-scrollbar px-5 sm:px-8 pt-4 sm:pt-5 pb-4 space-y-4 font-sans">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Pilih Paket yang Akan Diliburkan</label>
                <div id="liburPaketCheckboxes" class="grid grid-cols-1 gap-2 p-3.5 bg-white rounded-xl border border-stone-200 max-h-[160px] overflow-y-auto custom-scrollbar transition-colors">
                    <!-- Checkboxes rendered dynamically -->
                </div>
                <p id="liburPaket_categories_err" class="hidden text-xs text-red-700 font-medium mt-1.5 flex items-center gap-1.5">
                    <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0" aria-hidden="true"></iconify-icon>
                    <span></span>
                </p>
            </div>

            <div>
                <label for="liburPaket_name" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Nama Periode Libur / Alasan</label>
                <input type="text" id="liburPaket_name" placeholder="Misal: Event Tertutup, Libur Seasonal"
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                           focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                <p id="liburPaket_name_err" class="hidden text-xs text-red-700 font-medium mt-1.5 flex items-center gap-1.5">
                    <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0" aria-hidden="true"></iconify-icon>
                    <span></span>
                </p>
            </div>

            <div>
                <label for="btnOpenKalenderLiburPaket" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Pilih Tanggal Libur</label>
                <input type="text" id="liburPaket_dates" class="hidden">
                <button type="button" id="btnOpenKalenderLiburPaket"
                    class="w-full min-h-[48px] px-4 sm:px-5 py-3.5 rounded-2xl border-2 border-dashed border-red-300 bg-red-50/60 hover:bg-red-100/70 text-red-800 font-bold flex items-center justify-center gap-2 transition shadow-xs active:scale-[0.99] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700">
                    <iconify-icon icon="lucide:calendar-plus" class="text-xl shrink-0" aria-hidden="true"></iconify-icon>
                    <span>Pilih Tanggal Blokir</span>
                </button>
                <p id="liburPaket_dates_err" class="hidden text-xs text-red-700 font-medium mt-1.5 flex items-center gap-1.5">
                    <iconify-icon icon="lucide:alert-circle" class="text-sm shrink-0" aria-hidden="true"></iconify-icon>
                    <span></span>
                </p>
            </div>
        </div>

        {{-- Conflict Content (Shown only if conflict exists) --}}
        <div id="liburPaketConflictWrap" class="flex-1 min-h-0 overflow-y-auto custom-scrollbar px-5 sm:px-8 pt-4 sm:pt-5 pb-4 hidden font-sans">
            <div class="p-3 bg-red-50 text-red-800 rounded-xl border border-red-200 text-xs font-semibold mb-4 flex items-start gap-2">
                <iconify-icon icon="lucide:triangle-alert" class="text-base shrink-0 mt-0.5" aria-hidden="true"></iconify-icon>
                <p class="leading-relaxed">Ditemukan pesanan aktif pada paket & tanggal terpilih. Silakan reschedule/hubungi tamu terlebih dahulu.</p>
            </div>
            <div id="liburPaketConflictList" class="space-y-3 p-0.5">
                <!-- Conflicts list -->
            </div>
        </div>

        {{-- Footer Actions --}}
        <div class="shrink-0 flex flex-wrap items-center justify-end gap-3 px-5 sm:px-8 pb-5 sm:pb-6 pt-3.5 border-t border-amber-200/60 bg-[#fdf6e3] font-sans">
            <button type="button" onclick="closeLiburPaketModal()"
                class="min-h-[44px] px-5 sm:px-6 py-2.5 rounded-full text-sm font-semibold text-stone-700 bg-stone-100 hover:bg-stone-200 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-600">Batal</button>
            
            <button type="button" id="btnSaveLiburPaket" onclick="submitLiburPaket()"
                class="min-h-[44px] px-6 sm:px-8 py-2.5 rounded-full text-sm font-bold text-white bg-gradient-to-r from-red-600 to-red-700
                       hover:from-red-700 hover:to-red-800 shadow-lg shadow-red-900/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700">
                <iconify-icon icon="lucide:check" class="text-base" aria-hidden="true"></iconify-icon> Terapkan Libur
            </button>

            <button type="button" id="btnSaveAfterLiburPaketConflictsCleared" onclick="submitLiburPaket()" class="hidden min-h-[44px] px-6 sm:px-8 py-2.5 rounded-full text-sm font-bold text-white bg-green-700 hover:bg-green-800 transition-all shadow-md active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-800">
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
@media (prefers-reduced-motion: reduce) {
    #modalLiburkanPaket > div,
    #modalLiburPaketAlert > div,
    #modalListLiburCorp > div {
        animation: none !important;
    }
    .libur-field-shake {
        animation: none !important;
    }
}
</style>
