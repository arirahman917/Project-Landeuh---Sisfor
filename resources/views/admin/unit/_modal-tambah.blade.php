{{-- ============================================================
     MODAL TAMBAH KAMAR
     Letakkan di: resources/views/admin/unit/_modal-tambah.blade.php
     Dipanggil dari: unit/index.blade.php via @include
     ============================================================ --}}

<div id="modalTambahKamar"
    class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-4 bg-black/50 backdrop-blur-sm hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalTambahKamarTitle"
>
    <div class="relative w-full max-w-2xl max-h-[92dvh] flex flex-col bg-[#fdf6e3] rounded-3xl shadow-2xl border border-amber-200/60 overflow-hidden
                animate-[modalIn_0.25s_ease-out_forwards] unit-modal-serif"
    >
        {{-- Accent bar --}}
        <div class="h-1.5 w-full shrink-0 bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-600"></div>

        {{-- Header --}}
        <div class="flex items-center justify-between gap-3 px-5 sm:px-8 pt-5 sm:pt-6 pb-3.5 shrink-0 border-b border-amber-200/50">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    {{-- Awan ornament kecil --}}
                    <svg width="36" height="16" viewBox="0 0 36 16" fill="none" class="opacity-50 shrink-0" aria-hidden="true">
                        <path d="M1 13 Q5 3 11 7 Q13 1 18 5 Q22 1 27 7 Q32 3 35 11" stroke="#d97706" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    </svg>
                    <h2 id="modalTambahKamarTitle" class="text-lg sm:text-xl font-bold text-stone-900 tracking-tight">Tambah Kamar</h2>
                    <svg width="36" height="16" viewBox="0 0 36 16" fill="none" class="opacity-50 shrink-0 unit-flip-x" aria-hidden="true">
                        <path d="M1 13 Q5 3 11 7 Q13 1 18 5 Q22 1 27 7 Q32 3 35 11" stroke="#d97706" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    </svg>
                </div>
                <p class="text-xs text-stone-600 font-sans">Isi informasi unit akomodasi baru</p>
            </div>
            <button type="button"
                id="btnCloseTambahKamarTop"
                aria-label="Tutup modal tambah kamar"
                class="p-2 rounded-xl text-stone-600 hover:bg-stone-200/60 hover:text-stone-900 transition cursor-pointer shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="flex-1 min-h-0 px-5 sm:px-8 py-5 overflow-y-auto custom-scrollbar font-sans">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">

                {{-- Nama Kamar --}}
                <div>
                    <label for="tambah_nama" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">
                        Nama Kamar <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <input type="text" id="tambah_nama" placeholder="cth. Cabin 1" required aria-required="true"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Jenis Akomodasi --}}
                <div>
                    <label for="btn_tambah_jenis" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">
                        Jenis Akomodasi <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <div class="landeuh-select relative select-none w-full" data-modern-select data-select-id="tambah_jenis" data-placeholder="Pilih jenis akomodasi…" data-menu-min-width="200">
                        <button type="button" id="btn_tambah_jenis" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false" aria-required="true">
                            <span class="flex items-center gap-2 min-w-0 flex-1">
                                <span class="landeuh-select-label truncate text-stone-400">Pilih jenis akomodasi…</span>
                            </span>
                            <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-500 shrink-0 transition-transform duration-150"></iconify-icon>
                        </button>
                        <input type="hidden" id="tambah_jenis" value="">
                        <div class="landeuh-select-menu hidden" role="listbox">
                            <button type="button" class="landeuh-select-option" data-value="Cabin">Cabin</button>
                            <button type="button" class="landeuh-select-option" data-value="Rumah Industrial">Rumah Industrial</button>
                            <button type="button" class="landeuh-select-option" data-value="Glamping">Glamping</button>
                        </div>
                    </div>
                </div>

                {{-- Jenis Kasur --}}
                <div class="md:col-span-2">
                    <label for="tambah_kasur" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Jenis Kasur</label>
                    <input type="text" id="tambah_kasur" placeholder="cth. Queen Bed (140×200)"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Fasilitas Kamar --}}
                <div class="md:col-span-2">
                    <label for="tambah_fasilitas" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Fasilitas Kamar</label>
                    <input type="text" id="tambah_fasilitas"
                        placeholder="TV kabel; AC; Dapur; Balkon"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                    <p class="text-[11px] text-stone-600 mt-1">Pisahkan setiap fasilitas dengan tanda titik koma (;)</p>
                </div>

                {{-- Makanan & Minuman --}}
                <div>
                    <label for="tambah_makanan" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Makanan & Minuman</label>
                    <input type="text" id="tambah_makanan"
                        placeholder="Air Mineral; Kopi; Teh"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                    <p class="text-[11px] text-stone-600 mt-1">Pisahkan dengan tanda titik koma (;)</p>
                </div>

                {{-- Catatan Khusus --}}
                <div>
                    <label for="tambah_catatan" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Catatan Khusus</label>
                    <input type="text" id="tambah_catatan"
                        placeholder="Anak di bawah 5 tahun gratis; Dilarang membawa hewan peliharaan"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                    <p class="text-[11px] text-stone-600 mt-1">Pisahkan dengan tanda titik koma (;)</p>
                </div>

                {{-- Untuk Berapa Orang --}}
                <div>
                    <label for="tambah_maxOrang" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Untuk Berapa Orang (Maks)</label>
                    <input type="number" id="tambah_maxOrang" min="1" max="20" value="4"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Slot --}}
                <div>
                    <label for="tambah_slot" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Slot (Jumlah Unit)</label>
                    <input type="number" id="tambah_slot" min="1" max="100" value="1"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Harga Weekday --}}
                <div>
                    <label for="tambah_hargaWeekday" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Harga Weekday (IDR)</label>
                    <input type="number" id="tambah_hargaWeekday" min="0" placeholder="1200000"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Harga Weekend --}}
                <div>
                    <label for="tambah_hargaWeekend" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Harga Weekend (IDR)</label>
                    <input type="number" id="tambah_hargaWeekend" min="0" placeholder="1400000"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Harga Highseason --}}
                <div class="md:col-span-2">
                    <label for="tambah_hargaHighseason" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Harga Highseason (IDR)</label>
                    <input type="number" id="tambah_hargaHighseason" min="0" placeholder="1800000"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Upload Gambar --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Upload Gambar Akomodasi</label>
                    <div id="tambah_gambar_preview_container" class="flex flex-wrap gap-3 mb-3"></div>
                    <label for="tambah_gambar"
                        class="flex items-center justify-center gap-2.5 w-full px-4 py-3 rounded-xl border-2 border-dashed border-amber-300/80 bg-white/90 hover:bg-amber-50/70 hover:border-amber-400 text-stone-700 text-sm font-semibold transition cursor-pointer shadow-xs">
                        <iconify-icon icon="lucide:image-plus" class="text-lg text-amber-700 shrink-0"></iconify-icon>
                        <span>Pilih Foto Akomodasi (Bisa Lebih dari 1)</span>
                        <input type="file" id="tambah_gambar" multiple accept="image/*, .heic" class="sr-only"/>
                    </label>
                    <p class="text-[11px] text-stone-600 mt-1.5">Format: JPG, PNG, JPEG, WebP, HEIC. Maksimal ukuran 2MB per gambar.</p>
                </div>

            </div>{{-- /grid --}}
        </div>{{-- /body --}}

        {{-- Footer --}}
        <div class="shrink-0 flex items-center justify-end gap-3 px-5 sm:px-8 py-4 border-t border-amber-200/60 bg-[#fdf6e3] font-sans">
            <button type="button" id="btnCancelTambahKamar"
                class="min-h-[44px] px-5 sm:px-6 py-2.5 rounded-xl text-sm font-semibold text-stone-700 bg-stone-100 hover:bg-stone-200 transition cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-600">
                Batal
            </button>
            <button type="button" id="btnSubmitTambahKamar"
                class="min-h-[44px] px-6 sm:px-7 py-2.5 rounded-xl text-sm font-bold text-[#fdf6e3]
                       bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d]
                       hover:from-[#3d6b3d] hover:to-[#4a824a]
                       shadow-lg shadow-green-900/20 transition-all active:scale-[0.98] flex items-center gap-2 cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
                <iconify-icon icon="lucide:plus-circle" class="text-base" aria-hidden="true"></iconify-icon>
                Tambah Kamar
            </button>
        </div>
    </div>
</div>

<style nonce="{{ $cspNonce ?? '' }}">
.unit-modal-serif { font-family: 'Georgia', serif; }
.unit-flip-x { transform: scaleX(-1); }
@keyframes modalIn {
    from { opacity: 0; transform: scale(0.95) translateY(8px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}
@media (prefers-reduced-motion: reduce) {
    #modalTambahKamar > div,
    #modalEditKamar > div,
    #modalDeleteKamar > div,
    #modalLiburkanKamar > div,
    #modalListLibur > div {
        animation: none !important;
    }
}
</style>

<script nonce="{{ $cspNonce ?? '' }}">
    window.tambahKamarFiles = [];

    window.openModalTambah = function() {
        document.getElementById('modalTambahKamar').classList.remove('hidden');
        window.LandeuhSelect?.initAll(document.getElementById('modalTambahKamar'));
        window.LandeuhSelect?.setValue('tambah_jenis', '');
        window.tambahKamarFiles = [];
        renderTambahImagePreviews();
        if (window.UnitFormHelper) {
            window.UnitFormHelper.clearFields(['tambah_nama', 'tambah_jenis']);
            window.UnitFormHelper.bindAutoClear(['tambah_nama', 'tambah_jenis']);
        }
        document.getElementById('tambah_nama')?.focus();
    };

    window.closeModalTambah = function() {
        document.getElementById('modalTambahKamar').classList.add('hidden');
    };

    window.handleTambahGambarChange = function(event) {
        const files = Array.from(event.target.files || []);
        const validFiles = window.UnitFormHelper
            ? window.UnitFormHelper.filterValidImages(files)
            : files;

        window.tambahKamarFiles = window.tambahKamarFiles.concat(validFiles);
        event.target.value = '';
        renderTambahImagePreviews();
    };

    window.renderTambahImagePreviews = function() {
        const container = document.getElementById('tambah_gambar_preview_container');
        container.innerHTML = '';
        if (window.tambahKamarFiles.length === 0) {
            container.innerHTML = '<span class="text-xs text-stone-600">Belum ada gambar yang dipilih.</span>';
            return;
        }

        window.tambahKamarFiles.forEach((file, index) => {
            const div = document.createElement('div');
            div.className = 'relative group w-24 h-24 rounded-xl overflow-hidden border border-stone-200 bg-white shadow-sm flex-shrink-0';

            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = file.name || 'Preview gambar';
            image.className = 'w-full h-full object-cover pointer-events-none';
            div.insertBefore(image, div.firstChild);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.setAttribute('aria-label', `Hapus gambar ${file.name || ''}`.trim());
            removeBtn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
            removeBtn.className = 'absolute top-1 right-1 w-6 h-6 bg-red-600/95 text-white rounded-full flex items-center justify-center font-bold opacity-100 sm:opacity-0 sm:group-hover:opacity-100 focus:opacity-100 transition-opacity z-10 shadow cursor-pointer';
            removeBtn.onclick = (e) => {
                e.preventDefault();
                window.tambahKamarFiles.splice(index, 1);
                renderTambahImagePreviews();
            };

            if (index === 0) {
                const badge = document.createElement('div');
                badge.textContent = 'Depan';
                badge.className = 'absolute bottom-0 left-0 right-0 bg-amber-700/95 text-white text-[9px] text-center font-bold py-0.5 z-10';
                div.appendChild(badge);
            }

            div.appendChild(removeBtn);
            container.appendChild(div);
        });
    };

    window.submitTambahKamar = function() {
        if (window.isSubmittingTambah) return;

        if (window.UnitFormHelper) {
            const isValid = window.UnitFormHelper.validateRequired([
                { id: 'tambah_nama', label: 'Nama Kamar wajib diisi' },
                { id: 'tambah_jenis', label: 'Jenis Akomodasi wajib dipilih' },
            ]);
            if (!isValid) return;
        }

        const nama         = document.getElementById('tambah_nama').value.trim();
        const jenis        = document.getElementById('tambah_jenis').value;
        const kasur        = document.getElementById('tambah_kasur').value.trim();
        const fasilitasRaw = document.getElementById('tambah_fasilitas').value;
        const makananRaw   = document.getElementById('tambah_makanan').value;
        const catatanRaw   = document.getElementById('tambah_catatan').value;
        const maxOrang     = parseInt(document.getElementById('tambah_maxOrang').value) || 4;
        const slot         = parseInt(document.getElementById('tambah_slot').value) || 1;
        const hwkd         = parseInt(document.getElementById('tambah_hargaWeekday').value) || 0;
        const hwknd        = parseInt(document.getElementById('tambah_hargaWeekend').value) || 0;
        const hhs          = parseInt(document.getElementById('tambah_hargaHighseason').value) || 0;

        const formData = new FormData();
        formData.append('judul', nama);
        formData.append('jenis', jenis);
        formData.append('kasur', kasur);
        formData.append('fasilitas', fasilitasRaw);
        formData.append('makanan', makananRaw);
        formData.append('catatan', catatanRaw);
        formData.append('max_orang', maxOrang);
        formData.append('slot', slot);
        formData.append('harga_weekday', hwkd);
        formData.append('harga_weekend', hwknd);
        formData.append('harga_highseason', hhs);

        window.tambahKamarFiles.forEach((file) => {
            formData.append('gambar[]', file);
        });

        const submitBtn = document.getElementById('btnSubmitTambahKamar');
        window.UnitFormHelper.submitForm({
            url: '/admin/unit',
            formData,
            submitBtn,
            loadingHtml: '<iconify-icon icon="lucide:loader" class="text-base animate-spin" aria-hidden="true"></iconify-icon> Mengupload...',
            defaultHtml: '<iconify-icon icon="lucide:plus-circle" class="text-base" aria-hidden="true"></iconify-icon> Tambah Kamar',
            setSubmitting: (state) => { window.isSubmittingTambah = state; },
        });
    };

    document.getElementById('btnCloseTambahKamarTop')?.addEventListener('click', window.closeModalTambah);
    document.getElementById('btnCancelTambahKamar')?.addEventListener('click', window.closeModalTambah);
    document.getElementById('tambah_gambar')?.addEventListener('change', window.handleTambahGambarChange);
    document.getElementById('btnSubmitTambahKamar')?.addEventListener('click', window.submitTambahKamar);
</script>
