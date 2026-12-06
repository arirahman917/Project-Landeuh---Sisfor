{{-- ============================================================
     MODAL EDIT INFO KAMAR
     Letakkan di: resources/views/admin/unit/_modal-edit.blade.php
     Dipanggil dari: unit/index.blade.php via @include
     ============================================================ --}}

<div id="modalEditKamar"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalEditKamarTitle"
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
                    <svg width="36" height="16" viewBox="0 0 36 16" fill="none" class="opacity-50 shrink-0" aria-hidden="true">
                        <path d="M1 13 Q5 3 11 7 Q13 1 18 5 Q22 1 27 7 Q32 3 35 11" stroke="#d97706" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    </svg>
                    <h2 id="modalEditKamarTitle" class="text-xl font-bold text-stone-900 tracking-tight">Edit Info Kamar</h2>
                    <svg width="36" height="16" viewBox="0 0 36 16" fill="none" class="opacity-50 shrink-0" style="transform:scaleX(-1)" aria-hidden="true">
                        <path d="M1 13 Q5 3 11 7 Q13 1 18 5 Q22 1 27 7 Q32 3 35 11" stroke="#d97706" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    </svg>
                </div>
                <p class="text-xs text-stone-600 font-sans">Perbarui informasi unit akomodasi</p>
            </div>
            <button type="button"
                onclick="closeModalEdit()"
                aria-label="Tutup modal edit kamar"
                class="p-2 rounded-xl text-stone-600 hover:bg-stone-200/60 hover:text-stone-900 transition cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Hidden ID --}}
        <input type="hidden" id="edit_id">

        {{-- Body --}}
        <div class="px-5 sm:px-8 pt-6 pb-7 max-h-[60vh] overflow-y-auto font-sans">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">

                {{-- Nama Kamar --}}
                <div>
                    <label for="edit_nama" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">
                        Nama Kamar <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <input type="text" id="edit_nama" placeholder="cth. Cabin 1" required aria-required="true"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Jenis Akomodasi --}}
                <div>
                    <label for="edit_jenis" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">
                        Jenis Akomodasi <span class="text-red-700" aria-hidden="true">*</span>
                    </label>
                    <div class="relative">
                        <select id="edit_jenis" required aria-required="true"
                            class="w-full pl-4 pr-10 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition appearance-none cursor-pointer">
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
                    <label for="edit_kasur" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Jenis Kasur</label>
                    <input type="text" id="edit_kasur" placeholder="cth. Queen Bed (140×200)"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Fasilitas Kamar --}}
                <div class="md:col-span-2">
                    <label for="edit_fasilitas" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Fasilitas Kamar</label>
                    <input type="text" id="edit_fasilitas"
                        placeholder="TV kabel; AC; Dapur; Balkon"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                    <p class="text-[11px] text-stone-600 mt-1">Pisahkan setiap fasilitas dengan tanda titik koma (;)</p>
                </div>

                {{-- Makanan & Minuman --}}
                <div>
                    <label for="edit_makanan" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Makanan & Minuman</label>
                    <input type="text" id="edit_makanan"
                        placeholder="Air Mineral; Kopi; Teh"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                    <p class="text-[11px] text-stone-600 mt-1">Pisahkan dengan tanda titik koma (;)</p>
                </div>

                {{-- Catatan Khusus --}}
                <div>
                    <label for="edit_catatan" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Catatan Khusus</label>
                    <input type="text" id="edit_catatan"
                        placeholder="Anak di bawah 5 tahun gratis; Dilarang membawa hewan peliharaan"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                    <p class="text-[11px] text-stone-600 mt-1">Pisahkan dengan tanda titik koma (;)</p>
                </div>

                {{-- Untuk Berapa Orang --}}
                <div>
                    <label for="edit_maxOrang" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Untuk Berapa Orang (Maks)</label>
                    <input type="number" id="edit_maxOrang" min="1" max="20"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Slot --}}
                <div>
                    <label for="edit_slot" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Slot (Jumlah Unit)</label>
                    <input type="number" id="edit_slot" min="1" max="100"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Harga Weekday --}}
                <div>
                    <label for="edit_hargaWeekday" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Harga Weekday (IDR)</label>
                    <input type="number" id="edit_hargaWeekday" min="0"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Harga Weekend --}}
                <div>
                    <label for="edit_hargaWeekend" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Harga Weekend (IDR)</label>
                    <input type="number" id="edit_hargaWeekend" min="0"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Harga Highseason --}}
                <div class="md:col-span-2">
                    <label for="edit_hargaHighseason" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Harga Highseason (IDR)</label>
                    <input type="number" id="edit_hargaHighseason" min="0"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
                </div>

                {{-- Edit Gambar --}}
                <div class="md:col-span-2">
                    <label for="edit_gambar" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Edit / Tambah Gambar Akomodasi</label>
                    <div id="edit_gambar_preview_container" class="flex flex-wrap gap-3 mb-3">
                        <!-- Preview images injected by JS -->
                    </div>
                    <input type="file" id="edit_gambar" multiple accept="image/*, .heic" onchange="handleEditGambarChange(event)"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm cursor-pointer
                               file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold
                               file:bg-amber-50 file:text-amber-800 hover:file:bg-amber-100 file:cursor-pointer transition
                               focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600"/>
                    <p class="text-[11px] text-stone-600 mt-1">Kosongkan jika tidak ingin menambah gambar baru. Tekan dan geser gambar di atas untuk mengubah urutan (gambar pertama menjadi cover depan). Klik "x" untuk menghapus. Maksimal ukuran gambar 2MB/gambar.</p>
                </div>

            </div>
        </div>

        {{-- Footer --}}
        <div class="flex items-center justify-end gap-3 px-5 sm:px-8 pb-6 sm:pb-7 pt-4 border-t border-amber-200/60 font-sans">
            <button type="button" onclick="closeModalEdit()"
                class="min-h-[44px] px-6 py-2.5 rounded-xl text-sm font-semibold text-stone-700 bg-stone-100 hover:bg-stone-200 transition cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-600">
                Batal
            </button>
            <button type="button" id="btnSubmitEditKamar" onclick="submitEditKamar()"
                class="min-h-[44px] px-7 py-2.5 rounded-xl text-sm font-bold text-[#fdf6e3]
                       bg-gradient-to-r from-amber-600 to-amber-700
                       hover:from-amber-700 hover:to-amber-800
                       shadow-lg shadow-amber-900/20 transition-all active:scale-[0.98] flex items-center gap-2 cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-800">
                <iconify-icon icon="lucide:save" class="text-base" aria-hidden="true"></iconify-icon>
                Simpan Perubahan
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

<script>
    window.openModalEdit = function(id) {
        const item = AKOMODASI_DATA.find(d => d.id === id);
        if (!item) return;

        document.getElementById('edit_id').value              = item.id;
        document.getElementById('edit_nama').value            = item.judul;
        document.getElementById('edit_jenis').value           = item.jenis;
        document.getElementById('edit_kasur').value           = item.kasur || '';
        document.getElementById('edit_fasilitas').value       = Array.isArray(item.fasilitas) ? item.fasilitas.join('; ') : '';
        document.getElementById('edit_makanan').value         = Array.isArray(item.makanan) ? item.makanan.join('; ') : '';
        document.getElementById('edit_catatan').value         = Array.isArray(item.catatan) ? item.catatan.join('; ') : '';
        document.getElementById('edit_maxOrang').value        = item.maxOrang;
        document.getElementById('edit_slot').value            = item.slot;
        document.getElementById('edit_hargaWeekday').value    = item.hargaWeekday;
        document.getElementById('edit_hargaWeekend').value    = item.hargaWeekend;
        document.getElementById('edit_hargaHighseason').value = item.hargaHighseason;

        const existingImages = Array.isArray(item.gambar) ? item.gambar : (item.gambar ? [item.gambar] : []);
        window.currentEditImages = existingImages.map(url => ({
            type: 'existing',
            url: formatImgUrl(url)
        }));

        renderEditImagePreviews();

        if (window.UnitFormHelper) {
            window.UnitFormHelper.clearFields(['edit_nama', 'edit_jenis']);
            window.UnitFormHelper.bindAutoClear(['edit_nama', 'edit_jenis']);
        }

        document.getElementById('modalEditKamar').classList.remove('hidden');
        document.getElementById('edit_nama')?.focus();
    };

    window.handleEditGambarChange = function(event) {
        const files = Array.from(event.target.files || []);
        const validFiles = window.UnitFormHelper
            ? window.UnitFormHelper.filterValidImages(files)
            : files;

        const results = validFiles.map(file => ({
            type: 'new',
            file: file,
            url: URL.createObjectURL(file)
        }));

        window.currentEditImages = (window.currentEditImages || []).concat(results);
        renderEditImagePreviews();
        event.target.value = '';
    };

    window.renderEditImagePreviews = function() {
        const container = document.getElementById('edit_gambar_preview_container');
        container.innerHTML = '';
        if (!window.currentEditImages || window.currentEditImages.length === 0) {
            container.innerHTML = '<span class="text-xs text-stone-600">Belum ada gambar.</span>';
            return;
        }

        window.currentEditImages.forEach((imgObj, index) => {
            const div = document.createElement('div');
            div.className = 'relative group w-24 h-24 rounded-xl overflow-hidden border border-stone-200 cursor-move bg-white shadow-sm flex-shrink-0';
            div.draggable = true;
            div.dataset.index = index;

            div.addEventListener('dragstart', handleDragStart);
            div.addEventListener('dragover', handleDragOver);
            div.addEventListener('drop', handleDrop);
            div.addEventListener('dragenter', handleDragEnter);
            div.addEventListener('dragleave', handleDragLeave);

            const image = document.createElement('img');
            image.src = imgObj.url;
            image.alt = 'Preview gambar unit';
            image.className = 'w-full h-full object-cover pointer-events-none';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.setAttribute('aria-label', `Hapus gambar ke-${index + 1}`);
            removeBtn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
            removeBtn.className = 'absolute top-1 right-1 w-6 h-6 bg-red-600/95 text-white rounded-full flex items-center justify-center font-bold opacity-0 group-hover:opacity-100 focus:opacity-100 transition-opacity z-10 shadow cursor-pointer';
            removeBtn.onclick = (e) => {
                e.preventDefault();
                window.currentEditImages.splice(index, 1);
                renderEditImagePreviews();
            };

            const badge = document.createElement('div');
            if (index === 0) {
                badge.textContent = 'Depan';
                badge.className = 'absolute bottom-0 left-0 right-0 bg-amber-700/95 text-white text-[9px] text-center font-bold py-0.5 z-10';
                div.appendChild(badge);
            } else if (index === Math.floor(window.currentEditImages.length / 2)) {
                badge.textContent = 'Tengah';
                badge.className = 'absolute bottom-0 left-0 right-0 bg-stone-600/90 text-white text-[9px] text-center font-bold py-0.5 z-10';
                div.appendChild(badge);
            } else if (index === window.currentEditImages.length - 1) {
                badge.textContent = 'Belakang';
                badge.className = 'absolute bottom-0 left-0 right-0 bg-stone-600/90 text-white text-[9px] text-center font-bold py-0.5 z-10';
                div.appendChild(badge);
            }

            div.appendChild(image);
            div.appendChild(removeBtn);
            container.appendChild(div);
        });
    };

    let draggedItemIndex = null;
    function handleDragStart(e) {
        draggedItemIndex = parseInt(this.dataset.index);
        e.dataTransfer.effectAllowed = 'move';
        this.classList.add('opacity-40');
    }
    function handleDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        return false;
    }
    function handleDragEnter() {
        this.classList.add('border-amber-500', 'border-2', 'scale-105');
    }
    function handleDragLeave() {
        this.classList.remove('border-amber-500', 'border-2', 'scale-105');
    }
    function handleDrop(e) {
        e.stopPropagation();
        this.classList.remove('border-amber-500', 'border-2', 'scale-105');
        const targetIndex = parseInt(this.dataset.index);

        if (draggedItemIndex !== null && draggedItemIndex !== targetIndex) {
            const item = window.currentEditImages.splice(draggedItemIndex, 1)[0];
            window.currentEditImages.splice(targetIndex, 0, item);
            renderEditImagePreviews();
        }
        return false;
    }

    document.addEventListener('dragend', () => {
        document.querySelectorAll('#edit_gambar_preview_container > div').forEach(div => {
            div.classList.remove('opacity-40', 'border-amber-500', 'border-2', 'scale-105');
        });
    });

    window.closeModalEdit = function() {
        document.getElementById('modalEditKamar').classList.add('hidden');
    };

    window.submitEditKamar = function() {
        if (window.isSubmittingEdit) return;

        const id  = parseInt(document.getElementById('edit_id').value);
        const idx = AKOMODASI_DATA.findIndex(d => d.id === id);
        if (idx === -1) return;

        if (window.UnitFormHelper) {
            const isValid = window.UnitFormHelper.validateRequired([
                { id: 'edit_nama', label: 'Nama Kamar wajib diisi' },
                { id: 'edit_jenis', label: 'Jenis Akomodasi wajib dipilih' },
            ]);
            if (!isValid) return;
        }

        const formData = new FormData();
        formData.append('_method', 'PUT');
        formData.append('judul', document.getElementById('edit_nama').value.trim());
        formData.append('jenis', document.getElementById('edit_jenis').value);
        formData.append('kasur', document.getElementById('edit_kasur').value.trim());
        formData.append('fasilitas', document.getElementById('edit_fasilitas').value);
        formData.append('makanan', document.getElementById('edit_makanan').value);
        formData.append('catatan', document.getElementById('edit_catatan').value);
        formData.append('max_orang', document.getElementById('edit_maxOrang').value);
        formData.append('slot', document.getElementById('edit_slot').value);
        formData.append('harga_weekday', document.getElementById('edit_hargaWeekday').value);
        formData.append('harga_weekend', document.getElementById('edit_hargaWeekend').value);
        formData.append('harga_highseason', document.getElementById('edit_hargaHighseason').value);

        (window.currentEditImages || []).forEach(imgObj => {
            if (imgObj.type === 'existing') {
                formData.append('existing_gambar[]', imgObj.url);
            } else if (imgObj.type === 'new') {
                formData.append('gambar[]', imgObj.file);
            }
        });

        const submitBtn = document.getElementById('btnSubmitEditKamar');
        window.UnitFormHelper.submitForm({
            url: `/admin/unit/${id}`,
            formData,
            submitBtn,
            loadingHtml: '<iconify-icon icon="lucide:loader" class="text-base animate-spin" aria-hidden="true"></iconify-icon> Mengupload & Menyimpan... Mohon Tunggu',
            defaultHtml: '<iconify-icon icon="lucide:save" class="text-base" aria-hidden="true"></iconify-icon> Simpan Perubahan',
            setSubmitting: (state) => { window.isSubmittingEdit = state; },
        });
    };
</script>
