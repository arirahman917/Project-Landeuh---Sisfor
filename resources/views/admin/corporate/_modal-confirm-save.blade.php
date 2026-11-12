{{-- ============================================================
     MODAL KONFIRMASI SIMPAN PAKET CORPORATE
     Letakkan di: resources/views/admin/corporate/_modal-confirm-save.blade.php
     Dipanggil dari: corporate/index.blade.php via @include
     ============================================================ --}}

<div id="modalConfirmSaveCorp"
    class="fixed inset-0 z-[110] flex items-center justify-center bg-black/50 backdrop-blur-sm hidden"
    onclick="if(event.target===this) closeConfirmSaveCorp()"
>
    <div class="relative w-full max-w-sm mx-4 bg-[#fdf6e3] rounded-3xl shadow-2xl border border-amber-200/60 overflow-hidden
                animate-[modalIn_0.25s_ease-out_forwards]"
         style="font-family:'Georgia',serif;"
    >
        {{-- Accent bar --}}
        <div class="h-1 w-full bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-600"></div>

        {{-- Body --}}
        <div class="p-7 sm:p-8 text-center">
            <div class="w-16 h-16 bg-amber-100/80 rounded-full flex items-center justify-center mx-auto mb-4 text-amber-600 shadow-inner">
                <iconify-icon icon="lucide:help-circle" class="text-3xl"></iconify-icon>
            </div>
            <h2 class="text-xl font-bold text-stone-800 tracking-tight mb-2" id="confirmSaveCorpTitle">Simpan Paket?</h2>
            <div class="text-sm text-stone-600 leading-relaxed mb-6" id="confirmSaveCorpDesc">
                Apakah Anda yakin ingin menyimpan paket corporate ini? Pastikan seluruh informasi sudah sesuai.
            </div>

            <div class="flex items-center justify-center gap-3">
                <button type="button" onclick="closeConfirmSaveCorp()"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold text-stone-600 bg-stone-100 hover:bg-stone-200 transition active:scale-95 cursor-pointer">
                    Batal
                </button>
                <button type="button" id="btnProceedSaveCorp" onclick="proceedSaveCorpAction()"
                    class="px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a] shadow-lg shadow-green-900/20 transition-all active:scale-[0.98] flex items-center gap-2 cursor-pointer">
                    <iconify-icon icon="lucide:check" class="text-base"></iconify-icon>
                    <span>Ya, Simpan</span>
                </button>
            </div>
        </div>
    </div>
</div>
