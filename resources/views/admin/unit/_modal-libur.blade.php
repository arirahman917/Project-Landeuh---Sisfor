{{-- MODAL LIBURKAN KAMAR --}}
<div id="modalLiburkanKamar"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm p-3 sm:p-4 hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalLiburkanKamarTitle"
>
    <div class="relative w-full max-w-2xl bg-[#fdf6e3] rounded-2xl sm:rounded-3xl shadow-2xl border border-amber-200/60
                animate-[modalIn_0.25s_ease-out_forwards] max-h-[92dvh] flex flex-col overflow-hidden" style="font-family:'Georgia',serif;">
        <div class="h-1 w-full shrink-0 bg-red-500"></div>
        <div class="shrink-0 flex items-start sm:items-center justify-between gap-3 px-5 sm:px-8 pt-5 sm:pt-7 pb-3.5 border-b border-amber-200/50">
            <div>
                <h2 id="modalLiburkanKamarTitle" class="text-lg sm:text-xl font-bold text-stone-900 tracking-tight">Liburkan Kamar (Blokir Tanggal)</h2>
                <p class="text-xs text-stone-600 mt-0.5 font-sans">Tentukan kamar dan tanggal yang ingin diliburkan dari pemesanan</p>
            </div>
            <button type="button" onclick="closeLiburKamarModal()"
                aria-label="Tutup modal liburkan kamar"
                class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-stone-600 hover:bg-stone-200/70 hover:text-stone-900 transition shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Form Content --}}
        <div id="liburKamarFormWrap" class="flex-1 min-h-0 overflow-y-auto custom-scrollbar px-5 sm:px-8 pt-4 sm:pt-5 pb-4 font-sans">
            <label class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Pilih Kamar (Bisa Lebih Dari Satu)</label>
            <div id="liburKamarCheckboxes" class="grid grid-cols-1 sm:grid-cols-2 gap-2 p-3 bg-white rounded-xl border border-stone-200 max-h-[150px] overflow-y-auto custom-scrollbar mb-4">
                <!-- Checkboxes rendered dynamically -->
            </div>

            <label for="liburKamar_name" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Nama Periode Libur / Alasan</label>
            <input type="text" id="liburKamar_name" placeholder="Misal: Perbaikan Kamar Mandi, Libur Cluster"
                class="w-full px-4 py-2.5 mb-4 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                       focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>

            <label for="btnOpenKalenderLibur" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Pilih Tanggal Libur</label>
            <div class="mb-2">
                <input type="text" id="liburKamar_dates" class="hidden">
                <button type="button" id="btnOpenKalenderLibur"
                    class="w-full min-h-[48px] px-4 sm:px-5 py-3.5 rounded-2xl border-2 border-dashed border-red-300 bg-red-50/60 hover:bg-red-100/70 text-red-800 font-bold flex items-center justify-center gap-2 transition shadow-xs active:scale-[0.99] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700">
                    <iconify-icon icon="lucide:calendar-plus" class="text-xl shrink-0" aria-hidden="true"></iconify-icon>
                    <span>Pilih Tanggal Blokir</span>
                </button>
            </div>
        </div>

        {{-- Conflict Content (Shown only if conflict exists) --}}
        <div id="liburKamarConflictWrap" class="flex-1 min-h-0 overflow-y-auto custom-scrollbar px-5 sm:px-8 pt-4 sm:pt-5 pb-4 hidden font-sans">
            <div class="p-3 bg-red-50 text-red-800 rounded-xl border border-red-200 text-xs font-semibold mb-4 flex items-start gap-2">
                <iconify-icon icon="lucide:triangle-alert" class="text-base shrink-0 mt-0.5" aria-hidden="true"></iconify-icon>
                <p class="leading-relaxed">Ditemukan pesanan aktif pada kamar & tanggal terpilih. Silakan reschedule/hubungi tamu terlebih dahulu.</p>
            </div>
            <div id="liburKamarConflictList" class="space-y-3 p-0.5">
                <!-- Conflicts list -->
            </div>
        </div>

        {{-- Footer Actions --}}
        <div class="shrink-0 flex flex-wrap items-center justify-end gap-3 px-5 sm:px-8 pb-5 sm:pb-6 pt-3.5 border-t border-amber-200/60 bg-[#fdf6e3] font-sans">
            <button type="button" onclick="closeLiburKamarModal()"
                class="min-h-[44px] px-5 sm:px-6 py-2.5 rounded-full text-sm font-semibold text-stone-700 bg-stone-100 hover:bg-stone-200 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-600">Batal</button>
            
            <button type="button" id="btnSaveLiburKamar" onclick="submitLiburKamar()"
                class="min-h-[44px] px-6 sm:px-8 py-2.5 rounded-full text-sm font-bold text-white bg-gradient-to-r from-red-600 to-red-700
                       hover:from-red-700 hover:to-red-800 shadow-lg shadow-red-900/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700">
                <iconify-icon icon="lucide:check" class="text-base" aria-hidden="true"></iconify-icon> Terapkan Libur
            </button>

            <button type="button" id="btnSaveAfterLiburKamarConflictsCleared" onclick="submitLiburKamar()" class="hidden min-h-[44px] px-6 sm:px-8 py-2.5 rounded-full text-sm font-bold text-white bg-green-700 hover:bg-green-800 transition-all shadow-md active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-800">
                Konflik Bersih, Simpan Libur
            </button>
        </div>
    </div>
</div>
