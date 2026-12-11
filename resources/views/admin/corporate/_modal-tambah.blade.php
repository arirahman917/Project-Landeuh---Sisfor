{{-- ============================================================
     MODAL TAMBAH PAKET CORPORATE
     ============================================================ --}}
<div id="modalTambahCorporate"
    class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4 bg-black/50 backdrop-blur-sm hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalTambahCorpTitle"
>
    <div class="relative w-full max-w-2xl max-h-[92dvh] flex flex-col bg-[#fdf6e3] rounded-3xl shadow-2xl border border-amber-200/60 overflow-hidden animate-[modalIn_0.25s_ease-out_forwards]"
         style="font-family:'Georgia',serif;"
    >
        <div class="h-1.5 w-full shrink-0 bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-600"></div>
        <div class="flex items-center justify-between gap-3 px-5 sm:px-8 pt-5 sm:pt-6 pb-3.5 shrink-0 border-b border-amber-200/50">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <svg width="36" height="16" viewBox="0 0 36 16" fill="none" class="opacity-50 shrink-0" aria-hidden="true"><path d="M1 13 Q5 3 11 7 Q13 1 18 5 Q22 1 27 7 Q32 3 35 11" stroke="#d97706" stroke-width="1.5" fill="none" stroke-linecap="round"/></svg>
                    <h2 id="modalTambahCorpTitle" class="text-lg sm:text-xl font-bold text-stone-900 tracking-tight">Tambah Paket Corporate</h2>
                    <svg width="36" height="16" viewBox="0 0 36 16" fill="none" class="opacity-50 shrink-0" style="transform:scaleX(-1)" aria-hidden="true"><path d="M1 13 Q5 3 11 7 Q13 1 18 5 Q22 1 27 7 Q32 3 35 11" stroke="#d97706" stroke-width="1.5" fill="none" stroke-linecap="round"/></svg>
                </div>
                <p class="text-xs text-stone-600 font-sans">Isi informasi paket corporate baru</p>
            </div>
            <button type="button" onclick="closeModalTambahCorp()" aria-label="Tutup modal tambah paket corporate"
                class="p-2 rounded-xl text-stone-600 hover:bg-stone-200/60 hover:text-stone-900 transition cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="flex-1 min-h-0 px-5 sm:px-8 py-5 overflow-y-auto custom-scrollbar font-sans">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                {{-- Judul --}}
                <div>
                    <label for="tambah_corp_judul" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">
                        Judul Paket <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <input type="text" id="tambah_corp_judul" placeholder="cth. Paket Corporate Glamping"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition"/>
                </div>

                {{-- Jenis --}}
                <div>
                    <label for="btn_tambah_corp_jenis" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">
                        Jenis Paket <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <div class="landeuh-select relative select-none w-full" data-modern-select data-select-id="tambah_corp_jenis" data-placeholder="Pilih jenis paket…" data-menu-min-width="200">
                        <button type="button" id="btn_tambah_corp_jenis" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false">
                            <span class="flex items-center gap-2 min-w-0 flex-1">
                                <span class="landeuh-select-label truncate text-stone-400">Pilih jenis paket…</span>
                            </span>
                            <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-500 shrink-0 transition-transform duration-150"></iconify-icon>
                        </button>
                        <input type="hidden" id="tambah_corp_jenis" value="">
                        <div class="landeuh-select-menu hidden" role="listbox">
                            <button type="button" class="landeuh-select-option" data-value="Corporate Glamping">Corporate Glamping</button>
                            <button type="button" class="landeuh-select-option" data-value="Corporate Cabin">Corporate Cabin</button>
                        </div>
                    </div>
                </div>

                {{-- Jenis Akomodasi (hidden, auto-filled) --}}
                <input type="hidden" id="tambah_corp_jenis_akomodasi">

                {{-- Unit Terkait (multi-select checkbox) --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Unit Akomodasi Terkait</label>
                    <div id="tambah_corp_accommodation_list"
                        class="grid grid-cols-2 gap-2 p-3 rounded-xl border border-stone-200 bg-white/80 max-h-40 overflow-y-auto text-sm">
                        <p class="text-stone-400 text-xs col-span-2">Pilih jenis paket terlebih dahulu…</p>
                    </div>
                    <p class="text-[10px] text-stone-400 mt-1">Total unit terkait akan dihitung dari jumlah slot unit yang dipilih</p>
                </div>

                {{-- Max Orang --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Maks. Peserta (pax)</label>
                    <input type="number" id="tambah_corp_max_orang" min="1" value="150"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"/>
                </div>

                {{-- Harga Weekday --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Harga/Pax Weekday (Rp)</label>
                    <input type="number" id="tambah_corp_harga_weekday" min="0" placeholder="400000"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"/>
                </div>

                {{-- Harga Weekend --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Harga/Pax Weekend (Rp)</label>
                    <input type="number" id="tambah_corp_harga_weekend" min="0" placeholder="400000"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"/>
                </div>

                {{-- Harga Highseason --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Harga/Pax Highseason (Rp)</label>
                    <input type="number" id="tambah_corp_harga_highseason" min="0" placeholder="400000"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white/80 text-stone-800 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"/>
                </div>

                {{-- Fasilitas --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Fasilitas</label>
                    <div id="tambah_corp_fasilitas_list" class="flex flex-col gap-2"></div>
                    <button type="button" onclick="addFasilitasRow('tambah')"
                        class="mt-2 text-xs font-semibold text-amber-600 hover:text-amber-800 flex items-center gap-1 transition">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah Fasilitas
                    </button>
                </div>

                {{-- Makanan --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Makanan & Minuman</label>
                    <div id="tambah_corp_makanan_list" class="flex flex-col gap-2"></div>
                    <button type="button" onclick="addMakananRow('tambah')"
                        class="mt-2 text-xs font-semibold text-amber-600 hover:text-amber-800 flex items-center gap-1 transition">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah Item
                    </button>
                </div>

                {{-- Catatan --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-stone-600 mb-1.5 tracking-wider uppercase">Catatan</label>
                    <div id="tambah_corp_catatan_list" class="flex flex-col gap-2"></div>
                    <button type="button" onclick="addCatatanRow('tambah')"
                        class="mt-2 text-xs font-semibold text-amber-600 hover:text-amber-800 flex items-center gap-1 transition">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Tambah Catatan
                    </button>
                </div>

                {{-- Upload Gambar --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Upload Gambar Paket Corporate</label>
                    <div id="tambah_corp_gambar_preview_container" class="flex flex-wrap gap-3 mb-3"></div>
                    <label for="tambah_corp_gambar"
                        class="flex items-center justify-center gap-2.5 w-full px-4 py-3 rounded-xl border-2 border-dashed border-amber-300/80 bg-white/90 hover:bg-amber-50/70 hover:border-amber-400 text-stone-700 text-sm font-semibold transition cursor-pointer shadow-xs">
                        <iconify-icon icon="lucide:image-plus" class="text-lg text-amber-700 shrink-0"></iconify-icon>
                        <span>Pilih Foto Paket (Bisa Lebih dari 1)</span>
                        <input type="file" id="tambah_corp_gambar" multiple accept="image/*, .heic" onchange="handleTambahCorpGambarChange(event)" class="sr-only"/>
                    </label>
                    <p class="text-[11px] text-stone-500 mt-1.5">Format: JPG, PNG, JPEG, WebP, HEIC. Geser gambar untuk mengubah urutan. Maksimal 2MB/gambar.</p>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="shrink-0 flex items-center justify-end gap-3 px-5 sm:px-8 py-4 border-t border-amber-200/60 bg-[#fdf6e3] font-sans">
            <button type="button" onclick="closeModalTambahCorp()"
                class="min-h-[44px] px-5 sm:px-6 py-2.5 rounded-xl text-sm font-semibold text-stone-700 bg-stone-100 hover:bg-stone-200 transition cursor-pointer">Batal</button>
            <button type="button" id="btnSubmitTambahCorp" onclick="submitTambahCorp()"
                class="min-h-[44px] px-6 sm:px-7 py-2.5 rounded-xl text-sm font-bold text-[#fdf6e3] bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a] shadow-lg shadow-green-900/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2 cursor-pointer">
                <iconify-icon icon="lucide:plus-circle" class="text-base" aria-hidden="true"></iconify-icon>
                <span>Simpan Paket</span>
            </button>
        </div>
    </div>
</div>
