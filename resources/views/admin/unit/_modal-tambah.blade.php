{{-- ============================================================
     MODAL TAMBAH KAMAR
     Letakkan di: resources/views/admin/unit/_modal-tambah.blade.php
     Dipanggil dari: unit/index.blade.php via @include
     ============================================================ --}}

<div id="modalTambahKamar"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalTambahKamarTitle"
>
    <div class="relative w-full max-w-2xl mx-4 bg-[#fdf6e3] rounded-3xl shadow-2xl border border-amber-200/60 overflow-hidden
                animate-[modalIn_0.25s_ease-out_forwards]"
         style="font-family:'Georgia',serif;"
    >
        {{-- Accent bar --}}
        <div class="h-1 w-full bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-600"></div>

        {{-- Header --}}
        <div class="flex items-center justify-between px-5 sm:px-8 pt-6 sm:pt-7 pb-0">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    {{-- Awan ornament kecil --}}
                    <svg width="36" height="16" viewBox="0 0 36 16" fill="none" class="opacity-50 shrink-0" aria-hidden="true">
                        <path d="M1 13 Q5 3 11 7 Q13 1 18 5 Q22 1 27 7 Q32 3 35 11" stroke="#d97706" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    </svg>
                    <h2 id="modalTambahKamarTitle" class="text-xl font-bold text-stone-900 tracking-tight">Tambah Kamar</h2>
                    <svg width="36" height="16" viewBox="0 0 36 16" fill="none" class="opacity-50 shrink-0" style="transform:scaleX(-1)" aria-hidden="true">
                        <path d="M1 13 Q5 3 11 7 Q13 1 18 5 Q22 1 27 7 Q32 3 35 11" stroke="#d97706" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    </svg>
                </div>
                <p class="text-xs text-stone-600 font-sans">Isi informasi unit akomodasi baru</p>
            </div>
            <button type="button"
                onclick="closeModalTambah()"
                aria-label="Tutup modal tambah kamar"
                class="p-2 rounded-xl text-stone-600 hover:bg-stone-200/60 hover:text-stone-900 transition cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div class="px-5 sm:px-8 pt-6 pb-7 max-h-[60vh] overflow-y-auto font-sans">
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
                    <label for="tambah_jenis" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">
                        Jenis Akomodasi <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <select id="tambah_jenis" required aria-required="true"
                            class="w-full pl-4 pr-10 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition appearance-none cursor-pointer">
                            <option value="">Pilih jenis…</option>
                            <option value="Cabin">Cabin</option>
                            <option value="Rumah Industrial">Rumah Industrial</option>
                            <option value="Glamping">Glamping</option>
                        </select>
                        <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-stone-600" aria-hidden="true">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                            </svg>
                        </span>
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
                    <label for="tambah_gambar" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Upload Gambar Akomodasi</label>
                    <div id="tambah_gambar_preview_container" class="flex flex-wrap gap-3 mb-3"></div>
                    <input type="file" id="tambah_gambar" multiple accept="image/*, .heic" onchange="handleTambahGambarChange(event)"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm cursor-pointer
                               file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold
                               file:bg-amber-50 file:text-amber-800 hover:file:bg-amber-100 file:cursor-pointer transition
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600"/>
                    <p class="text-[11px] text-stone-600 mt-1">Anda dapat memilih lebih dari 1 gambar (Format: JPG, PNG, JPEG, Webp, HEIC). Maksimal ukuran gambar 2MB/gambar.</p>
                </div>

            </div>{{-- /grid --}}
        </div>{{-- /body --}}

        {{-- Footer --}}
        <div class="flex items-center justify-end gap-3 px-5 sm:px-8 pb-6 sm:pb-7 pt-4 border-t border-amber-200/60 font-sans">
            <button type="button" onclick="closeModalTambah()"
                class="min-h-[44px] px-6 py-2.5 rounded-xl text-sm font-semibold text-stone-700 bg-stone-100 hover:bg-stone-200 transition cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-600">
                Batal
            </button>
            <button type="button" id="btnSubmitTambahKamar" onclick="submitTambahKamar()"
                class="min-h-[44px] px-7 py-2.5 rounded-xl text-sm font-bold text-[#fdf6e3]
                       bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d]
                       hover:from-[#3d6b3d] hover:to-[#4a824a]
                       shadow-lg shadow-green-900/20 transition-all active:scale-[0.98] flex items-center gap-2 cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
                <iconify-icon icon="lucide:plus-circle" class="text-base" aria-hidden="true"></iconify-icon>
                Tambah Kamar
            </button>
        </div>

        {{-- Bottom ornament --}}
        <div class="flex justify-center pb-4 opacity-20 pointer-events-none" aria-hidden="true">
            <svg width="64" height="12" viewBox="0 0 64 12" fill="none">
                <path d="M2 9 Q10 1 20 6 Q26 0 32 5 Q38 0 44 6 Q54 1 62 9" stroke="#d97706" stroke-width="1.2" fill="none" stroke-linecap="round"/>
            </svg>
        </div>
    </div>
</div>

<style>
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

<script>
    window.tambahKamarFiles = [];

    window.openModalTambah = function() {
        document.getElementById('modalTambahKamar').classList.remove('hidden');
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
            removeBtn.className = 'absolute top-1 right-1 w-6 h-6 bg-red-600/95 text-white rounded-full flex items-center justify-center font-bold opacity-0 group-hover:opacity-100 focus:opacity-100 transition-opacity z-10 shadow cursor-pointer';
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
</script>
