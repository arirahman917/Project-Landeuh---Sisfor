@extends('layouts.admin')
@section('content')

{{-- ============================================================
     ADMIN UNIT / DATA KAMAR — index.blade.php
     Letakkan di: resources/views/admin/unit/index.blade.php
     Pastikan layouts/admin.blade.php sudah @include sidebar & topbar
     ============================================================ --}}

@include('admin.unit._modal-tambah')
@include('admin.unit._modal-edit')
@include('admin.unit._modal-delete')
@include('admin.unit._modal-libur')

{{-- ── STAT CARDS ────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 gap-3 sm:gap-4 mb-6">
    <div class="bg-[#fdf6e3]/80 backdrop-blur-sm rounded-2xl border border-amber-200/60 shadow-sm p-3.5 sm:p-5 flex items-center gap-3 sm:gap-4">
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#3a523a]/10 flex items-center justify-center shrink-0">
            <iconify-icon icon="lucide:hotel" class="text-xl sm:text-2xl text-[#3a523a]"></iconify-icon>
        </div>
        <div class="min-w-0">
            <p class="text-[10px] sm:text-xs font-semibold text-stone-500 tracking-wider uppercase leading-tight">Jumlah Unit</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-stone-800 leading-tight" id="statJumlahUnit">—</p>
        </div>
    </div>
    <div class="bg-[#fdf6e3]/80 backdrop-blur-sm rounded-2xl border border-amber-200/60 shadow-sm p-3.5 sm:p-5 flex items-center gap-3 sm:gap-4">
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-amber-400/15 flex items-center justify-center shrink-0">
            <iconify-icon icon="lucide:layout-grid" class="text-xl sm:text-2xl text-amber-600"></iconify-icon>
        </div>
        <div class="min-w-0">
            <p class="text-[10px] sm:text-xs font-semibold text-stone-500 tracking-wider uppercase leading-tight">Tersedia Malam Ini</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-stone-800 leading-tight" id="statTersedia">—</p>
        </div>
    </div>
</div>

{{-- ── TOOLBAR ───────────────────────────────────────────────── --}}
<div class="flex flex-col lg:flex-row lg:items-center gap-2.5 lg:gap-3 mb-5">

    {{-- Search --}}
    <div class="relative w-full lg:w-72 xl:w-80">
        <span class="absolute inset-y-0 left-3.5 flex items-center text-stone-400 pointer-events-none">
            <iconify-icon icon="lucide:search" class="text-base"></iconify-icon>
        </span>
        <input type="text" id="searchInput" placeholder="Cari nama kamar…"
            class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-stone-200 bg-white/90 text-stone-800 text-sm
                   placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition min-h-[42px]"/>
    </div>

    {{-- Filter Jenis & Sorting (50%:50% di mobile, sejajar dengan search) --}}
    <div class="grid grid-cols-2 gap-2.5 lg:flex lg:items-center lg:gap-3 w-full lg:w-auto">
        {{-- Filter Jenis Modern Dropdown --}}
        <div class="landeuh-select relative select-none w-full lg:w-[165px]" data-modern-select data-select-id="filterJenisAdmin" data-menu-min-width="180">
            <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="Filter jenis akomodasi">
                <span class="flex items-center gap-2 min-w-0 flex-1">
                    <span class="landeuh-select-label truncate">Semua Jenis</span>
                </span>
                <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
            </button>
            <input type="hidden" id="filterJenisAdmin" value="">
            <div class="landeuh-select-menu hidden" role="listbox">
                <button type="button" class="landeuh-select-option" data-value="">Semua Jenis</button>
                <button type="button" class="landeuh-select-option" data-value="Cabin">Cabin</button>
                <button type="button" class="landeuh-select-option" data-value="Rumah Industrial">Rumah Industrial</button>
                <button type="button" class="landeuh-select-option" data-value="Glamping">Glamping</button>
            </div>
        </div>

        {{-- Sort Modern Dropdown --}}
        <div class="landeuh-select relative select-none w-full lg:w-[185px]" data-modern-select data-select-id="sortSelect" data-menu-min-width="190">
            <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="Urutkan akomodasi">
                <span class="flex items-center gap-2 min-w-0 flex-1">
                    <iconify-icon icon="lucide:arrow-up-down" class="text-sm text-stone-400 shrink-0"></iconify-icon>
                    <span class="landeuh-select-label truncate">Nama A → Z</span>
                </span>
                <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
            </button>
            <input type="hidden" id="sortSelect" value="nama-az">
            <div class="landeuh-select-menu hidden" role="listbox">
                <button type="button" class="landeuh-select-option" data-value="terbaru">Terbaru</button>
                <button type="button" class="landeuh-select-option" data-value="nama-az">Nama A → Z</button>
                <button type="button" class="landeuh-select-option" data-value="nama-za">Nama Z → A</button>
                <button type="button" class="landeuh-select-option" data-value="harga-asc">Harga Terendah</button>
                <button type="button" class="landeuh-select-option" data-value="harga-desc">Harga Tertinggi</button>
            </div>
        </div>
    </div>

    {{-- Spacer --}}
    <div class="hidden lg:block lg:flex-1"></div>

    {{-- Action Buttons (50%:50% di mobile, sejajar dengan search) --}}
    <div class="grid grid-cols-2 gap-2.5 lg:flex lg:items-center lg:gap-2.5 w-full lg:w-auto">
        <button type="button" id="btnOpenLiburkanKamar"
            class="w-full lg:w-auto flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 min-h-[42px] rounded-xl font-bold text-xs sm:text-sm text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 transition-all active:scale-[0.98] whitespace-nowrap shadow-sm cursor-pointer">
            <iconify-icon icon="lucide:calendar-off" class="text-sm sm:text-base text-red-500 shrink-0"></iconify-icon>
            <span>Liburkan Kamar</span>
        </button>

        <button type="button" id="btnOpenTambahKamar"
            class="w-full lg:w-auto flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 min-h-[42px] rounded-xl font-bold text-xs sm:text-sm text-[#fdf6e3]
                   bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d]
                   hover:from-[#3d6b3d] hover:to-[#4a824a]
                   shadow-lg shadow-green-900/20 transition-all active:scale-[0.98] whitespace-nowrap cursor-pointer">
            <iconify-icon icon="lucide:plus" class="text-sm sm:text-base shrink-0"></iconify-icon>
            <span>Tambah Kamar</span>
        </button>
    </div>
</div>

{{-- ── UNIT LIST ──────────────────────────────────────────────── --}}
<div id="unitList" class="flex flex-col gap-5 relative z-10"></div>

{{-- ── PAGINATION ─────────────────────────────────────────────── --}}
<div id="paginationWrapper" class="flex items-center justify-between mt-8 mb-4 hidden">
    <div id="btnKembaliWrap"></div>
    <div id="paginationControls" class="flex items-center gap-1 flex-1 justify-center"></div>
    <div id="btnNextWrap" class="min-w-[110px] text-right"></div>
</div>

{{-- ── TOAST ──────────────────────────────────────────────────── --}}
<div id="adminToast"
    class="fixed bottom-6 right-6 z-[200] flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl
           bg-[#1e2d1e] text-white text-sm font-medium opacity-0 pointer-events-none transition-all duration-300"
>
    <iconify-icon icon="lucide:check-circle" class="text-green-400 text-lg shrink-0"></iconify-icon>
    <span id="adminToastMsg">Berhasil!</span>
</div>

{{-- ── MODAL KALENDER TRACKING ────────────────────────────────── --}}
<div id="modalKalender" class="fixed inset-0 z-[9999] bg-black/30 flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
    {{-- Inline flatpickr calendar --}}
    <div id="kalenderInline" class="flex justify-center scale-90 transition-transform duration-300"></div>
</div>

{{-- Template Keterangan / Legend (Akan disuntikkan ke dalam kalender) --}}
<template id="kalenderLegendTemplate">
    <div class="mt-2 pt-3 border-t border-stone-200 w-full px-4 pb-3">
        <div class="flex flex-col items-center gap-2">
            <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2">
                <div class="flex items-center gap-1.5">
                    <div class="w-4 h-4 rounded-full bg-[#e5e7eb] shrink-0 relative flex items-center justify-center">
                        <div class="w-full h-px bg-[#9ca3af] absolute"></div>
                    </div>
                    <span class="text-[11px] text-stone-600 font-medium leading-tight">Pesanan Reguler</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <div class="w-4 h-4 rounded-full bg-indigo-100 shrink-0 relative flex items-center justify-center">
                        <div class="w-full h-px bg-indigo-700 absolute"></div>
                    </div>
                    <span class="text-[11px] text-stone-600 font-medium leading-tight">Paket Corporate</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <div class="w-4 h-4 rounded-full bg-red-100 shrink-0 relative flex items-center justify-center">
                        <div class="w-full h-px bg-red-500 absolute"></div>
                    </div>
                    <span class="text-[11px] text-stone-600 font-medium leading-tight">Libur / Diblokir</span>
                </div>
            </div>
            <div class="text-[10px] text-stone-400 italic">
                * Unit tidak tersedia untuk dipesan pada tanggal yang ditandai
            </div>
        </div>
    </div>
</template>

<style nonce="{{ $cspNonce ?? '' }}">
.unit-card {
    background: rgba(253,246,227,0.65);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.45);
    border-radius: 1rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
}
.unit-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(0,0,0,0.1);
}
.unit-img-grid {
    position: relative;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    grid-template-rows: 5fr 3fr;
    gap: 2px;
    width: 260px;
    min-width: 260px;
    align-self: stretch;
    overflow: hidden;
    cursor: pointer;
}
.unit-img-grid .img-main  { grid-column: span 3; overflow: hidden; position: relative; }
.unit-img-grid .img-thumb { overflow: hidden; position: relative; }
.unit-img-grid img {
    position: absolute; inset: 0; width: 100%; height: 100%;
    object-fit: cover; transition: transform 0.3s;
}
.unit-img-grid img:hover { transform: scale(1.06); }
.unit-img-grid .overlay-label {
    position: absolute; inset: 0;
    background: rgba(0,0,0,0.42);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 0.72rem; font-weight: 600;
}
.booked-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 2px 10px; border-radius: 8px;
    background: #fef2f2; color: #dc2626;
    font-size: 11px; font-weight: 600;
    border: 1px solid #fecaca;
}
.available-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 2px 10px; border-radius: 8px;
    background: #f0fdf4; color: #16a34a;
    font-size: 11px; font-weight: 600;
    border: 1px solid #bbf7d0;
}
/* Flatpickr booked-date styling for admin calendar tracking */
.flatpickr-day.flatpickr-disabled.booked-date {
    background-color: #e5e7eb !important;
    border-color: transparent !important;
    color: #9ca3af !important;
    border-radius: 50% !important;
    text-decoration: line-through;
}
.flatpickr-day.flatpickr-disabled.corporate-booked-date {
    background-color: #e0e7ff !important; /* indigo-100 */
    color: #4338ca !important; /* indigo-700 */
}
.flatpickr-day.flatpickr-disabled.holiday-booked-date {
    background-color: #fee2e2 !important; /* red-100 */
    color: #ef4444 !important; /* red-500 */
}
#kalenderInline .flatpickr-calendar {
    box-shadow: none !important;
    border: 1px solid #e7e5e4 !important;
    border-radius: 0.75rem !important;
}
/* Read-only: no selection styling, no active state, hover only */
#kalenderInline .flatpickr-day:not(.flatpickr-disabled) {
    cursor: default !important;
}
#kalenderInline .flatpickr-day.today {
    background: transparent !important;
    border-color: transparent !important;
    color: #44403c !important;
}
#kalenderInline .flatpickr-day:not(.flatpickr-disabled):hover,
#kalenderInline .flatpickr-day.today:not(.flatpickr-disabled):hover {
    background: #f3f4f6 !important;
    border-color: #e5e7eb !important;
    color: #374151 !important;
}
#kalenderInline .flatpickr-day.selected,
#kalenderInline .flatpickr-day.startRange,
#kalenderInline .flatpickr-day.endRange,
#kalenderInline .flatpickr-day.selected:hover,
#kalenderInline .flatpickr-day.startRange:hover,
#kalenderInline .flatpickr-day.endRange:hover {
    background: transparent !important;
    color: #44403c !important;
    border-color: transparent !important;
    box-shadow: none !important;
}
#kalenderInline .flatpickr-day:active {
    background: #e5e7eb !important;
    box-shadow: none !important;
}
@media (max-width: 768px) {
    .unit-img-grid { width: 100%; min-width: unset; height: 200px; border-radius: 0.75rem 0.75rem 0 0; }
}
.unit-img-thumb-rel { position: relative; }
.month-chip-0  { background: #FFE0E0; color: #CC3333; border: 1px solid #FFBBBB; }
.month-chip-1  { background: #DDEAFF; color: #335599; border: 1px solid #B8D0FF; }
.month-chip-2  { background: #DDFCE0; color: #1E8C30; border: 1px solid #B0E8B8; }
.month-chip-3  { background: #FFF6DD; color: #BB7711; border: 1px solid #FFE8AA; }
.month-chip-4  { background: #E6FFDD; color: #3D9900; border: 1px solid #C0F0A0; }
.month-chip-5  { background: #EEDDFF; color: #7733BB; border: 1px solid #DDBBFF; }
.month-chip-6  { background: #DDF0FF; color: #2266AA; border: 1px solid #AADDFF; }
.month-chip-7  { background: #FFE5EE; color: #CC2266; border: 1px solid #FFBBCC; }
.month-chip-8  { background: #FFF0DD; color: #CC6600; border: 1px solid #FFDDAA; }
.month-chip-9  { background: #FCFCE0; color: #7A7A00; border: 1px solid #EEE8A0; }
.month-chip-10 { background: #FFDDF5; color: #BB2288; border: 1px solid #FFBBDD; }
.month-chip-11 { background: #DEE0FF; color: #4444CC; border: 1px solid #C0C8FF; }
.month-pill-0  { background: #CC3333; color: #fff; }
.month-pill-1  { background: #335599; color: #fff; }
.month-pill-2  { background: #1E8C30; color: #fff; }
.month-pill-3  { background: #BB7711; color: #fff; }
.month-pill-4  { background: #3D9900; color: #fff; }
.month-pill-5  { background: #7733BB; color: #fff; }
.month-pill-6  { background: #2266AA; color: #fff; }
.month-pill-7  { background: #CC2266; color: #fff; }
.month-pill-8  { background: #CC6600; color: #fff; }
.month-pill-9  { background: #7A7A00; color: #fff; }
.month-pill-10 { background: #BB2288; color: #fff; }
.month-pill-11 { background: #4444CC; color: #fff; }
</style>

@push('scripts')
<script src="{{ asset('vendor/iconify/iconify-icon.min.js') }}"></script>
<script nonce="{{ $cspNonce ?? '' }}">
    const AKOMODASI_DATA = @json($accommodations);
    const DATE_SETTINGS = @json($dateSettings ?? []);

    window.UnitFormHelper = (function () {
        const ERROR_CLASSES = ['border-red-500', 'ring-2', 'ring-red-200', 'bg-red-50/40'];
        const boundIds = new Set();

        function clearField(el) {
            if (!el) return;
            if (el.type === 'hidden' && window.LandeuhSelect) {
                window.LandeuhSelect.markInvalid(el.id, false);
                return;
            }
            el.classList.remove(...ERROR_CLASSES);
            el.removeAttribute('aria-invalid');
        }

        function markField(el) {
            if (!el) return;
            if (el.type === 'hidden' && window.LandeuhSelect) {
                window.LandeuhSelect.markInvalid(el.id, true);
                return;
            }
            el.classList.add(...ERROR_CLASSES);
            el.setAttribute('aria-invalid', 'true');
        }

        return {
            clearFields(ids) {
                (ids || []).forEach(id => clearField(document.getElementById(id)));
            },
            bindAutoClear(ids) {
                (ids || []).forEach(id => {
                    if (boundIds.has(id)) return;
                    const el = document.getElementById(id);
                    if (!el) return;
                    const evt = (el.tagName === 'SELECT' || el.type === 'hidden') ? 'change' : 'input';
                    el.addEventListener(evt, () => {
                        if (String(el.value || '').trim()) clearField(el);
                    });
                    boundIds.add(id);
                });
            },
            validateRequired(fields) {
                const missing = [];
                (fields || []).forEach(({ id, label }) => {
                    const el = document.getElementById(id);
                    if (!el) return;
                    if (!String(el.value || '').trim()) {
                        markField(el);
                        const focusEl = (el.type === 'hidden' && window.LandeuhSelect)
                            ? (window.LandeuhSelect.getTrigger(el.id) || el)
                            : el;
                        missing.push({ el: focusEl, label });
                    } else {
                        clearField(el);
                    }
                });

                if (missing.length > 0) {
                    window.showAdminAlertModal({
                        type: 'warning',
                        title: 'Informasi Belum Lengkap',
                        message: 'Mohon lengkapi informasi wajib berikut sebelum menyimpan unit akomodasi:',
                        items: missing.map(m => m.label),
                        buttonText: 'Lengkapi Sekarang',
                        focusTarget: missing[0].el,
                    });
                    return false;
                }
                return true;
            },
            filterValidImages(files) {
                const validFiles = [];
                const oversizedNames = [];
                files.forEach(file => {
                    if (file.size > 2 * 1024 * 1024) {
                        oversizedNames.push(`${file.name} (melebihi 2MB)`);
                    } else {
                        validFiles.push(file);
                    }
                });
                if (oversizedNames.length > 0) {
                    window.showAdminAlertModal({
                        type: 'warning',
                        title: 'Ukuran Gambar Melebihi Batas',
                        message: 'Gambar berikut gagal dipilih karena ukurannya melebihi batas maksimal 2MB per file:',
                        listHeading: 'File yang dilewati:',
                        items: oversizedNames,
                        buttonText: 'Mengerti',
                    });
                }
                validFiles.sort((a, b) => a.name.localeCompare(b.name));
                return validFiles;
            },
            submitForm({ url, formData, submitBtn, loadingHtml, defaultHtml, setSubmitting }) {
                setSubmitting(true);
                submitBtn.disabled = true;
                submitBtn.innerHTML = loadingHtml;

                const resetBtn = () => {
                    setSubmitting(false);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = defaultHtml;
                };

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(async res => {
                    const data = await res.json().catch(() => ({}));
                    return { ok: res.ok, status: res.status, data };
                })
                .then(({ ok, data }) => {
                    if (ok && data.success) {
                        const hashPage = window.location.hash.replace('#page=', '');
                        window.location.href = window.location.pathname + '#page=' + (hashPage || '1');
                        window.location.reload();
                    } else {
                        const validationErrors = data && data.errors
                            ? Object.values(data.errors).flat().filter(Boolean)
                            : [];
                        window.showAdminAlertModal({
                            type: 'error',
                            title: 'Gagal Menyimpan Data',
                            message: data.message || 'Terjadi kesalahan saat menyimpan data unit akomodasi.',
                            listHeading: validationErrors.length ? 'Detail validasi:' : undefined,
                            items: validationErrors,
                            buttonText: 'Mengerti',
                        });
                        resetBtn();
                    }
                })
                .catch(err => {
                    console.error(err);
                    window.showAdminAlertModal({
                        type: 'error',
                        title: 'Terjadi Kesalahan Jaringan',
                        message: 'Tidak dapat terhubung ke server. Periksa koneksi Anda dan coba lagi.',
                        buttonText: 'Mengerti',
                    });
                    resetBtn();
                });
            },
            normalizeListItems(raw) {
                if (Array.isArray(raw)) {
                    return raw.map(v => String(v ?? '').trim()).filter(Boolean);
                }
                if (typeof raw === 'string') {
                    return raw.split(';').map(v => v.trim()).filter(Boolean);
                }
                return [];
            },
            createDynamicRow(listId, value = '', placeholder = 'Tambah item…', itemLabel = 'item') {
                const container = document.getElementById(listId);
                if (!container) return null;

                const row = document.createElement('div');
                row.className = 'flex items-center gap-2';
                row.setAttribute('data-unit-dyn-row', '1');

                const input = document.createElement('input');
                input.type = 'text';
                input.className = 'unit-dyn-input flex-1 min-w-0 px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition';
                input.value = String(value ?? '');
                input.placeholder = placeholder;
                input.setAttribute('aria-label', itemLabel);

                const delBtn = document.createElement('button');
                delBtn.type = 'button';
                delBtn.className = 'unit-dyn-del w-[42px] h-[42px] shrink-0 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 flex items-center justify-center transition cursor-pointer active:scale-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600';
                delBtn.setAttribute('data-unit-dyn-del', '1');
                delBtn.setAttribute('aria-label', `Hapus ${itemLabel}`);
                delBtn.title = `Hapus ${itemLabel}`;
                delBtn.innerHTML = '<iconify-icon icon="lucide:x" class="text-sm pointer-events-none" aria-hidden="true"></iconify-icon>';

                row.appendChild(input);
                row.appendChild(delBtn);
                container.appendChild(row);
                return { row, input };
            },
            addDynamicRow(listId, placeholder = 'Tambah item…', itemLabel = 'item') {
                const created = this.createDynamicRow(listId, '', placeholder, itemLabel);
                created?.input?.focus();
                return created;
            },
            populateDynamicList(listId, values, placeholder = 'Tambah item…', itemLabel = 'item') {
                const container = document.getElementById(listId);
                if (!container) return;
                container.innerHTML = '';
                this.normalizeListItems(values).forEach(val => {
                    this.createDynamicRow(listId, val, placeholder, itemLabel);
                });
            },
            getDynamicListValues(listId) {
                return [...document.querySelectorAll(`#${listId} .unit-dyn-input`)]
                    .map(input => input.value.trim())
                    .filter(Boolean);
            },
            appendListToFormData(formData, fieldName, listId) {
                const items = this.getDynamicListValues(listId);
                if (items.length > 0) {
                    items.forEach(val => formData.append(`${fieldName}[]`, val));
                } else {
                    formData.append(fieldName, '');
                }
            },
            LIST_FIELDS: [
                { key: 'fasilitas', btnSuffix: 'UnitFasilitas', placeholder: 'cth. AC / WiFi / Balkon', label: 'Fasilitas kamar' },
                { key: 'makanan',   btnSuffix: 'UnitMakanan',   placeholder: 'cth. Air Mineral / Kopi & Teh', label: 'Makanan & minuman' },
                { key: 'catatan',   btnSuffix: 'UnitCatatan',   placeholder: 'cth. Check-in pukul 14.00 WIB', label: 'Catatan khusus' },
            ],
            bindDynamicListButtons(prefix) {
                const capPrefix = prefix.charAt(0).toUpperCase() + prefix.slice(1);
                this.LIST_FIELDS.forEach(({ key, btnSuffix, placeholder, label }) => {
                    const btn = document.getElementById(`btnAdd${capPrefix}${btnSuffix}`);
                    if (!btn || btn.dataset.unitDynBound === '1') return;
                    btn.dataset.unitDynBound = '1';
                    btn.addEventListener('click', () => {
                        this.addDynamicRow(`${prefix}_${key}_list`, placeholder, label);
                    });
                });
            },
            clearDynamicLists(prefix) {
                this.LIST_FIELDS.forEach(({ key }) => {
                    const el = document.getElementById(`${prefix}_${key}_list`);
                    if (el) el.innerHTML = '';
                });
            },
            populateUnitDynamicLists(prefix, item) {
                this.LIST_FIELDS.forEach(({ key, placeholder, label }) => {
                    this.populateDynamicList(`${prefix}_${key}_list`, item ? item[key] : [], placeholder, label);
                });
            },
            appendDynamicListsToFormData(formData, prefix) {
                this.LIST_FIELDS.forEach(({ key }) => {
                    this.appendListToFormData(formData, key, `${prefix}_${key}_list`);
                });
            }
        };
    })();

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        const alertModal = document.getElementById('modalAdminAlert');
        if (alertModal && !alertModal.classList.contains('hidden')) return;

        const tambahModal = document.getElementById('modalTambahKamar');
        if (tambahModal && !tambahModal.classList.contains('hidden')) {
            window.closeModalTambah?.();
            return;
        }
        const editModal = document.getElementById('modalEditKamar');
        if (editModal && !editModal.classList.contains('hidden')) {
            window.closeModalEdit?.();
            return;
        }
        const deleteModal = document.getElementById('modalDeleteKamar');
        if (deleteModal && !deleteModal.classList.contains('hidden')) {
            window.closeDeleteModal?.();
            return;
        }
        const liburModal = document.getElementById('modalLiburkanKamar');
        if (liburModal && !liburModal.classList.contains('hidden')) {
            if (window._landeuhLiburKamarFp && window._landeuhLiburKamarFp.isOpen) {
                e.stopPropagation();
                window._landeuhLiburKamarFp.close();
                return;
            }
            window.closeLiburKamarModal?.();
            return;
        }
        const listLiburModal = document.getElementById('modalListLibur');
        if (listLiburModal && !listLiburModal.classList.contains('hidden')) {
            window.closeModalListLibur?.();
            return;
        }
        const kalenderModal = document.getElementById('modalKalender');
        if (kalenderModal && kalenderModal.classList.contains('opacity-100')) {
            window.closeKalenderModal?.();
        }
    }, true);
</script>
<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    const PER_PAGE  = 5;
    let hashPage    = parseInt(window.location.hash.replace('#page=', ''));
    let currentPage = hashPage ? hashPage : 1;
    let filteredData = [];
    let sortMode     = sessionStorage.getItem('adminSortMode') || 'nama-az';
    const basePath   = "{{ asset('images/akomodasi') }}";
    const imgs       = ['a.png','b.png','c.png','d.png'];

    // ── Format Rupiah ──────────────────────────────────────────
    function fmt(n) {
        return 'IDR ' + Number(n).toLocaleString('id-ID');
    }

    // ── Format Image URL ───────────────────────────────────────
    function formatImgUrl(url) {
        if (!url) return '';
        if (typeof url !== 'string') {
            try {
                if (Array.isArray(url) && url.length > 0) return formatImgUrl(url[0]);
                url = String(url);
            } catch(e) {
                return '';
            }
        }
        
        url = url.replace(/\\/g, '');
        url = url.replace(/"/g, '');
        url = url.replace(/'/g, '');
        url = url.replace(/\[/g, '');
        url = url.replace(/\]/g, '');

        if (url.includes(',')) {
            url = url.split(',')[0].trim();
        }

        if (url.startsWith('http') || url.startsWith('data:')) return url;
        return url.startsWith('/') ? url : '/' + url;
    }
    window.formatImgUrl = formatImgUrl;

    // Helper to parse date strictly in local time (00:00:00) to prevent timezone/hour shifting bugs
    function parseToLocalDate(dateInput) {
        if (!dateInput) return null;
        let str = "";
        if (typeof dateInput === 'string') {
            str = dateInput.split(/[T ]/)[0]; // Ambil bagian tanggal saja, misal "2026-05-29"
        } else {
            const d = new Date(dateInput);
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const r = String(d.getDate()).padStart(2, '0');
            str = `${y}-${m}-${r}`;
        }
        const [year, month, day] = str.split('-').map(Number);
        return new Date(year, month - 1, day, 0, 0, 0, 0);
    }

    function toYmdLocal(dateObj) {
        const d = parseToLocalDate(dateObj);
        if (!d || isNaN(d.getTime())) return '';
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    }

    function getNormalizedBookedDates(booking) {
        if (!booking || !Array.isArray(booking.booked_dates)) return [];
        return [...new Set(booking.booked_dates.map(d => String(d || '').split(/[T ]/)[0]).filter(Boolean))].sort();
    }

    function dedupeBookingsById(bookings) {
        const seen = new Set();
        const result = [];
        (bookings || []).forEach(b => {
            if (!b) return;
            if (b.id !== undefined && b.id !== null) {
                const key = String(b.id);
                if (seen.has(key)) return;
                seen.add(key);
            }
            result.push(b);
        });
        return result;
    }

    function bookingCoversDate(booking, dateObj) {
        if (!booking || booking.status === 'failed' || booking.status === 'refunded') return false;
        const explicitDates = getNormalizedBookedDates(booking);
        if (explicitDates.length > 0) {
            return explicitDates.includes(toYmdLocal(dateObj));
        }
        const target = parseToLocalDate(dateObj);
        const bIn = parseToLocalDate(booking.check_in_date);
        const bOut = parseToLocalDate(booking.check_out_date);
        if (!target || !bIn || !bOut || isNaN(bIn.getTime()) || isNaN(bOut.getTime())) return false;
        return target.getTime() >= bIn.getTime() && target.getTime() < bOut.getTime();
    }

    function bookingHasActiveOrFutureNight(booking, todayDate) {
        if (!booking || booking.status === 'failed' || booking.status === 'refunded') return false;
        const todayYmd = toYmdLocal(todayDate);
        const explicitDates = getNormalizedBookedDates(booking);
        if (explicitDates.length > 0) {
            return explicitDates.some(d => d >= todayYmd);
        }
        const bOut = parseToLocalDate(booking.check_out_date);
        const today = parseToLocalDate(todayDate);
        if (!bOut || !today || isNaN(bOut.getTime())) return false;
        return bOut.getTime() > today.getTime();
    }

    function getBookingSortDate(booking) {
        const explicitDates = getNormalizedBookedDates(booking);
        if (explicitDates.length > 0) {
            return parseToLocalDate(explicitDates[0]);
        }
        return parseToLocalDate(booking.check_in_date);
    }

    function formatBookingDateRangeLabel(booking, fmtDate) {
        const explicitDates = getNormalizedBookedDates(booking);
        if (explicitDates.length > 0) {
            let isContiguous = true;
            for (let i = 1; i < explicitDates.length; i++) {
                const prev = parseToLocalDate(explicitDates[i - 1]);
                const cur = parseToLocalDate(explicitDates[i]);
                prev.setDate(prev.getDate() + 1);
                if (prev.getTime() !== cur.getTime()) {
                    isContiguous = false;
                    break;
                }
            }
            if (!isContiguous) {
                return explicitDates.map(d => fmtDate(parseToLocalDate(d))).join(', ');
            }
            const start = parseToLocalDate(explicitDates[0]);
            const end = parseToLocalDate(explicitDates[explicitDates.length - 1]);
            end.setDate(end.getDate() + 1);
            return `${fmtDate(start)} &rarr; ${fmtDate(end)}`;
        }
        const bIn = parseToLocalDate(booking.check_in_date);
        const bOut = parseToLocalDate(booking.check_out_date);
        return `${fmtDate(bIn)} &rarr; ${fmtDate(bOut)}`;
    }

    function countBookedSlotsForUnit(item, dateObj) {
        const totalSlots = parseInt(item.slot || 0);
        const active = dedupeBookingsById(item.bookings || []).filter(b => bookingCoversDate(b, dateObj));
        if (active.some(b => !!b.is_corporate)) {
            return totalSlots;
        }
        return Math.min(totalSlots, active.length);
    }

    // ── Toast ──────────────────────────────────────────────────
    function showToast(msg, icon = 'lucide:check-circle', color = 'text-green-400') {
        const t = document.getElementById('adminToast');
        const m = document.getElementById('adminToastMsg');
        const i = t.querySelector('iconify-icon');
        m.textContent = msg;
        i.setAttribute('icon', icon);
        i.className = `${color} text-lg shrink-0`;
        t.style.opacity = '1';
        t.style.transform = 'translateY(0)';
        setTimeout(() => { t.style.opacity = '0'; }, 2500);
    }
    window.showToast = showToast;

    window.toggleCollapseUnit = function(id) {
        const content = document.getElementById('collapse-content-' + id);
        const fade = document.getElementById('collapse-fade-' + id);
        const btn = document.getElementById('btn-collapse-' + id);
        if (!content || !btn) return;

        if (content.style.maxHeight === '2000px') {
            content.style.maxHeight = ''; // reset to class default (140px)
            if (fade) fade.style.opacity = '1';
            btn.innerHTML = 'Lihat selengkapnya <iconify-icon icon="lucide:chevron-down"></iconify-icon>';
        } else {
            content.style.maxHeight = '2000px';
            if (fade) fade.style.opacity = '0';
            btn.innerHTML = 'Sembunyikan <iconify-icon icon="lucide:chevron-up"></iconify-icon>';
        }
    };
    window.toggleCollapse = window.toggleCollapseUnit;

    function renderCard(item, no) {
        const today = parseToLocalDate(new Date());
        const totalSlots = parseInt(item.slot || 0);

        const countBookedToday = countBookedSlotsForUnit(item, today);
        const countTersediaToday = Math.max(0, totalSlots - countBookedToday);

        // Filter booked dates to show only active current & future bookings
        const uniqueUnitBookings = dedupeBookingsById(item.bookings || []);
        const currentAndFutureBookings = uniqueUnitBookings.filter(b => bookingHasActiveOrFutureNight(b, today));

        const slotLabel = item.jenis === 'Glamping'
            ? `Sisa ${item.slot} Unit Tenda`
            : `Sisa ${item.slot} Unit`;

        // ── Month color palette (matching reference) ──────────────
        const MONTH_COLORS = [
            { name: 'Januari',   bg: '#FFE0E0', text: '#CC3333', border: '#FFBBBB' },
            { name: 'Februari',  bg: '#DDEAFF', text: '#335599', border: '#B8D0FF' },
            { name: 'Maret',     bg: '#DDFCE0', text: '#1E8C30', border: '#B0E8B8' },
            { name: 'April',     bg: '#FFF6DD', text: '#BB7711', border: '#FFE8AA' },
            { name: 'Mei',       bg: '#E6FFDD', text: '#3D9900', border: '#C0F0A0' },
            { name: 'Juni',      bg: '#EEDDFF', text: '#7733BB', border: '#DDBBFF' },
            { name: 'Juli',      bg: '#DDF0FF', text: '#2266AA', border: '#AADDFF' },
            { name: 'Agustus',   bg: '#FFE5EE', text: '#CC2266', border: '#FFBBCC' },
            { name: 'September', bg: '#FFF0DD', text: '#CC6600', border: '#FFDDAA' },
            { name: 'Oktober',   bg: '#FCFCE0', text: '#7A7A00', border: '#EEE8A0' },
            { name: 'November',  bg: '#FFDDF5', text: '#BB2288', border: '#FFBBDD' },
            { name: 'Desember',  bg: '#DEE0FF', text: '#4444CC', border: '#C0C8FF' },
        ];
        const MONTH_SHORT = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];

        // Booked date badges — grouped by check-in month, color-coded (Accordion Style)
        let bookedBadgesHtml = '';
        if (currentAndFutureBookings.length > 0) {
            // Sort bookings by check-in date ascending
            const sorted = [...currentAndFutureBookings].sort((a, b) => {
                return getBookingSortDate(a).getTime() - getBookingSortDate(b).getTime();
            });

            const fmtDate = (d) => {
                const dd = String(d.getDate()).padStart(2, '0');
                const mm = String(d.getMonth() + 1).padStart(2, '0');
                const yyyy = d.getFullYear();
                return `${dd}-${mm}-${yyyy}`;
            };

            const groups = {};
            sorted.forEach(b => {
                const bIn = getBookingSortDate(b);
                const key = `${bIn.getFullYear()}-${String(bIn.getMonth()).padStart(2,'0')}`;
                if (!groups[key]) groups[key] = { month: bIn.getMonth(), year: bIn.getFullYear(), bookings: [] };
                groups[key].bookings.push(b);
            });

            const accordionsHtml = Object.keys(groups).sort().map(key => {
                const g = groups[key];
                const c = MONTH_COLORS[g.month];
                const monthLabel = `${MONTH_SHORT[g.month]} ${g.year}`;
                
                // Collapsed (hidden) by default!
                const isOpen = false;

                const badges = g.bookings.map(b => {
                    const dateLabel = formatBookingDateRangeLabel(b, fmtDate);
                    
                    if (b.is_corporate) {
                        const displayStr = `${dateLabel} ▪ Paket Corp. ${b.corporate_label} (${b.pemesan_nama || 'Tamu'})`;
                        return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg shadow-sm text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-300 border-dashed">
                            <iconify-icon icon="lucide:building-2" class="text-[11px]"></iconify-icon>${displayStr}
                        </span>`;
                    } else {
                        const displayStr = `${dateLabel} (${b.pemesan_nama || 'Tamu'})`;
                        return `<span class="month-chip-${g.month} inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg shadow-sm text-[10px] font-semibold whitespace-nowrap">
                            ${displayStr}
                        </span>`;
                    }
                }).join('');

                return `
                <div class="border border-stone-200/60 rounded-xl overflow-hidden bg-white/40 shadow-sm">
                    <div class="px-3 py-2 bg-stone-50/80 cursor-pointer flex justify-between items-center hover:bg-stone-100 transition" data-unit-accordion="1">
                        <div class="flex items-center gap-2">
                            <span class="month-pill-${g.month} inline-flex items-center gap-1 px-2 py-1 rounded-md text-[9px] font-bold tracking-wide whitespace-nowrap shadow-sm">
                                <iconify-icon icon="lucide:calendar-days" class="text-[10px]"></iconify-icon>${monthLabel}
                            </span>
                            <span class="text-[11px] font-bold text-stone-600">${g.bookings.length} booking</span>
                        </div>
                        <iconify-icon icon="lucide:chevron-down" class="chevron text-stone-400 transition-transform duration-200 ${isOpen ? 'rotate-180' : ''}"></iconify-icon>
                    </div>
                    <div class="${isOpen ? '' : 'hidden'} border-t border-stone-100 p-2.5 flex flex-col gap-1.5">
                        ${badges}
                    </div>
                </div>`;
            }).join('');

            bookedBadgesHtml = `<div class="flex flex-col gap-2 mt-1">${accordionsHtml}</div>`;
        }

        // Baris rincian unit
        const fasilitasText = Array.isArray(item.fasilitas) && item.fasilitas.length > 0 ? item.fasilitas.join(', ') : '-';
        const makananText   = Array.isArray(item.makanan) && item.makanan.length > 0 ? item.makanan.join(', ') : '-';
        const catatanText   = Array.isArray(item.catatan) && item.catatan.length > 0 ? item.catatan.join(', ') : '-';
        const tableRows = [
            ['Jenis Akomodasi',    item.jenis],
            ['Jenis Kasur',        item.kasur || '-'],
            ['Fasilitas Kamar',    fasilitasText],
            ['Makanan & Minuman',  makananText],
            ['Untuk berapa orang', `Maks ${item.max_orang} Dewasa`],
            ['Slot',               item.slot],
            ['Harga Weekday',      `[${fmt(item.harga_weekday)}, "Tanpa Breakfast"]`],
            ['Harga Weekend',      `[${fmt(item.harga_weekend)}, "Free Breakfast ${item.max_orang} pax"]`],
            ['Harga Highseason',   `[${fmt(item.harga_highseason)}, "Free Breakfast ${item.max_orang} pax"]`],
            ['Catatan Khusus',     catatanText],
        ].map(([label, val]) => `
            <tr class="border-b border-stone-100 last:border-0">
                <td class="py-2 pr-3 text-xs font-semibold text-stone-600 whitespace-nowrap align-top">${label}</td>
                <td class="py-2 text-xs text-stone-800">${val}</td>
            </tr>`
        ).join('');

        return `
        <div class="unit-card flex flex-col md:flex-row" data-id="${item.id}">
            {{-- Number badge --}}
            <div class="hidden md:flex items-center justify-center w-10 shrink-0 font-bold text-stone-400 text-base self-center">
                ${no}
            </div>

            {{-- Image grid --}}
            <div class="unit-img-grid" data-unit-lightbox="${item.id}">
                <span class="absolute top-2.5 left-2.5 z-10 pointer-events-none max-w-[54%] truncate text-[11px] font-bold px-2.5 py-1 rounded-lg shadow-md backdrop-blur-sm border
                    ${item.jenis === 'Cabin'
                        ? 'bg-white/95 text-blue-800 border-blue-200/80'
                        : item.jenis === 'Glamping'
                        ? 'bg-white/95 text-emerald-800 border-emerald-200/80'
                        : 'bg-white/95 text-orange-800 border-orange-200/80'}">
                    ${item.jenis}
                </span>
                ${checkIsCurrentlyLibur(item) ? `
                    <span class="absolute top-2.5 right-2.5 z-10 pointer-events-none inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-lg bg-red-50/95 backdrop-blur-sm text-red-700 border border-red-200 shadow-md whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>Lagi Libur
                    </span>
                ` : ''}
                <div class="img-main"><img src="${formatImgUrl(Array.isArray(item.gambar) && item.gambar.length > 0 ? item.gambar[0] : item.gambar)}" alt="${item.judul}" loading="lazy"></div>
                <div class="img-thumb"><img src="${formatImgUrl(Array.isArray(item.gambar) && item.gambar.length > 1 ? item.gambar[1] : (Array.isArray(item.gambar) && item.gambar.length > 0 ? item.gambar[0] : item.gambar))}" alt="" loading="lazy"></div>
                <div class="img-thumb"><img src="${formatImgUrl(Array.isArray(item.gambar) && item.gambar.length > 2 ? item.gambar[2] : (Array.isArray(item.gambar) && item.gambar.length > 0 ? item.gambar[0] : item.gambar))}" alt="" loading="lazy"></div>
                <div class="img-thumb unit-img-thumb-rel">
                    <img src="${formatImgUrl(Array.isArray(item.gambar) && item.gambar.length > 3 ? item.gambar[3] : (Array.isArray(item.gambar) && item.gambar.length > 0 ? item.gambar[0] : item.gambar))}" alt="" loading="lazy">
                    <div class="overlay-label"><span>Lihat foto</span></div>
                </div>
            </div>

            {{-- Content --}}
            <div class="flex-1 p-4 md:p-5 flex flex-col gap-3 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-base font-bold text-stone-900 min-w-0">${item.judul}</h3>
                    ${hasBlockedPeriods(item) ? `
                    <button type="button" data-unit-libur-list="${item.id}"
                        class="inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 shadow-sm whitespace-nowrap transition cursor-pointer active:scale-95 shrink-0">
                        <iconify-icon icon="lucide:calendar-off" class="text-xs"></iconify-icon> Tanggal Libur/Blokir
                    </button>
                    ` : ''}
                </div>

                {{-- Availability badges --}}
                <div class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="available-badge">
                            <iconify-icon icon="lucide:check-circle" class="text-xs"></iconify-icon>
                            Tersedia Malam Ini : ${countTersediaToday}
                        </div>
                        <div class="booked-badge">
                            <iconify-icon icon="lucide:calendar-x" class="text-xs"></iconify-icon>
                            Terisi Malam Ini : ${countBookedToday}
                        </div>
                    </div>
                    ${currentAndFutureBookings.length > 0 ? `<div class="flex flex-col gap-2">${bookedBadgesHtml}</div>` : ''}
                </div>

                {{-- Detail table with collapse on mobile --}}
                <div class="relative overflow-hidden transition-[max-height] duration-500 ease-in-out max-h-[140px] md:max-h-none" id="collapse-content-${item.id}">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[280px]">${tableRows}</table>
                    </div>
                    <div class="absolute bottom-0 left-0 w-full h-16 bg-gradient-to-t from-[#fbf3e0] via-[#fbf3e0]/80 to-transparent md:hidden pointer-events-none transition-opacity duration-300" id="collapse-fade-${item.id}"></div>
                </div>
                <button type="button" class="md:hidden flex items-center justify-center w-full gap-1 text-xs font-bold text-[#3a523a] mt-1 py-2 bg-[#fbf3e0] hover:bg-[#f4ebd0] rounded-lg transition-colors border border-gray-200 active:scale-[0.99] cursor-pointer shadow-2xs" id="btn-collapse-${item.id}" data-unit-collapse="${item.id}">Lihat selengkapnya <iconify-icon icon="lucide:chevron-down"></iconify-icon></button>

                {{-- Actions --}}
                <div class="flex items-center gap-2 pt-1 w-full">
                    <button type="button" data-unit-kalender="${item.id}"
                        class="flex-1 md:flex-initial inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 rounded-lg text-xs font-bold
                               text-gray-700 bg-white hover:bg-gray-50 border border-gray-300 transition shadow-sm active:scale-[0.97] cursor-pointer whitespace-nowrap">
                        <iconify-icon icon="lucide:calendar-days" class="text-sm text-gray-600 shrink-0"></iconify-icon>
                        <span>Kalender</span>
                    </button>
                    <button type="button" data-unit-edit="${item.id}"
                        class="flex-1 md:flex-initial inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 rounded-lg text-xs font-bold
                               text-white bg-blue-500 hover:bg-blue-600 transition shadow-sm active:scale-[0.97] cursor-pointer whitespace-nowrap">
                        <iconify-icon icon="lucide:pencil" class="text-sm shrink-0"></iconify-icon>
                        <span>Edit</span>
                    </button>
                    <button type="button" data-unit-delete="${item.id}"
                        class="flex-1 md:flex-initial inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 rounded-lg text-xs font-bold
                               text-white bg-red-500 hover:bg-red-600 transition shadow-sm active:scale-[0.97] cursor-pointer whitespace-nowrap">
                        <iconify-icon icon="lucide:trash-2" class="text-sm shrink-0"></iconify-icon>
                        <span>Hapus</span>
                    </button>
                </div>
            </div>
        </div>`;
    }

    // ── Hapus unit ─────────────────────────────────────────────
    window.performDelete = function(id) {
        // Tampilkan toast loading
        showToast('Sedang menghapus, mohon tunggu...', 'lucide:loader', 'text-amber-400');

        fetch(`/admin/unit/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = window.location.pathname + '#page=' + currentPage;
                window.location.reload();
            } else {
                showAdminAlertModal({
                    type: 'error',
                    title: 'Gagal Menghapus Data',
                    message: data.message || 'Terjadi kesalahan saat menghapus data unit.'
                });
            }
        })
        .catch(err => {
            console.error(err);
            showAdminAlertModal({
                type: 'error',
                title: 'Terjadi Kesalahan Jaringan',
                message: 'Terjadi kesalahan jaringan saat menghapus data.'
            });
        });
    };

    // ── Render halaman ─────────────────────────────────────────
    window.renderUnitTable = function() {
        const start    = (currentPage - 1) * PER_PAGE;
        const pageData = filteredData.slice(start, start + PER_PAGE);
        document.getElementById('unitList').innerHTML =
            pageData.length
                ? pageData.map((item, i) => renderCard(item, start + i + 1)).join('')
                : '<div class="text-center py-20 text-stone-400"><iconify-icon icon="lucide:search-x" class="text-5xl mb-3"></iconify-icon><p class="text-sm">Tidak ada unit yang ditemukan.</p></div>';

        // Stats
        let totalSlots = 0;
        let totalTersediaToday = 0;
        const today = parseToLocalDate(new Date());

        AKOMODASI_DATA.forEach(item => {
            const slots = parseInt(item.slot || 0);
            totalSlots += slots;

            const countBookedToday = countBookedSlotsForUnit(item, today);
            totalTersediaToday += Math.max(0, slots - countBookedToday);
        });

        document.getElementById('statJumlahUnit').textContent = totalSlots;
        document.getElementById('statTersedia').textContent   = totalTersediaToday;

        renderPagination();
    };

    // ── Pagination ─────────────────────────────────────────────
    function renderPagination() {
        const total      = filteredData.length;
        const totalPages = Math.ceil(total / PER_PAGE);
        const wrap       = document.getElementById('paginationWrapper');
        const el         = document.getElementById('paginationControls');
        const kWrap      = document.getElementById('btnKembaliWrap');
        const nWrap      = document.getElementById('btnNextWrap');

        if (total <= PER_PAGE) { wrap.classList.add('hidden'); return; }
        wrap.classList.remove('hidden');

        kWrap.innerHTML = currentPage === 1
            ? '<div class="w-[90px]"></div>'
            : `<button type="button" data-unit-nav="${currentPage - 1}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition shadow">Kembali</button>`;

        let nums = `<button type="button" data-unit-nav="${currentPage - 1}" class="px-2 py-1 text-stone-500 hover:text-stone-800 transition text-lg ${currentPage===1?'opacity-30':''}" ${currentPage===1?'disabled':''}>‹</button>`;
        for (let i = 1; i <= totalPages; i++) {
            nums += `<button type="button" data-unit-nav="${i}" class="w-8 h-8 rounded-lg text-sm font-bold transition ${i===currentPage?'bg-[#3a523a] text-white shadow':'text-stone-700 hover:bg-amber-100'}">${i}</button>`;
        }
        nums += `<button type="button" data-unit-nav="${currentPage + 1}" class="px-2 py-1 text-stone-500 hover:text-stone-800 transition text-lg ${currentPage===totalPages?'opacity-30':''}" ${currentPage===totalPages?'disabled':''}>›</button>`;
        el.innerHTML = nums;

        nWrap.innerHTML = currentPage === totalPages
            ? '<div class="w-[100px]"></div>'
            : `<button type="button" data-unit-nav="${currentPage + 1}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition shadow">Selanjutnya</button>`;
    }

    window.toggleBookings = function(id) {
        const div = document.getElementById('hidden-bookings-' + id);
        const btn = document.getElementById('btn-toggle-' + id);
        if (!div || !btn) return;
        
        if (div.classList.contains('hidden')) {
            div.classList.remove('hidden');
            div.classList.add('flex');
            btn.innerHTML = '<iconify-icon icon="lucide:chevron-up"></iconify-icon> Sembunyikan';
        } else {
            div.classList.add('hidden');
            div.classList.remove('flex');
            btn.innerHTML = '<iconify-icon icon="lucide:chevron-down"></iconify-icon> Tampilkan lainnya';
        }
    };

    window.unitNav = function(page) {
        const totalPages = Math.ceil(filteredData.length / PER_PAGE);
        if (page < 1 || page > totalPages) return;
        currentPage = page;
        window.location.hash = 'page=' + currentPage;
        renderUnitTable();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    // ── Filter + Search ────────────────────────────────────────
    window.applyFilter = function(keepPage) {
        const search = document.getElementById('searchInput').value.toLowerCase();
        const jenis  = document.getElementById('filterJenisAdmin').value;

        filteredData = AKOMODASI_DATA.filter(d => {
            const textToSearch = [
                d.judul,
                d.jenis,
                d.kasur,
                Array.isArray(d.fasilitas) ? d.fasilitas.join(' ') : d.fasilitas,
                Array.isArray(d.makanan) ? d.makanan.join(' ') : d.makanan,
                Array.isArray(d.catatan) ? d.catatan.join(' ') : d.catatan,
                d.harga_weekday,
                d.harga_weekend,
                d.harga_highseason,
                d.max_orang + ' orang',
                d.max_orang + ' pax',
                d.slot + ' kamar',
                d.slot + ' tenda'
            ].join(' ').toLowerCase();
            
            const matchSearch = textToSearch.includes(search);
            const matchJenis  = !jenis || d.jenis === jenis;
            return matchSearch && matchJenis;
        });

        // Sort
        switch(sortMode) {
            case 'terbaru':
                filteredData.sort((a, b) => b.id - a.id);
                break;
            case 'nama-az':
                filteredData.sort((a, b) => a.judul.localeCompare(b.judul));
                break;
            case 'nama-za':
                filteredData.sort((a, b) => b.judul.localeCompare(a.judul));
                break;
            case 'harga-asc':
                filteredData.sort((a, b) => a.harga_weekday - b.harga_weekday);
                break;
            case 'harga-desc':
                filteredData.sort((a, b) => b.harga_weekday - a.harga_weekday);
                break;
        }

        if (!keepPage) currentPage = 1;
        renderUnitTable();
    };

    // ── Sort dropdown ──────────────────────────────────────────
    document.getElementById('sortSelect').addEventListener('change', function() {
        sortMode = this.value;
        sessionStorage.setItem('adminSortMode', sortMode);
        applyFilter();
    });

    document.getElementById('searchInput').addEventListener('input', applyFilter);
    document.getElementById('filterJenisAdmin').addEventListener('change', function() {
        sessionStorage.setItem('adminFilterJenis', this.value);
        applyFilter();
    });

    // ── Lightbox ───────────────────────────────────────────────
    let lbImages = [], lbIdx = 0;
    window.openLightbox = function(id) {
        const item = AKOMODASI_DATA.find(d => d.id === id);
        const images = Array.isArray(item.gambar) ? item.gambar : (item.gambar ? [item.gambar] : []);
        lbImages = images.map(g => formatImgUrl(g));
        if (lbImages.length === 0) lbImages = ['/images/akomodasi/cabin1/a.webp'];
        lbIdx = 0; showLbImg();
        const lb = document.getElementById('lightbox');
        lb.classList.remove('hidden'); lb.classList.add('flex');
    };
    window.closeLightbox = function(e) {
        if (e && e.target !== document.getElementById('lightbox')) return;
        const lb = document.getElementById('lightbox');
        lb.classList.add('hidden'); lb.classList.remove('flex');
    };
    window.lbPrev = function() { if(lbIdx>0){lbIdx--; showLbImg();} };
    window.lbNext = function() { if(lbIdx<lbImages.length-1){lbIdx++; showLbImg();} };
    function showLbImg() { 
        document.getElementById('lbImg').src = lbImages[lbIdx]; 
        document.getElementById('lbBtnPrev').style.display=lbIdx===0?'none':'';
        document.getElementById('lbBtnNext').style.display=lbIdx>=lbImages.length-1?'none':'';
    }

    // ── Modern Dropdown Initialization ─────────────────────────
    if (window.LandeuhSelect) {
        window.LandeuhSelect.initAll();
    }

    // ── Init ───────────────────────────────────────────────────
    // Restore dropdown states via sessionStorage
    const savedFilter = sessionStorage.getItem('adminFilterJenis');
    if (savedFilter !== null) {
        window.LandeuhSelect?.setValue('filterJenisAdmin', savedFilter);
    }

    if (sortMode) {
        window.LandeuhSelect?.setValue('sortSelect', sortMode);
    }

    // ── Calendar Tracking Modal ──────────────────────────────────
    let kalenderFp = null;

    window.openKalenderModal = function(id) {
        const item = AKOMODASI_DATA.find(d => d.id === id);
        if (!item) return;

        // Destroy previous instance
        if (kalenderFp) {
            kalenderFp.destroy();
            kalenderFp = null;
        }
        document.getElementById('kalenderInline').innerHTML = '';

        // Helper: check if a date is fully booked for this accommodation
        function getBookingStatusForDate(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const r = String(dateObj.getDate()).padStart(2, '0');
            const dStr = `${y}-${m}-${r}`;

            let isHoliday = false;
            const globalLibur = (DATE_SETTINGS || []).filter(d => d.type === 'libur_landeuh');
            for (let gl of globalLibur) {
                if (gl.dates) {
                    const datesArr = typeof gl.dates === 'string' ? gl.dates.split(',').map(d => d.trim()) : (Array.isArray(gl.dates) ? gl.dates : []);
                    if (datesArr.includes(dStr)) { isHoliday = true; break; }
                }
            }
            if (!isHoliday) {
                const specificBlocked = item.blocked_dates || [];
                for (let sb of specificBlocked) {
                    if (sb.dates) {
                        const datesArr = typeof sb.dates === 'string' ? sb.dates.split(',').map(d => d.trim()) : (Array.isArray(sb.dates) ? sb.dates : []);
                        if (datesArr.includes(dStr)) { isHoliday = true; break; }
                    }
                }
            }
            if (isHoliday) {
                return { booked: true, corporate: false, holiday: true };
            }

            const uniqueUnitBookings = dedupeBookingsById(item.bookings || []);
            if (uniqueUnitBookings.length === 0) return { booked: false, corporate: false, holiday: false };

            const totalSlots = parseInt(item.slot || 1);
            let count = 0;
            let hasCorporate = false;
            uniqueUnitBookings.forEach(b => {
                if (bookingCoversDate(b, dateObj)) {
                    if (b.is_corporate) {
                        hasCorporate = true;
                        count = totalSlots;
                    } else {
                        count++;
                    }
                }
            });
            return {
                booked: hasCorporate || count >= totalSlots,
                corporate: hasCorporate,
                holiday: false
            };
        }

        // Create inline flatpickr (read-only, no onChange to avoid lag)
        kalenderFp = flatpickr(document.getElementById('kalenderInline'), {
            inline: true,
            showMonths: window.innerWidth > 500 ? 2 : 1,
            locale: 'id',
            minDate: 'today',
            clickOpens: false,
            disable: [
                function(date) {
                    return getBookingStatusForDate(date).booked;
                }
            ],
            onDayCreate: function(dObj, dStr, fp, dayElem) {
                const todayLocal = new Date();
                todayLocal.setHours(0, 0, 0, 0);
                if (dayElem.dateObj >= todayLocal) {
                    const status = getBookingStatusForDate(dayElem.dateObj);
                    if (status.booked) {
                        dayElem.classList.add('booked-date');
                        if (status.holiday) {
                            dayElem.classList.add('holiday-booked-date');
                        } else if (status.corporate) {
                            dayElem.classList.add('corporate-booked-date');
                        }
                    }
                }
            },
            onChange: function(selectedDates, dateStr, instance) {
                if (selectedDates.length > 0) {
                    instance.clear();
                }
            },
            onReady: function(selectedDates, dateStr, instance) {
                // Clone template legend dan masukkan ke dalam box putih kalender
                const template = document.getElementById('kalenderLegendTemplate');
                if (template) {
                    const clone = template.content.cloneNode(true);
                    instance.calendarContainer.appendChild(clone);
                }
            }
        });

        // Force jump to current month
        kalenderFp.jumpToDate(new Date());

        // Open modal
        const modal = document.getElementById('modalKalender');
        const box = document.getElementById('kalenderInline');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        modal.classList.add('opacity-100');
        if(box) {
            box.classList.remove('scale-90');
            box.classList.add('scale-100');
        }
    };

    window.closeKalenderModal = function() {
        const modal = document.getElementById('modalKalender');
        const box = document.getElementById('kalenderInline');
        modal.classList.add('opacity-0', 'pointer-events-none');
        modal.classList.remove('opacity-100');
        if(box) {
            box.classList.add('scale-90');
            box.classList.remove('scale-100');
        }
    };

    document.getElementById('modalKalender')?.addEventListener('click', function(e) {
        if (e.target === this) closeKalenderModal();
    });

    // ── Blocked/Libur Kamar Logic ──────────────────────────────
    let liburKamarFp = null;
    let pendingLiburKamarCallback = null;
    window.currentLiburKamarDates = null;
    window.currentLiburKamarAccomIds = null;

    window.checkIsCurrentlyLibur = function(item) {
        const today = parseToLocalDate(new Date());
        const y = today.getFullYear();
        const m = String(today.getMonth() + 1).padStart(2, '0');
        const r = String(today.getDate()).padStart(2, '0');
        const todayStr = `${y}-${m}-${r}`;

        const globalLibur = (DATE_SETTINGS || []).filter(d => d.type === 'libur_landeuh');
        for (let gl of globalLibur) {
            if (gl.dates) {
                const datesArr = typeof gl.dates === 'string' ? gl.dates.split(',').map(d => d.trim()) : (Array.isArray(gl.dates) ? gl.dates : []);
                if (datesArr.includes(todayStr)) return true;
            }
        }

        const specificBlocked = item.blocked_dates || [];
        for (let sb of specificBlocked) {
            if (sb.dates) {
                const datesArr = typeof sb.dates === 'string' ? sb.dates.split(',').map(d => d.trim()) : (Array.isArray(sb.dates) ? sb.dates : []);
                if (datesArr.includes(todayStr)) return true;
            }
        }

        return false;
    };

    window.hasBlockedPeriods = function(item) {
        const globalLibur = (DATE_SETTINGS || []).filter(d => d.type === 'libur_landeuh');
        const specificLibur = item.blocked_dates || [];
        return globalLibur.length > 0 || specificLibur.length > 0;
    };

    window.openModalListLibur = function(id) {
        const item = AKOMODASI_DATA.find(d => d.id === id);
        if (!item) return;
        const html = renderBlockedPeriodsHtml(item);
        document.getElementById('modalListLiburTitle').innerText = `Tanggal Libur/Blokir: ${item.judul}`;
        document.getElementById('modalListLiburContent').innerHTML = html || '<p class="text-sm text-stone-500">Tidak ada jadwal libur/blokir.</p>';
        document.getElementById('modalListLibur').classList.remove('hidden');
    };

    window.closeModalListLibur = function() {
        document.getElementById('modalListLibur').classList.add('hidden');
    };

    window.renderBlockedPeriodsHtml = function(item) {
        const globalLibur = (DATE_SETTINGS || []).filter(d => d.type === 'libur_landeuh');
        const specificLibur = item.blocked_dates || [];

        const allLibur = [];
        globalLibur.forEach(gl => {
            let datesVal = '';
            if (typeof gl.dates === 'string') {
                datesVal = gl.dates;
            } else if (Array.isArray(gl.dates)) {
                datesVal = gl.dates.join(', ');
            }
            allLibur.push({
                id: gl.id,
                name: gl.name || 'Libur Landeuh (Global)',
                dates: datesVal,
                is_global: true
            });
        });
        specificLibur.forEach(sl => {
            let datesVal = '';
            if (typeof sl.dates === 'string') {
                datesVal = sl.dates;
            } else if (Array.isArray(sl.dates)) {
                datesVal = sl.dates.join(', ');
            }
            allLibur.push({
                id: sl.id,
                name: sl.name,
                dates: datesVal,
                is_from_package: sl.is_from_package || false,
                package_id: sl.package_id
            });
        });

        if (allLibur.length === 0) return '';

        const groups = {};
        allLibur.forEach(lib => {
            if (!lib.dates) return;
            const datesStr = typeof lib.dates === 'string' ? lib.dates : (Array.isArray(lib.dates) ? lib.dates.join(', ') : '');
            const dateList = datesStr.split(',').map(d => d.trim()).filter(Boolean).sort();
            if (dateList.length === 0) return;
            
            let rangeLabel = formatHolidayDates(datesStr);

            // Group under each unique month-year present in dateList
            const monthKeys = new Set();
            dateList.forEach(dStr => {
                const parsed = parseToLocalDate(dStr);
                const k = `${parsed.getFullYear()}-${String(parsed.getMonth()).padStart(2, '0')}`;
                monthKeys.add(k);
            });

            monthKeys.forEach(key => {
                const [yearStr, monthStr] = key.split('-');
                const y = parseInt(yearStr, 10);
                const m = parseInt(monthStr, 10);
                
                if (!groups[key]) {
                    groups[key] = {
                        month: m,
                        year: y,
                        items: []
                    };
                }

                groups[key].items.push({
                    ...lib,
                    rangeLabel: rangeLabel,
                    firstDateObj: parseToLocalDate(dateList[0])
                });
            });
        });

        function formatDateStr(dateStr) {
            const p = dateStr.split('-');
            return p.length === 3 ? `${p[2]}-${p[1]}-${p[0]}` : dateStr;
        }

        function formatHolidayDates(datesString) {
            if (!datesString) return '';
            const monthIdNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
            
            let dates = datesString.split(',').map(s => s.trim()).filter(s => s);
            let parsedDates = [];
            
            dates.forEach(dStr => {
                let parts = dStr.split('-');
                if (parts.length === 3) {
                    let y = parseInt(parts[0], 10);
                    let m = parseInt(parts[1], 10);
                    let d = parseInt(parts[2], 10);
                    if (!isNaN(y) && !isNaN(m) && !isNaN(d)) {
                        parsedDates.push({ y: y, m: m, d: d, time: new Date(y, m-1, d).getTime() });
                    }
                }
            });
            
            if (parsedDates.length === 0) return datesString;
            
            parsedDates.sort((a, b) => a.time - b.time);
            
            let groups = [];
            parsedDates.forEach(pd => {
                let key = `${pd.y}-${pd.m}`;
                let g = groups.find(x => x.key === key);
                if (!g) {
                    g = { key: key, y: pd.y, m: pd.m, days: [] };
                    groups.push(g);
                }
                if (!g.days.includes(pd.d)) {
                    g.days.push(pd.d);
                }
            });
            
            let groupStrings = [];
            groups.forEach(g => {
                g.days.sort((a, b) => a - b);
                let ranges = [];
                let start = g.days[0];
                let end = g.days[0];
                
                for (let i = 1; i < g.days.length; i++) {
                    if (g.days[i] === end + 1) {
                        end = g.days[i];
                    } else {
                        ranges.push(start === end ? `${start}` : `${start}-${end}`);
                        start = g.days[i];
                        end = g.days[i];
                    }
                }
                ranges.push(start === end ? `${start}` : `${start}-${end}`);
                
                let monthName = monthIdNames[g.m - 1];
                groupStrings.push(`${ranges.join(', ')} ${monthName} ${g.y}`);
            });
            
            return groupStrings.join(' dan ');
        }

        const MONTH_COLORS = [
            { name: 'Januari',   bg: '#FFE0E0', text: '#CC3333', border: '#FFBBBB' },
            { name: 'Februari',  bg: '#DDEAFF', text: '#335599', border: '#B8D0FF' },
            { name: 'Maret',     bg: '#DDFCE0', text: '#1E8C30', border: '#B0E8B8' },
            { name: 'April',     bg: '#FFF6DD', text: '#BB7711', border: '#FFE8AA' },
            { name: 'Mei',       bg: '#E6FFDD', text: '#3D9900', border: '#C0F0A0' },
            { name: 'Juni',      bg: '#EEDDFF', text: '#7733BB', border: '#DDBBFF' },
            { name: 'Juli',      bg: '#DDF0FF', text: '#2266AA', border: '#AADDFF' },
            { name: 'Agustus',   bg: '#FFE5EE', text: '#CC2266', border: '#FFBBCC' },
            { name: 'September', bg: '#FFF0DD', text: '#CC6600', border: '#FFDDAA' },
            { name: 'Oktober',   bg: '#FCFCE0', text: '#7A7A00', border: '#EEE8A0' },
            { name: 'November',  bg: '#FFDDF5', text: '#BB2288', border: '#FFBBDD' },
            { name: 'Desember',  bg: '#DEE0FF', text: '#4444CC', border: '#C0C8FF' },
        ];
        const MONTH_SHORT = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];

        const accordionsHtml = Object.keys(groups).sort().map(key => {
            const g = groups[key];
            const c = MONTH_COLORS[g.month];
            const monthLabel = `${MONTH_SHORT[g.month]} ${g.year}`;
            
            // Collapsed (hidden) by default!
            const isOpen = false;

            const itemsHtml = g.items.map(lib => {
                let deleteBtn = '';
                if (lib.is_global) {
                    return `
                        <div class="flex items-center justify-between gap-2 p-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-semibold w-full">
                            <span>🌍 Libur Global: <strong>${lib.name}</strong> (${lib.rangeLabel})</span>
                        </div>
                    `;
                } else if (lib.is_from_package) {
                    return `
                        <div class="flex items-center justify-between gap-2 p-2 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-700 text-[10px] font-semibold w-full">
                            <span>📦 ${lib.name} (${lib.rangeLabel})</span>
                            <span class="text-[9px] bg-indigo-100 px-1 py-0.5 rounded text-indigo-800">Dari Paket</span>
                        </div>
                    `;
                } else {
                    deleteBtn = `
                        <button type="button" data-unit-del-libur="${item.id}" data-lib-id="${lib.id}" 
                                class="w-6 h-6 rounded-lg bg-red-100 hover:bg-red-200 text-red-600 flex items-center justify-center transition shrink-0">
                            <iconify-icon icon="lucide:trash" class="text-xs"></iconify-icon>
                        </button>
                    `;
                    return `
                        <div class="flex items-center justify-between gap-2 p-2 rounded-xl bg-red-50 border border-red-150 text-red-700 text-[10px] font-semibold w-full">
                            <span>🚫 Libur Unit: <strong>${lib.name}</strong> (${lib.rangeLabel})</span>
                            ${deleteBtn}
                        </div>
                    `;
                }
            }).join('');

            return `
            <div class="border border-stone-200/60 rounded-xl overflow-hidden bg-white/40 shadow-sm mt-1.5">
                <div class="px-3 py-2 bg-stone-50/80 cursor-pointer flex justify-between items-center hover:bg-stone-100 transition" data-unit-accordion="1">
                    <div class="flex items-center gap-2">
                        <span class="month-pill-${g.month} inline-flex items-center gap-1 px-2 py-1 rounded-md text-[9px] font-bold tracking-wide whitespace-nowrap shadow-sm">
                            <iconify-icon icon="lucide:calendar-clock" class="text-[10px]"></iconify-icon>${monthLabel}
                        </span>
                        <span class="text-[11px] font-bold text-red-600">${g.items.length} libur/blokir</span>
                    </div>
                    <iconify-icon icon="lucide:chevron-down" class="chevron text-stone-400 transition-transform duration-200 ${isOpen ? 'rotate-180' : ''}"></iconify-icon>
                </div>
                <div class="${isOpen ? '' : 'hidden'} border-t border-stone-100 p-2 flex flex-col gap-1.5">
                    ${itemsHtml}
                </div>
            </div>`;
        }).join('');

        return `<div class="flex flex-col gap-1 mt-1">${accordionsHtml}</div>`;
    };

    window.openModalLiburkanKamar = function() {
        const checkboxes = document.getElementById('liburKamarCheckboxes');
        checkboxes.innerHTML = AKOMODASI_DATA.map(accom => `
            <label class="flex items-center gap-2 cursor-pointer text-stone-700 hover:text-[#3a523a] text-xs font-semibold py-1 px-1 rounded-lg">
                <input type="checkbox" name="libur_accom_ids[]" value="${accom.id}" class="rounded border-stone-300 text-red-600 focus:ring-red-500 w-4 h-4 cursor-pointer shrink-0">
                <span>${accom.judul}</span>
            </label>
        `).join('');

        const formWrap = document.getElementById('liburKamarFormWrap');
        const btnCal = document.getElementById('btnOpenKalenderLibur');
        const datesInput = document.getElementById('liburKamar_dates');
        const btnSave = document.getElementById('btnSaveLiburKamar');
        const btnSaveCleared = document.getElementById('btnSaveAfterLiburKamarConflictsCleared');

        document.getElementById('liburKamar_name').value = '';
        btnSave.disabled = false;
        btnSave.innerHTML = '<iconify-icon icon="lucide:check" class="text-base" aria-hidden="true"></iconify-icon> Terapkan Libur';
        btnSaveCleared.disabled = false;
        btnSaveCleared.innerHTML = 'Konflik Bersih, Simpan Libur';

        window.LandeuhHolidayModalHelper.renderDatePickerButton({
            buttonEl: btnCal,
            inputEl: datesInput,
            dateStr: '',
            emptyLabel: 'Pilih Tanggal Blokir',
            theme: 'red',
        });

        if (liburKamarFp) liburKamarFp.destroy();
        liburKamarFp = flatpickr("#btnOpenKalenderLibur", {
            mode: "multiple",
            minDate: "today",
            onOpen: function(selectedDates, dateStr, instance) {
                window.LandeuhHolidayModalHelper.repositionCalendar(instance, formWrap);
            },
            onChange: function(selectedDates, dateStr, instance) {
                window.LandeuhHolidayModalHelper.renderDatePickerButton({
                    buttonEl: btnCal,
                    inputEl: datesInput,
                    dateStr: dateStr,
                    emptyLabel: 'Pilih Tanggal Blokir',
                    theme: 'red',
                });
                window.LandeuhHolidayModalHelper.repositionCalendar(instance, formWrap);
            }
        });
        window._landeuhLiburKamarFp = liburKamarFp;
        window.LandeuhHolidayModalHelper.bindScrollableCalendar(formWrap, () => liburKamarFp);

        formWrap.classList.remove('hidden');
        formWrap.scrollTop = 0;
        document.getElementById('liburKamarConflictWrap').classList.add('hidden');
        btnSave.classList.remove('hidden');
        btnSaveCleared.classList.add('hidden');
        pendingLiburKamarCallback = null;

        document.getElementById('modalLiburkanKamar').classList.remove('hidden');
    };

    window.closeLiburKamarModal = function() {
        if (liburKamarFp) { liburKamarFp.close(); liburKamarFp.destroy(); liburKamarFp = null; }
        window._landeuhLiburKamarFp = null;
        document.getElementById('modalLiburkanKamar').classList.add('hidden');
        pendingLiburKamarCallback = null;
    };

    window.submitLiburKamar = function() {
        const checkedBoxes = document.querySelectorAll('input[name="libur_accom_ids[]"]:checked');
        const accommodationIds = Array.from(checkedBoxes).map(cb => parseInt(cb.value));
        const name = document.getElementById('liburKamar_name').value.trim();
        const dates = document.getElementById('liburKamar_dates').value.trim();

        const missingLibur = [];
        if (accommodationIds.length === 0) {
            missingLibur.push('Pilih minimal satu kamar yang ingin diliburkan');
        }
        if (!name) {
            missingLibur.push('Nama periode atau alasan libur wajib diisi');
        }
        if (!dates) {
            missingLibur.push('Tanggal libur belum dipilih');
        }
        if (missingLibur.length > 0) {
            const focusId = accommodationIds.length === 0
                ? null
                : (!name ? 'liburKamar_name' : 'btnOpenKalenderLibur');
            showAdminAlertModal({
                type: 'warning',
                title: 'Informasi Belum Lengkap',
                message: 'Mohon lengkapi data berikut sebelum menerapkan tanggal libur:',
                items: missingLibur,
                buttonText: 'Lengkapi Sekarang',
                focusTarget: focusId
            });
            return;
        }

        const proceedSave = () => {
            const btn = document.getElementById('btnSaveLiburKamar');
            const btnCleared = document.getElementById('btnSaveAfterLiburKamarConflictsCleared');
            btn.disabled = true;
            btn.innerHTML = '<iconify-icon icon="lucide:loader-2" class="animate-spin"></iconify-icon> Memproses...';
            if (btnCleared) {
                btnCleared.disabled = true;
                btnCleared.innerHTML = '<iconify-icon icon="lucide:loader-2" class="animate-spin"></iconify-icon> Menyimpan...';
            }

            fetch('/admin/unit/blocked-dates', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    action: 'create',
                    accommodation_ids: accommodationIds,
                    name: name,
                    dates: dates
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    showAdminAlertModal({
                        type: 'error',
                        title: 'Gagal Menyimpan Jadwal Libur',
                        message: data.message || 'Terjadi kesalahan saat menyimpan data.'
                    });
                    btn.disabled = false;
                    btn.innerHTML = '<iconify-icon icon="lucide:check"></iconify-icon> Terapkan Libur';
                    if (btnCleared) {
                        btnCleared.disabled = false;
                        btnCleared.innerHTML = 'Konflik Bersih, Simpan Libur';
                    }
                }
            })
            .catch(err => {
                console.error(err);
                showAdminAlertModal({
                    type: 'error',
                    title: 'Terjadi Kesalahan Jaringan',
                    message: 'Tidak dapat terhubung ke server. Silakan coba lagi.'
                });
                btn.disabled = false;
                btn.innerHTML = '<iconify-icon icon="lucide:check"></iconify-icon> Terapkan Libur';
                if (btnCleared) {
                    btnCleared.disabled = false;
                    btnCleared.innerHTML = 'Konflik Bersih, Simpan Libur';
                }
            });
        };

        if (pendingLiburKamarCallback) {
            proceedSave();
            return;
        }

        fetch('/admin/tanggal/check-conflicts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                dates: dates,
                accommodation_ids: accommodationIds
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.conflicts && data.conflicts.length > 0) {
                showLiburKamarConflict(data.conflicts, dates, accommodationIds, proceedSave);
            } else {
                proceedSave();
            }
        })
        .catch(err => {
            console.error(err);
            showAdminAlertModal({
                type: 'error',
                title: 'Gagal Memeriksa Konflik',
                message: 'Gagal memeriksa konflik pesanan. Silakan coba lagi.'
            });
        });
    };

    function showLiburKamarConflict(conflicts, datesStr, accommodationIds, onClearCallback) {
        pendingLiburKamarCallback = onClearCallback;
        window.currentLiburKamarDates = datesStr;
        window.currentLiburKamarAccomIds = accommodationIds;

        renderLiburKamarConflictsList(conflicts);

        document.getElementById('liburKamarFormWrap').classList.add('hidden');
        document.getElementById('liburKamarConflictWrap').classList.remove('hidden');
        document.getElementById('btnSaveLiburKamar').classList.add('hidden');
        document.getElementById('btnSaveAfterLiburKamarConflictsCleared').classList.remove('hidden');
        document.getElementById('btnSaveAfterLiburKamarConflictsCleared').disabled = true;
    }

    function renderLiburKamarConflictsList(conflicts) {
        const container = document.getElementById('liburKamarConflictList');
        const saveBtn = document.getElementById('btnSaveAfterLiburKamarConflictsCleared');

        if (conflicts.length === 0) {
            container.innerHTML = `
                <div class="text-center py-4 text-green-600 bg-green-50 rounded-xl border border-green-200">
                    <iconify-icon icon="lucide:check-circle" class="text-2xl mb-1"></iconify-icon>
                    <p class="text-xs font-bold">Semua konflik telah terselesaikan!</p>
                </div>
            `;
            saveBtn.disabled = false;
            saveBtn.className = 'px-8 py-2.5 rounded-full text-sm font-bold text-white bg-green-600 hover:bg-green-700 transition-all shadow-md active:scale-95 cursor-pointer';
            return;
        }

        saveBtn.disabled = true;
        saveBtn.className = 'px-8 py-2.5 rounded-full text-sm font-bold text-stone-400 bg-stone-100 cursor-not-allowed';

        container.innerHTML = conflicts.map(p => window.LandeuhReschedulePicker.buildAdminConflictCardHtml(p, {
            prefix: 'unit',
            pendingBlockedDates: window.currentLiburKamarDates,
            waReason: 'kamar tersebut sedang dalam perawatan/diliburkan',
            onRefresh: recheckLiburKamarConflicts,
            onAlert: (type, title, message) => showAdminAlertModal({ type, title, message }),
        })).join('');
    }

    function recheckLiburKamarConflicts() {
        const dates = window.currentLiburKamarDates;
        const accommodationIds = window.currentLiburKamarAccomIds;

        fetch('/admin/tanggal/check-conflicts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                dates: dates,
                accommodation_ids: accommodationIds
            })
        })
        .then(res => res.json())
        .then(data => {
            renderLiburKamarConflictsList(data.conflicts);
        })
        .catch(err => {
            console.error(err);
            showAdminAlertModal({
                type: 'error',
                title: 'Gagal Menyegarkan Bentrokan',
                message: 'Gagal menyegarkan daftar bentrokan pesanan.'
            });
        });
    }

    window.deleteBlockedPeriod = async function(accommodationId, blockId) {
        const confirmed = await window.showAdminConfirmModal?.({
            type: 'warning',
            title: 'Buka Kembali Kamar?',
            message: 'Kamar pada periode libur ini akan dibuka kembali agar bisa dipesan tamu.',
            confirmText: 'Ya, Buka Kembali',
            cancelText: 'Batal'
        });
        if (!confirmed) return;

        fetch('/admin/unit/blocked-dates', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                action: 'delete',
                accommodation_id: accommodationId,
                block_id: blockId
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                showAdminAlertModal({
                    type: 'error',
                    title: 'Gagal Menghapus Jadwal Libur',
                    message: data.message || 'Terjadi kesalahan saat menghapus jadwal libur.'
                });
            }
        })
        .catch(err => {
            console.error(err);
            showAdminAlertModal({
                type: 'error',
                title: 'Terjadi Kesalahan Jaringan',
                message: 'Terjadi kesalahan jaringan. Silakan coba lagi.'
            });
        });
    };

    applyFilter(true); // keep initial hash page on load

    document.getElementById('btnOpenLiburkanKamar')?.addEventListener('click', () => window.openModalLiburkanKamar?.());
    document.getElementById('btnOpenTambahKamar')?.addEventListener('click', () => window.openModalTambah?.());
    window.UnitFormHelper?.bindDynamicListButtons('tambah');
    window.UnitFormHelper?.bindDynamicListButtons('edit');
    document.getElementById('btnCloseLiburKamarTop')?.addEventListener('click', () => window.closeLiburKamarModal?.());
    document.getElementById('btnCancelLiburKamar')?.addEventListener('click', () => window.closeLiburKamarModal?.());
    document.getElementById('btnSaveLiburKamar')?.addEventListener('click', () => window.submitLiburKamar?.());
    document.getElementById('btnSaveAfterLiburKamarConflictsCleared')?.addEventListener('click', () => window.submitLiburKamar?.());

    document.getElementById('modalListLibur')?.addEventListener('click', function(e) {
        if (e.target === this) window.closeModalListLibur?.();
    });
    document.getElementById('btnCloseListLibur')?.addEventListener('click', () => window.closeModalListLibur?.());
    document.getElementById('lightbox')?.addEventListener('click', (e) => window.closeLightbox?.(e));
    document.getElementById('btnCloseUnitLightbox')?.addEventListener('click', () => window.closeLightbox?.());
    document.getElementById('lbBtnPrev')?.addEventListener('click', () => window.lbPrev?.());
    document.getElementById('lbBtnNext')?.addEventListener('click', () => window.lbNext?.());

    document.addEventListener('click', function(e) {
        const dynDel = e.target.closest('[data-unit-dyn-del]');
        if (dynDel) {
            dynDel.closest('[data-unit-dyn-row]')?.remove();
            return;
        }
        const accHead = e.target.closest('[data-unit-accordion]');
        if (accHead) {
            accHead.nextElementSibling?.classList.toggle('hidden');
            accHead.querySelector('.chevron')?.classList.toggle('rotate-180');
            return;
        }
        const lbTarget = e.target.closest('[data-unit-lightbox]');
        if (lbTarget) {
            window.openLightbox?.(Number(lbTarget.getAttribute('data-unit-lightbox')));
            return;
        }
        const liburBtn = e.target.closest('[data-unit-libur-list]');
        if (liburBtn) {
            window.openModalListLibur?.(Number(liburBtn.getAttribute('data-unit-libur-list')));
            return;
        }
        const colBtn = e.target.closest('[data-unit-collapse]');
        if (colBtn) {
            window.toggleCollapseUnit?.(Number(colBtn.getAttribute('data-unit-collapse')));
            return;
        }
        const kalBtn = e.target.closest('[data-unit-kalender]');
        if (kalBtn) {
            window.openKalenderModal?.(Number(kalBtn.getAttribute('data-unit-kalender')));
            return;
        }
        const editBtn = e.target.closest('[data-unit-edit]');
        if (editBtn) {
            window.openModalEdit?.(Number(editBtn.getAttribute('data-unit-edit')));
            return;
        }
        const delBtn = e.target.closest('[data-unit-delete]');
        if (delBtn) {
            const id = Number(delBtn.getAttribute('data-unit-delete'));
            const item = AKOMODASI_DATA.find(x => x.id === id);
            window.openDeleteModal?.(id, item ? item.judul : '');
            return;
        }
        const navBtn = e.target.closest('[data-unit-nav]');
        if (navBtn && !navBtn.disabled) {
            window.unitNav?.(Number(navBtn.getAttribute('data-unit-nav')));
            return;
        }
        const delLiburBtn = e.target.closest('[data-unit-del-libur]');
        if (delLiburBtn) {
            window.deleteBlockedPeriod?.(
                Number(delLiburBtn.getAttribute('data-unit-del-libur')),
                delLiburBtn.getAttribute('data-lib-id') || ''
            );
        }
    });
})();
</script>

{{-- MODAL LIST LIBUR --}}
<div id="modalListLibur" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm p-3 sm:p-4 hidden" role="dialog" aria-modal="true" aria-labelledby="modalListLiburTitle">
    <div class="relative w-full max-w-lg bg-[#fdf6e3] rounded-2xl sm:rounded-3xl shadow-2xl border border-amber-200/60 overflow-hidden animate-[modalIn_0.25s_ease-out_forwards] max-h-[92dvh] flex flex-col unit-modal-serif">
        <div class="h-1.5 w-full shrink-0 bg-gradient-to-r from-red-400 via-rose-500 to-red-600"></div>
        <div class="shrink-0 flex items-center justify-between gap-3 px-5 sm:px-6 pt-5 pb-3 border-b border-amber-200/50">
            <h2 class="text-lg font-bold text-stone-900 tracking-tight" id="modalListLiburTitle">Tanggal Libur/Blokir</h2>
            <button type="button" id="btnCloseListLibur" aria-label="Tutup daftar tanggal libur" class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-stone-600 hover:bg-stone-200/70 hover:text-stone-900 transition shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="flex-1 min-h-0 px-5 sm:px-6 pt-3 pb-6 overflow-y-auto custom-scrollbar font-sans" id="modalListLiburContent">
            <!-- Content injected here -->
        </div>
    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox" class="fixed inset-0 z-[200] bg-black/80 hidden items-center justify-center">
    <button type="button" id="btnCloseUnitLightbox" class="absolute top-4 right-4 text-white text-3xl font-bold z-10 hover:text-gray-300 transition">&times;</button>
    <button type="button" id="lbBtnPrev" class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-4xl font-bold z-10 hover:text-gray-300 transition">‹</button>
    <button type="button" id="lbBtnNext" class="absolute right-4 top-1/2 -translate-y-1/2 text-white text-4xl font-bold z-10 hover:text-gray-300 transition">›</button>
    <img id="lbImg" src="" class="max-w-[90vw] max-h-[85vh] object-contain rounded-xl shadow-2xl" alt="">
</div>

@endpush
@endsection