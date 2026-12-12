@extends('layouts.admin')
@section('content')

@include('admin.corporate._modal-tambah')
@include('admin.corporate._modal-edit')
@include('admin.corporate._modal-delete')
@include('admin.corporate._modal-libur')
@include('admin.corporate._modal-confirm-save')

{{-- ── STAT CARDS ──────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 gap-3 sm:gap-4 mb-5 sm:mb-6">
    <div class="bg-[#fdf6e3]/80 backdrop-blur-sm rounded-2xl border border-amber-200/60 shadow-sm p-3.5 sm:p-5 flex items-center gap-3 sm:gap-4">
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#3a523a]/10 flex items-center justify-center shrink-0">
            <iconify-icon icon="lucide:briefcase" class="text-xl sm:text-2xl text-[#3a523a]"></iconify-icon>
        </div>
        <div class="min-w-0">
            <p class="text-[10px] sm:text-xs font-semibold text-stone-500 tracking-wider uppercase truncate">Jumlah Paket</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-stone-800 leading-tight" id="statJumlahPaket">{{ $packages->count() }}</p>
        </div>
    </div>
    <div class="bg-[#fdf6e3]/80 backdrop-blur-sm rounded-2xl border border-amber-200/60 shadow-sm p-3.5 sm:p-5 flex items-center gap-3 sm:gap-4">
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-amber-400/15 flex items-center justify-center shrink-0">
            <iconify-icon icon="lucide:layout-grid" class="text-xl sm:text-2xl text-amber-600"></iconify-icon>
        </div>
        <div class="min-w-0">
            <p class="text-[10px] sm:text-xs font-semibold text-stone-500 tracking-wider uppercase truncate">Total Unit Terkait</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-stone-800 leading-tight" id="statUnitTerkait">{{ $packages->sum('slot') }}</p>
        </div>
    </div>
</div>

{{-- ── TOOLBAR ─────────────────────────────────────────────────── --}}
<div class="flex flex-col lg:flex-row lg:items-center gap-2.5 lg:gap-3 mb-5">

    {{-- Search --}}
    <div class="relative w-full lg:w-72 xl:w-80">
        <span class="absolute inset-y-0 left-3.5 flex items-center text-stone-400 pointer-events-none">
            <iconify-icon icon="lucide:search" class="text-base"></iconify-icon>
        </span>
        <input type="text" id="corpSearchInput" placeholder="Cari paket corporate…"
            class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-stone-200 bg-white/90 text-stone-800 text-sm
                   placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition min-h-[42px]"/>
    </div>

    {{-- Filter Jenis & Sorting (50%:50% di mobile, sejajar dengan search) --}}
    <div class="grid grid-cols-2 gap-2.5 lg:flex lg:items-center lg:gap-3 w-full lg:w-auto">
        {{-- Filter Jenis Modern Dropdown --}}
        <div class="landeuh-select relative select-none w-full lg:w-[175px]" data-modern-select data-select-id="filterJenisCorpInput" data-menu-min-width="190">
            <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="Filter jenis paket corporate">
                <span class="flex items-center gap-2 min-w-0 flex-1">
                    <span class="landeuh-select-label truncate">Semua Jenis</span>
                </span>
                <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
            </button>
            <input type="hidden" id="filterJenisCorpInput" value="">
            <div class="landeuh-select-menu hidden" role="listbox">
                <button type="button" class="landeuh-select-option" data-value="">Semua Jenis</button>
                <button type="button" class="landeuh-select-option" data-value="Corporate Cabin">Corporate Cabin</button>
                <button type="button" class="landeuh-select-option" data-value="Corporate Glamping">Corporate Glamping</button>
            </div>
        </div>

        {{-- Sort Modern Dropdown --}}
        <div class="landeuh-select relative select-none w-full lg:w-[185px]" data-modern-select data-select-id="sortCorpSelect" data-menu-min-width="190">
            <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="Urutkan paket corporate">
                <span class="flex items-center gap-2 min-w-0 flex-1">
                    <iconify-icon icon="lucide:arrow-up-down" class="text-sm text-stone-400 shrink-0"></iconify-icon>
                    <span class="landeuh-select-label truncate">Nama A → Z</span>
                </span>
                <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
            </button>
            <input type="hidden" id="sortCorpSelect" value="nama-az">
            <div class="landeuh-select-menu hidden" role="listbox">
                <button type="button" class="landeuh-select-option" data-value="nama-az">Nama A → Z</button>
                <button type="button" class="landeuh-select-option" data-value="nama-za">Nama Z → A</button>
                <button type="button" class="landeuh-select-option" data-value="harga-asc">Harga Terendah</button>
                <button type="button" class="landeuh-select-option" data-value="harga-desc">Harga Tertinggi</button>
            </div>
        </div>
    </div>

    <div class="hidden lg:block lg:flex-1"></div>

    {{-- Action Buttons (50%:50% di mobile, sejajar dengan search) --}}
    <div class="grid grid-cols-2 gap-2.5 lg:flex lg:items-center lg:gap-2.5 w-full lg:w-auto">
        {{-- Liburkan Paket --}}
        <button type="button" id="btnOpenLiburkanPaket"
            class="w-full lg:w-auto flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 min-h-[42px] rounded-xl font-bold text-xs sm:text-sm text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 transition-all active:scale-[0.98] whitespace-nowrap shadow-sm cursor-pointer">
            <iconify-icon icon="lucide:calendar-off" class="text-sm sm:text-base text-red-500 shrink-0"></iconify-icon>
            <span>Liburkan Paket</span>
        </button>

        {{-- Tambah Paket --}}
        <button type="button" id="btnOpenTambahCorp"
            class="w-full lg:w-auto flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 min-h-[42px] rounded-xl font-bold text-xs sm:text-sm text-[#fdf6e3]
                   bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d]
                   hover:from-[#3d6b3d] hover:to-[#4a824a]
                   shadow-lg shadow-green-900/20 transition-all active:scale-[0.98] whitespace-nowrap cursor-pointer">
            <iconify-icon icon="lucide:plus" class="text-sm sm:text-base shrink-0"></iconify-icon>
            <span>Tambah Paket</span>
        </button>
    </div>
</div>

{{-- ── PACKAGE LIST ─────────────────────────────────────────────── --}}
<div id="corpList" class="flex flex-col gap-5 relative z-10"></div>

{{-- ── PAGINATION ──────────────────────────────────────────────── --}}
<div id="corpPaginationWrapper" class="flex items-center justify-between mt-8 mb-4 hidden">
    <div id="corpBtnKembaliWrap"></div>
    <div id="corpPaginationControls" class="flex items-center gap-1 flex-1 justify-center"></div>
    <div id="corpBtnNextWrap" class="min-w-[110px] text-right"></div>
</div>

{{-- ── TOAST ───────────────────────────────────────────────────── --}}
<div id="corpToast"
    class="fixed bottom-6 right-6 z-[200] flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl
           bg-[#1e2d1e] text-white text-sm font-medium opacity-0 pointer-events-none transition-all duration-300"
>
    <iconify-icon icon="lucide:check-circle" class="text-green-400 text-lg shrink-0" id="corpToastIcon"></iconify-icon>
    <span id="corpToastMsg">Berhasil!</span>
</div>

{{-- ── MODAL KALENDER TRACKING CORPORATE ────────────────────────── --}}
<div id="modalKalender" class="fixed inset-0 z-[9999] bg-black/30 flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
    <div id="kalenderInline" class="flex justify-center scale-90 transition-transform duration-300"></div>
</div>

{{-- Template Keterangan / Legend --}}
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

{{-- ── LIGHTBOX ─────────────────────────────────────────────────── --}}
<div id="lightbox" class="fixed inset-0 z-[200] bg-black/80 hidden items-center justify-center">
    <button type="button" id="btnCloseCorpLightbox" class="absolute top-4 right-4 text-white text-3xl font-bold z-10 hover:text-gray-300 transition">&times;</button>
    <button type="button" id="lbBtnPrev" class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-4xl font-bold z-10 hover:text-gray-300 transition">‹</button>
    <button type="button" id="lbBtnNext" class="absolute right-4 top-1/2 -translate-y-1/2 text-white text-4xl font-bold z-10 hover:text-gray-300 transition">›</button>
    <img id="lbImg" src="" class="max-w-[90vw] max-h-[85vh] object-contain rounded-xl shadow-2xl" alt="">
</div>

<style nonce="{{ $cspNonce ?? '' }}">
.corp-card {
    background: rgba(253,246,227,0.65);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.45);
    border-radius: 1rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    transition: transform 0.2s, box-shadow 0.2s;
    overflow: hidden;
}
.corp-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(0,0,0,0.1);
}
.corp-img-grid {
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
.corp-img-grid .img-main  { grid-column: span 3; overflow: hidden; position: relative; }
.corp-img-grid .img-thumb { overflow: hidden; position: relative; }
.corp-img-grid img {
    position: absolute; inset: 0; width: 100%; height: 100%;
    object-fit: cover; transition: transform 0.3s;
}
.corp-img-grid img:hover { transform: scale(1.06); }
.corp-img-grid .overlay-label {
    position: absolute; inset: 0;
    background: rgba(0,0,0,0.45);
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
.flatpickr-day.flatpickr-disabled.booked-date {
    background-color: #e5e7eb !important;
    border-color: transparent !important;
    color: #9ca3af !important;
    border-radius: 50% !important;
    text-decoration: line-through;
}
.flatpickr-day.flatpickr-disabled.corporate-booked-date {
    background-color: #e0e7ff !important;
    color: #4338ca !important;
}
.flatpickr-day.flatpickr-disabled.holiday-booked-date {
    background-color: #fee2e2 !important;
    color: #ef4444 !important;
}
#kalenderInline .flatpickr-calendar {
    box-shadow: none !important;
    border: 1px solid #e7e5e4 !important;
    border-radius: 0.75rem !important;
}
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
@media (max-width: 768px) {
    .corp-img-grid { width: 100%; min-width: unset; height: 210px; border-radius: 1rem 1rem 0 0; }
}
.dynamic-row-input {
    flex: 1; padding: 0.45rem 0.75rem;
    border: 1px solid #e7e5e4; border-radius: 0.6rem;
    background: rgba(255,255,255,0.85); font-size: 0.82rem;
    color: #1c1917; outline: none;
    transition: border-color 0.2s;
}
.dynamic-row-input:focus { border-color: #fbbf24; }
.dynamic-row-del {
    padding: 0.4rem; border-radius: 0.5rem;
    background: #fef2f2; border: none; cursor: pointer;
    color: #dc2626; transition: background 0.2s;
}
.dynamic-row-del:hover { background: #fee2e2; }
.corp-modal-serif { font-family: 'Georgia', serif; }
.corp-flip-x { transform: scaleX(-1); }
.corp-img-thumb-rel { position: relative; }
.corp-ico-sm { font-size: .85rem; }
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
const CORP_DATA   = @json($packages);
const ACCOM_DATA  = @json($accommodations);
const DATE_SETTINGS = @json($dateSettings ?? []);
const CSRF_TOKEN  = '{{ csrf_token() }}';

/* ── Jenis → Jenis Akomodasi mapping ──────────────────── */
const JENIS_MAP = {
    'Corporate Glamping': 'Glamping',
    'Corporate Cabin':    'Cabin',
};

/* ── Toast ────────────────────────────────────────────── */
function showCorpToast(msg, ok = true) {
    const t   = document.getElementById('corpToast');
    const m   = document.getElementById('corpToastMsg');
    const ico = document.getElementById('corpToastIcon');
    m.textContent = msg;
    ico.setAttribute('icon', ok ? 'lucide:check-circle' : 'lucide:alert-circle');
    ico.className = (ok ? 'text-green-400' : 'text-red-400') + ' text-lg shrink-0';
    t.style.opacity = '1';
    setTimeout(() => { t.style.opacity = '0'; }, 3000);
}

/* ── Format Rupiah ────────────────────────────────────── */
function fmt(n) { return 'IDR ' + Number(n).toLocaleString('id-ID'); }
function fmtRp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

/* ── Format Image URL ─────────────────────────────────── */
function formatImgUrl(url) {
    if (!url) return '';
    if (typeof url !== 'string') {
        try {
            if (Array.isArray(url) && url.length > 0) return formatImgUrl(url[0]);
            url = String(url);
        } catch(e) { return ''; }
    }
    url = url.replace(/\\/g, '').replace(/"/g, '').replace(/'/g, '').replace(/\[/g, '').replace(/\]/g, '');
    if (url.includes(',')) url = url.split(',')[0].trim();
    if (url.startsWith('http://') || url.startsWith('https://') || url.startsWith('data:')) return url;
    return url.startsWith('/') ? url : '/' + url;
}
window.formatImgUrl = formatImgUrl;

/* ── Date Parser strictly in Local Time ───────────────── */
function parseToLocalDate(dateInput) {
    if (!dateInput) return null;
    let str = "";
    if (typeof dateInput === 'string') {
        str = dateInput.split(/[T ]/)[0];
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

/* ── Mobile Collapse Toggle ───────────────────────────── */
window.toggleCollapseCorp = function(id) {
    const content = document.getElementById('collapse-content-' + id);
    const fade = document.getElementById('collapse-fade-' + id);
    const btn = document.getElementById('btn-collapse-' + id);
    if (!content || !btn) return;

    if (content.style.maxHeight === '2000px') {
        content.style.maxHeight = '';
        if (fade) fade.style.opacity = '1';
        btn.innerHTML = 'Lihat selengkapnya <iconify-icon icon="lucide:chevron-down"></iconify-icon>';
    } else {
        content.style.maxHeight = '2000px';
        if (fade) fade.style.opacity = '0';
        btn.innerHTML = 'Sembunyikan <iconify-icon icon="lucide:chevron-up"></iconify-icon>';
    }
};

/* ── Palette Bulan (Accordion) ────────────────────────── */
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

/* ── Render Single Card (Style ss2) ───────────────────── */
function renderCorpCard(item, no) {
    const today = parseToLocalDate(new Date());
    const uniqueBookings = dedupeBookingsById(item.bookings || []);

    // Check bookings today
    const activeCorpToday = uniqueBookings.filter(b => !b.is_regular && bookingCoversDate(b, today));
    const activeRegToday = uniqueBookings.filter(b => !!b.is_regular && bookingCoversDate(b, today));

    const totalUnits = parseInt(item.total_unit_slots || item.slot || (item.accommodation_ids ? item.accommodation_ids.length : 8));
    let countBookedToday = 0;
    if (activeCorpToday.length > 0) {
        countBookedToday = totalUnits;
    } else {
        countBookedToday = Math.min(totalUnits, activeRegToday.length);
    }
    const countTersediaToday = Math.max(0, totalUnits - countBookedToday);

    // Filter current & future bookings (masih memiliki malam aktif/mendatang)
    const currentAndFutureBookings = uniqueBookings.filter(b => bookingHasActiveOrFutureNight(b, today));

    // Accordion active bookings by month
    let bookedBadgesHtml = '';
    if (currentAndFutureBookings.length > 0) {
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
                
                if (b.is_regular) {
                    const displayStr = `${dateLabel} ▪ ${b.unit_name || 'Unit Reguler'} (${b.pemesan_nama || 'Tamu'})`;
                    return `<span class="month-chip-${g.month} inline-flex items-start gap-1.5 px-2.5 py-1.5 rounded-lg shadow-2xs text-[10px] font-semibold break-words leading-tight">
                        <iconify-icon icon="lucide:calendar-days" class="text-xs shrink-0 mt-0.5"></iconify-icon>
                        <span>${displayStr}</span>
                    </span>`;
                } else {
                    const labelPkg = b.is_other_corp ? b.other_corp_label : item.judul;
                    const cleanPkg = (labelPkg || '').replace(/^Paket\s+/i, '');
                    const displayStr = `${dateLabel} ▪ Corp. ${cleanPkg} (${b.pemesan_nama || 'Rombongan'})`;
                    return `<span class="inline-flex items-start gap-1.5 px-2.5 py-1.5 rounded-lg shadow-2xs text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 break-words leading-tight">
                        <iconify-icon icon="lucide:building-2" class="text-xs shrink-0 mt-0.5"></iconify-icon>
                        <span>${displayStr}</span>
                    </span>`;
                }
            }).join('');

            return `
            <div class="border border-stone-200/60 rounded-xl overflow-hidden bg-white/40 shadow-sm">
                <div class="px-3 py-2 bg-stone-50/80 cursor-pointer flex justify-between items-center hover:bg-stone-100 transition" data-corp-accordion="1">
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

    // Prepare 4 images for mosaic
    const rawImgs = Array.isArray(item.gambar) ? item.gambar : (item.gambar ? [item.gambar] : []);
    const imgList = rawImgs.map(g => formatImgUrl(g));
    const fallbackImg = item.jenis_akomodasi === 'Cabin' ? '/images/akomodasi/cabin7/a.webp' : '/images/carousel/a.webp';
    while (imgList.length < 4) {
        imgList.push(imgList[0] || fallbackImg);
    }

    // Units list summary
    const accIds = (Array.isArray(item.accommodation_ids) ? item.accommodation_ids : []).map(id => parseInt(id));
    const accUnits = ACCOM_DATA.filter(a => accIds.includes(parseInt(a.id)));
    const totalAccSlots = accUnits.reduce((sum, a) => sum + parseInt(a.slot || 1), 0);
    let accSummary = '';
    if (accUnits.length > 0) {
        if (item.jenis_akomodasi === 'Cabin' && accUnits.length === 8 && totalAccSlots === 8) {
            accSummary = `<span class="font-semibold text-stone-800">8 Unit</span> <span class="text-stone-500 text-[11px]">(Cabin 1 – Cabin 8)</span>`;
        } else if (item.jenis_akomodasi === 'Glamping' && accUnits.length === 2 && totalAccSlots === 13) {
            accSummary = `<span class="font-semibold text-stone-800">13 Unit</span> <span class="text-stone-500 text-[11px]">(Glamping VIP & Reguler)</span>`;
        } else {
            accSummary = `<span class="font-semibold text-stone-800">${totalAccSlots} Unit</span> <span class="text-stone-500 text-[11px]">(${accUnits.map(a => a.judul).join(', ')})</span>`;
        }
    } else {
        accSummary = `<span class="text-stone-400">—</span>`;
    }

    // Facilities format as clean icon checklist
    const fasList = Array.isArray(item.fasilitas) ? item.fasilitas : [];
    const fasHtml = fasList.length > 0 
        ? `<ul class="space-y-1.5">
            ${fasList.map(f => `
                <li class="flex items-start gap-1.5 text-xs text-stone-700 leading-snug">
                    <iconify-icon icon="lucide:check-circle-2" class="text-emerald-600 text-xs shrink-0 mt-0.5"></iconify-icon>
                    <span>${f}</span>
                </li>`).join('')}
           </ul>`
        : '<span class="text-stone-400">—</span>';

    // Makanan format
    const makList = Array.isArray(item.makanan) ? item.makanan : [];
    const makHtml = makList.length > 0 
        ? `<div class="flex items-start gap-1.5 text-xs text-stone-700 leading-snug">
            <iconify-icon icon="lucide:utensils" class="text-amber-700 text-xs shrink-0 mt-0.5"></iconify-icon>
            <span>${makList.join(', ')}</span>
           </div>`
        : `<div class="flex items-start gap-1.5 text-xs text-stone-700 leading-snug">
            <iconify-icon icon="lucide:utensils" class="text-amber-700 text-xs shrink-0 mt-0.5"></iconify-icon>
            <span>Makan 3x (Prasmanan / Buffet)</span>
           </div>`;

    // Capacity format
    const maxPaxHtml = `<div class="text-xs text-stone-800 font-semibold">Min. 25 &ndash; Maks. ${item.max_orang || 150} pax</div>`;

    // Price row formatter
    const renderPriceRow = (val) => `
        <div class="flex flex-wrap items-baseline gap-1">
            <span class="font-bold text-[#2d4a2d] text-xs sm:text-sm">${fmt(val)}</span>
            <span class="text-[10px] text-stone-500 font-medium">/ pax <span class="text-stone-400 font-normal">(Min. 25 pax)</span></span>
        </div>`;

    // Catatan format
    const catList = Array.isArray(item.catatan) ? item.catatan : [];
    const catHtml = catList.length > 0 
        ? `<ul class="space-y-1">
            ${catList.map(c => `
                <li class="flex items-start gap-1.5 text-xs text-stone-600 leading-snug">
                    <iconify-icon icon="lucide:info" class="text-amber-600 text-xs shrink-0 mt-0.5"></iconify-icon>
                    <span>${c}</span>
                </li>`).join('')}
           </ul>`
        : `<span class="text-xs text-stone-600 leading-snug">Pemesanan kolektif mengunci seluruh unit ${item.jenis_akomodasi || 'kamar'}.</span>`;

    // Baris rincian paket
    const tableRows = [
        ['Jenis Akomodasi',    item.jenis_akomodasi || 'Cabin'],
        ['Fasilitas Paket',    fasHtml],
        ['Makanan & Minuman',  makHtml],
        ['Batas Peserta',      maxPaxHtml],
        ['Unit Terkait',       accSummary],
        ['Harga Weekday',      renderPriceRow(item.harga_weekday)],
        ['Harga Weekend',      renderPriceRow(item.harga_weekend)],
        ['Harga Highseason',   renderPriceRow(item.harga_highseason)],
        ['Catatan Khusus',     catHtml],
    ].map(([label, val]) => `
        <tr class="border-b border-stone-100 last:border-0">
            <td class="py-2 pr-2 text-xs font-semibold text-stone-500 align-top w-[36%] max-w-[125px] shrink-0">${label}</td>
            <td class="py-2 text-xs text-stone-800 leading-relaxed">${val}</td>
        </tr>`
    ).join('');

    const akomodasiLabel = getCorpPackageCategory(item) || JENIS_MAP[item.jenis] || item.jenis_akomodasi || item.jenis || 'Cabin';

    return `
    <div class="corp-card flex flex-col md:flex-row overflow-hidden" data-id="${item.id}">
        {{-- Number badge (desktop) --}}
        <div class="hidden md:flex items-center justify-center w-10 shrink-0 font-bold text-stone-400 text-base self-center">
            ${no}
        </div>

        {{-- Image grid (4 Mosaic style) --}}
        <div class="corp-img-grid" data-corp-lightbox="${item.id}">
            <span class="absolute top-2.5 left-2.5 z-10 pointer-events-none max-w-[54%] truncate text-[11px] font-bold px-2.5 py-1 rounded-lg shadow-md backdrop-blur-sm border
                ${akomodasiLabel === 'Cabin'
                    ? 'bg-white/95 text-blue-800 border-blue-200/80'
                    : akomodasiLabel === 'Glamping'
                    ? 'bg-white/95 text-emerald-800 border-emerald-200/80'
                    : 'bg-white/95 text-orange-800 border-orange-200/80'}">
                ${akomodasiLabel}
            </span>
            ${checkIsCurrentlyLiburCorp(item) ? `
            <span class="absolute top-2.5 right-2.5 z-10 pointer-events-none inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-lg bg-red-50/95 backdrop-blur-sm text-red-700 border border-red-200 shadow-md whitespace-nowrap">
                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>Lagi Libur
            </span>
            ` : ''}
            <div class="img-main"><img src="${imgList[0]}" alt="${item.judul}" loading="lazy"></div>
            <div class="img-thumb"><img src="${imgList[1]}" alt="" loading="lazy"></div>
            <div class="img-thumb"><img src="${imgList[2]}" alt="" loading="lazy"></div>
            <div class="img-thumb corp-img-thumb-rel">
                <img src="${imgList[3]}" alt="" loading="lazy">
                <div class="overlay-label"><span>Lihat foto</span></div>
            </div>
        </div>

        {{-- Content --}}
        <div class="flex-1 p-4 md:p-5 flex flex-col gap-3 min-w-0">
            
            {{-- Header --}}
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-base sm:text-lg font-bold text-stone-900 leading-snug tracking-tight break-words min-w-0">
                    ${item.judul}
                </h3>
                ${hasBlockedPeriodsCorp(item) ? `
                <button type="button" data-corp-libur-list="${item.id}"
                    class="inline-flex items-center gap-1 text-[10px] font-bold px-2.5 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 shadow-sm whitespace-nowrap transition cursor-pointer active:scale-95 shrink-0">
                    <iconify-icon icon="lucide:calendar-off" class="text-xs"></iconify-icon> Tanggal Libur/Blokir
                </button>
                ` : ''}
            </div>

            {{-- Availability Badges --}}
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
                <div class="w-full">
                    <table class="w-full border-collapse">${tableRows}</table>
                </div>
                <div class="absolute bottom-0 left-0 w-full h-16 bg-gradient-to-t from-[#fdf6e3] via-[#fdf6e3]/80 to-transparent md:hidden pointer-events-none transition-opacity duration-300" id="collapse-fade-${item.id}"></div>
            </div>
            <button type="button" class="md:hidden flex items-center justify-center w-full gap-1 text-xs font-bold text-[#3a523a] mt-1 py-2 bg-[#fdf6e3] hover:bg-[#f4ebd0] rounded-lg transition-colors border border-amber-200/60 active:scale-[0.99] cursor-pointer shadow-2xs" id="btn-collapse-${item.id}" data-corp-collapse="${item.id}">Lihat selengkapnya <iconify-icon icon="lucide:chevron-down"></iconify-icon></button>

            {{-- Actions: Symmetrical 3-column touch-friendly grid --}}
            <div class="grid grid-cols-3 gap-2 pt-2 w-full mt-auto">
                <button type="button" data-corp-kalender="${item.id}"
                    class="inline-flex items-center justify-center gap-1 px-2 py-2.5 rounded-xl text-xs font-bold
                           text-stone-700 bg-white hover:bg-stone-50 border border-stone-200 transition shadow-2xs active:scale-[0.97] cursor-pointer whitespace-nowrap">
                    <iconify-icon icon="lucide:calendar-days" class="text-sm text-stone-600 shrink-0"></iconify-icon>
                    <span>Kalender</span>
                </button>
                <button type="button" data-corp-edit="${item.id}"
                    class="inline-flex items-center justify-center gap-1 px-2 py-2.5 rounded-xl text-xs font-bold
                           text-white bg-blue-600 hover:bg-blue-700 transition shadow-2xs active:scale-[0.97] cursor-pointer whitespace-nowrap">
                    <iconify-icon icon="lucide:pencil" class="text-sm shrink-0"></iconify-icon>
                    <span>Edit</span>
                </button>
                <button type="button" data-corp-delete="${item.id}"
                    class="inline-flex items-center justify-center gap-1 px-2 py-2.5 rounded-xl text-xs font-bold
                           text-white bg-red-600 hover:bg-red-700 transition shadow-2xs active:scale-[0.97] cursor-pointer whitespace-nowrap">
                    <iconify-icon icon="lucide:trash-2" class="text-sm shrink-0"></iconify-icon>
                    <span>Hapus</span>
                </button>
            </div>
        </div>
    </div>`;
}

/* ── Pagination & Filter State ────────────────────────── */
const CORP_PER_PAGE = 6;
let corpCurrentPage = 1;
let corpFilteredData = [...CORP_DATA];
let corpSortMode = 'nama-az';

function renderCorpList() {
    const el = document.getElementById('corpList');
    if (!corpFilteredData.length) {
        el.innerHTML = `<div class="text-center py-20 text-stone-400">
            <iconify-icon icon="lucide:briefcase" class="text-5xl mb-3 block opacity-40"></iconify-icon>
            <p class="text-sm font-semibold">Tidak ada paket corporate yang ditemukan.</p>
        </div>`;
        renderCorpPagination();
        return;
    }

    const start = (corpCurrentPage - 1) * CORP_PER_PAGE;
    const pageData = corpFilteredData.slice(start, start + CORP_PER_PAGE);
    el.innerHTML = pageData.map((item, i) => renderCorpCard(item, start + i + 1)).join('');

    renderCorpPagination();
}

function renderCorpPagination() {
    const total = corpFilteredData.length;
    const totalPages = Math.ceil(total / CORP_PER_PAGE);
    const wrap = document.getElementById('corpPaginationWrapper');
    const el   = document.getElementById('corpPaginationControls');
    const kWrap= document.getElementById('corpBtnKembaliWrap');
    const nWrap= document.getElementById('corpBtnNextWrap');

    if (total <= CORP_PER_PAGE) { wrap.classList.add('hidden'); return; }
    wrap.classList.remove('hidden');

    kWrap.innerHTML = corpCurrentPage === 1
        ? '<div class="w-[90px]"></div>'
        : `<button type="button" data-corp-nav="${corpCurrentPage - 1}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition shadow">Kembali</button>`;

    let nums = `<button type="button" data-corp-nav="${corpCurrentPage - 1}" class="px-2 py-1 text-stone-500 hover:text-stone-800 transition text-lg ${corpCurrentPage===1?'opacity-30':''}" ${corpCurrentPage===1?'disabled':''}>‹</button>`;
    for (let i = 1; i <= totalPages; i++) {
        nums += `<button type="button" data-corp-nav="${i}" class="w-8 h-8 rounded-lg text-sm font-bold transition ${i===corpCurrentPage?'bg-[#3a523a] text-white shadow':'text-stone-700 hover:bg-amber-100'}">${i}</button>`;
    }
    nums += `<button type="button" data-corp-nav="${corpCurrentPage + 1}" class="px-2 py-1 text-stone-500 hover:text-stone-800 transition text-lg ${corpCurrentPage===totalPages?'opacity-30':''}" ${corpCurrentPage===totalPages?'disabled':''}>›</button>`;
    el.innerHTML = nums;

    nWrap.innerHTML = corpCurrentPage === totalPages
        ? '<div class="w-[100px]"></div>'
        : `<button type="button" data-corp-nav="${corpCurrentPage + 1}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition shadow">Selanjutnya</button>`;
}

window.corpNav = function(p) {
    const totalPages = Math.ceil(corpFilteredData.length / CORP_PER_PAGE);
    if (p < 1 || p > totalPages) return;
    corpCurrentPage = p;
    renderCorpList();
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

/* ── Filter & Search ──────────────────────────────────── */
function applyCorpFilter(keepPage = false) {
    const q = (document.getElementById('corpSearchInput').value || '').toLowerCase().trim();
    const jenis = document.getElementById('filterJenisCorpInput').value;

    corpFilteredData = CORP_DATA.filter(p => {
        const textToSearch = [
            p.judul,
            p.jenis,
            p.jenis_akomodasi,
            Array.isArray(p.fasilitas) ? p.fasilitas.join(' ') : '',
            Array.isArray(p.makanan) ? p.makanan.join(' ') : '',
            p.harga_weekday,
            p.harga_weekend,
            p.harga_highseason
        ].join(' ').toLowerCase();

        const matchSearch = textToSearch.includes(q);
        const matchJenis  = !jenis || p.jenis === jenis;
        return matchSearch && matchJenis;
    });

    switch(corpSortMode) {
        case 'nama-az':
            corpFilteredData.sort((a, b) => a.judul.localeCompare(b.judul));
            break;
        case 'nama-za':
            corpFilteredData.sort((a, b) => b.judul.localeCompare(a.judul));
            break;
        case 'harga-asc':
            corpFilteredData.sort((a, b) => a.harga_weekday - b.harga_weekday);
            break;
        case 'harga-desc':
            corpFilteredData.sort((a, b) => b.harga_weekday - a.harga_weekday);
            break;
    }

    if (!keepPage) corpCurrentPage = 1;
    renderCorpList();
}

document.getElementById('corpSearchInput').addEventListener('input', () => applyCorpFilter());
document.getElementById('filterJenisCorpInput').addEventListener('change', () => applyCorpFilter());
document.getElementById('sortCorpSelect').addEventListener('change', function() {
    corpSortMode = this.value;
    applyCorpFilter();
});

/* ── Modern Dropdown Initialization ───────────────────── */
if (window.LandeuhSelect) {
    window.LandeuhSelect.initAll();
}
document.getElementById('tambah_corp_jenis')?.addEventListener('change', function() {
    window.onTambahJenisChange(this.value);
});
document.getElementById('edit_corp_jenis')?.addEventListener('change', function() {
    window.onEditJenisChange(this.value);
});

/* ── Lightbox ─────────────────────────────────────────── */
let lbImages = [], lbIdx = 0;
window.openCorpLightbox = function(id) {
    const pkg = CORP_DATA.find(d => d.id === id);
    if (!pkg) return;
    const raw = Array.isArray(pkg.gambar) ? pkg.gambar : (pkg.gambar ? [pkg.gambar] : []);
    lbImages = raw.map(g => formatImgUrl(g));
    if (lbImages.length === 0) lbImages = ['/images/placeholder.jpg'];
    lbIdx = 0;
    showLbImg();
    const lb = document.getElementById('lightbox');
    lb.classList.remove('hidden');
    lb.classList.add('flex');
};
window.closeLightbox = function(e) {
    if (e && e.target !== document.getElementById('lightbox')) return;
    const lb = document.getElementById('lightbox');
    lb.classList.add('hidden');
    lb.classList.remove('flex');
};
window.lbPrev = function() { if(lbIdx > 0){ lbIdx--; showLbImg(); } };
window.lbNext = function() { if(lbIdx < lbImages.length - 1){ lbIdx++; showLbImg(); } };
function showLbImg() {
    document.getElementById('lbImg').src = lbImages[lbIdx];
    document.getElementById('lbBtnPrev').style.display = lbIdx === 0 ? 'none' : '';
    document.getElementById('lbBtnNext').style.display = lbIdx >= lbImages.length - 1 ? 'none' : '';
}

/* ── Modal Tracking Kalender Corporate ────────────────── */
let kalenderFp = null;
window.openKalenderModalCorp = function(id) {
    const pkg = CORP_DATA.find(d => d.id === id);
    if (!pkg) return;

    if (kalenderFp) {
        kalenderFp.destroy();
        kalenderFp = null;
    }
    document.getElementById('kalenderInline').innerHTML = '';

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
            const specificBlocked = pkg.blocked_dates || [];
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

        const uniquePkgBookings = dedupeBookingsById(pkg.bookings || []);
        if (uniquePkgBookings.length === 0) return { booked: false, corporate: false, holiday: false };

        let count = 0;
        let hasCorporate = false;
        const totalUnits = parseInt(pkg.total_unit_slots || pkg.slot || 8);

        uniquePkgBookings.forEach(b => {
            if (bookingCoversDate(b, dateObj)) {
                if (b.is_regular) {
                    count++;
                } else {
                    hasCorporate = true;
                    count = totalUnits;
                }
            }
        });
        return {
            booked: hasCorporate || count >= totalUnits,
            corporate: hasCorporate,
            holiday: false
        };
    }

    kalenderFp = flatpickr('#kalenderInline', {
        inline: true,
        locale: 'id',
        mode: 'range',
        showMonths: 2,
        minDate: 'today',
        onDayCreate: function(dObj, dStr, fp, dayElem) {
            const status = getBookingStatusForDate(dayElem.dateObj);
            if (status.holiday) {
                dayElem.classList.add('flatpickr-disabled', 'holiday-booked-date');
            } else if (status.corporate) {
                dayElem.classList.add('flatpickr-disabled', 'corporate-booked-date');
            } else if (status.booked) {
                dayElem.classList.add('flatpickr-disabled', 'booked-date');
            }
        },
        onReady: function(dObj, dStr, fp) {
            const tpl = document.getElementById('kalenderLegendTemplate');
            if (tpl && fp.calendarContainer) {
                fp.calendarContainer.appendChild(tpl.content.cloneNode(true));
            }
        }
    });

    const modal = document.getElementById('modalKalender');
    const box = document.getElementById('kalenderInline');
    modal.classList.remove('opacity-0', 'pointer-events-none');
    modal.classList.add('opacity-100');
    if (box) {
        box.classList.remove('scale-90');
        box.classList.add('scale-100');
    }
};

window.closeKalenderModal = function() {
    const modal = document.getElementById('modalKalender');
    const box = document.getElementById('kalenderInline');
    modal.classList.add('opacity-0', 'pointer-events-none');
    modal.classList.remove('opacity-100');
    if (box) {
        box.classList.add('scale-90');
        box.classList.remove('scale-100');
    }
};

document.getElementById('modalKalender')?.addEventListener('click', function(e) {
    if (e.target === this) closeKalenderModal();
});

/* ── Dynamic Rows ─────────────────────────────────────── */
function createDynRow(prefix, listId, value = '') {
    const div = document.createElement('div');
    div.className = 'flex gap-2 items-center';
    div.innerHTML = `
        <input type="text" class="dynamic-row-input" value="${value}" placeholder="Tambah item…">
        <button type="button" class="dynamic-row-del" data-corp-dyn-del="1">
            <iconify-icon icon="lucide:x" class="corp-ico-sm"></iconify-icon>
        </button>`;
    document.getElementById(listId).appendChild(div);
}
window.addFasilitasRow = (prefix) => createDynRow(prefix, `${prefix}_corp_fasilitas_list`);
window.addMakananRow  = (prefix) => createDynRow(prefix, `${prefix}_corp_makanan_list`);
window.addCatatanRow  = (prefix) => createDynRow(prefix, `${prefix}_corp_catatan_list`);
window.addGambarRow   = (prefix) => createDynRow(prefix, `${prefix}_corp_gambar_list`);

function getListValues(listId) {
    return [...document.querySelectorAll(`#${listId} .dynamic-row-input`)]
        .map(i => i.value.trim()).filter(v => v);
}
function populateList(listId, values) {
    const el = document.getElementById(listId);
    el.innerHTML = '';
    (values || []).forEach(v => createDynRow('', listId, v));
}

/* ── Accommodation Checkboxes ─────────────────────────── */
function renderAccomCheckboxes(containerId, selectedIds, jenisAkomodasi) {
    const el = document.getElementById(containerId);
    if (!jenisAkomodasi) {
        el.innerHTML = '<p class="text-stone-400 text-xs col-span-2">Pilih jenis paket terlebih dahulu…</p>';
        return;
    }
    const filtered = ACCOM_DATA.filter(a => a.jenis === jenisAkomodasi);
    if (!filtered.length) {
        el.innerHTML = `<p class="text-stone-400 text-xs col-span-2">Tidak ada unit ${jenisAkomodasi} ditemukan.</p>`;
        return;
    }
    // Normalize selectedIds to integers to handle JSON string vs number mismatch
    const selectedInts = (selectedIds || []).map(id => parseInt(id));
    el.innerHTML = filtered.map(a => `
        <label class="flex items-center gap-2 cursor-pointer text-stone-700 hover:text-[#3a523a] text-xs font-medium">
            <input type="checkbox" value="${a.id}" ${selectedInts.includes(parseInt(a.id)) ? 'checked' : ''}
                class="rounded accent-[#3a523a] w-3.5 h-3.5 cursor-pointer">
            <span>${a.judul} (${a.slot} unit)</span>
        </label>`).join('');
}

function getSelectedAccomIds(containerId) {
    return [...document.querySelectorAll(`#${containerId} input[type=checkbox]:checked`)]
        .map(cb => parseInt(cb.value));
}

/* ── Jenis Change → Sinkron Jenis Akomodasi & Checkbox List ── */
window.onTambahJenisChange = function(val) {
    const ja = JENIS_MAP[val] || '';
    document.getElementById('tambah_corp_jenis_akomodasi').value = ja;
    renderAccomCheckboxes('tambah_corp_accommodation_list', [], ja);
};
window.onEditJenisChange = function(val) {
    const ja = JENIS_MAP[val] || '';
    document.getElementById('edit_corp_jenis_akomodasi').value = ja;
    const currentIds = getSelectedAccomIds('edit_corp_accommodation_list');
    renderAccomCheckboxes('edit_corp_accommodation_list', currentIds, ja);
};

/* ── Corporate Image Upload Helpers ──────────────────── */
window.tambahCorpFiles = [];
window.currentEditCorpImages = [];

function formatImgUrl(url) {
    if (!url) return '/images/placeholder.jpg';
    if (url.startsWith('http://') || url.startsWith('https://') || url.startsWith('/')) {
        return url;
    }
    return '/' + url;
}

/* Drag-and-drop state for Tambah Modal */
let draggedTambahCorpIndex = null;

function handleTambahCorpDragStart(e) {
    draggedTambahCorpIndex = parseInt(this.dataset.index);
    if (e.dataTransfer) {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', draggedTambahCorpIndex);
    }
    this.classList.add('opacity-40', 'scale-95');
}

function handleTambahCorpDragOver(e) {
    e.preventDefault();
    if (e.dataTransfer) {
        e.dataTransfer.dropEffect = 'move';
    }
    return false;
}

function handleTambahCorpDragEnter(e) {
    this.classList.add('border-amber-500', 'border-2', 'scale-105');
}

function handleTambahCorpDragLeave(e) {
    this.classList.remove('border-amber-500', 'border-2', 'scale-105');
}

function handleTambahCorpDrop(e) {
    e.stopPropagation();
    e.preventDefault();
    this.classList.remove('border-amber-500', 'border-2', 'scale-105');
    const targetIndex = parseInt(this.dataset.index);
    
    if (draggedTambahCorpIndex !== null && !isNaN(targetIndex) && draggedTambahCorpIndex !== targetIndex) {
        const item = window.tambahCorpFiles.splice(draggedTambahCorpIndex, 1)[0];
        window.tambahCorpFiles.splice(targetIndex, 0, item);
        renderTambahCorpImagePreviews();
    }
    draggedTambahCorpIndex = null;
    return false;
}

window.handleTambahCorpGambarChange = function(event) {
    const files = Array.from(event.target.files);
    const validFiles = [];
    
    files.forEach(file => {
        if (file.size > 2 * 1024 * 1024) {
            if (window.showAdminAlertModal) {
                window.showAdminAlertModal({
                    type: 'warning',
                    title: 'Ukuran Gambar Terlalu Besar',
                    message: `Gambar "${file.name}" gagal ditambahkan karena ukurannya melebihi batas maksimal 2MB.`
                });
            } else {
                alert(`Gambar "${file.name}" gagal diupload karena ukurannya melebihi 2MB.`);
            }
        } else {
            validFiles.push(file);
        }
    });

    validFiles.sort((a, b) => a.name.localeCompare(b.name));
    window.tambahCorpFiles = window.tambahCorpFiles.concat(validFiles);
    event.target.value = '';
    renderTambahCorpImagePreviews();
};

window.renderTambahCorpImagePreviews = function() {
    const container = document.getElementById('tambah_corp_gambar_preview_container');
    if (!container) return;
    container.innerHTML = '';
    if (window.tambahCorpFiles.length === 0) {
        container.innerHTML = '<span class="text-xs text-stone-400">Belum ada gambar yang dipilih.</span>';
        return;
    }

    const total = window.tambahCorpFiles.length;
    window.tambahCorpFiles.forEach((file, index) => {
        const div = document.createElement('div');
        div.className = 'relative group w-24 h-24 rounded-xl overflow-hidden border border-stone-200 cursor-grab active:cursor-grabbing bg-white shadow-sm flex-shrink-0 transition-all select-none hover:shadow-md';
        div.draggable = true;
        div.dataset.index = index;
        div.title = 'Tahan dan geser untuk memindahkan urutan gambar';

        div.addEventListener('dragstart', handleTambahCorpDragStart);
        div.addEventListener('dragover', handleTambahCorpDragOver);
        div.addEventListener('drop', handleTambahCorpDrop);
        div.addEventListener('dragenter', handleTambahCorpDragEnter);
        div.addEventListener('dragleave', handleTambahCorpDragLeave);

        const image = document.createElement('img');
        image.src = URL.createObjectURL(file);
        image.className = 'w-full h-full object-cover pointer-events-none';
        div.appendChild(image);
        
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.title = 'Hapus gambar';
        removeBtn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
        removeBtn.className = 'absolute top-1 right-1 w-6 h-6 bg-red-500/95 hover:bg-red-600 text-white rounded-full flex items-center justify-center font-bold opacity-100 sm:opacity-0 sm:group-hover:opacity-100 focus:opacity-100 transition-all z-20 shadow cursor-pointer';
        removeBtn.onclick = (e) => {
            e.preventDefault();
            e.stopPropagation();
            window.tambahCorpFiles.splice(index, 1);
            renderTambahCorpImagePreviews();
        };

        const badge = document.createElement('div');
        if (index === 0) {
            badge.innerHTML = 'Depan';
            badge.className = 'absolute bottom-0 left-0 right-0 bg-amber-500/90 text-white text-[9px] text-center font-bold py-0.5 z-10 pointer-events-none shadow-sm';
            div.appendChild(badge);
        } else if (total > 2 && index === Math.floor(total / 2) && index !== total - 1) {
            badge.innerHTML = 'Tengah';
            badge.className = 'absolute bottom-0 left-0 right-0 bg-stone-600/85 text-white text-[9px] text-center font-bold py-0.5 z-10 pointer-events-none shadow-sm';
            div.appendChild(badge);
        } else if (total > 1 && index === total - 1) {
            badge.innerHTML = 'Belakang';
            badge.className = 'absolute bottom-0 left-0 right-0 bg-stone-600/85 text-white text-[9px] text-center font-bold py-0.5 z-10 pointer-events-none shadow-sm';
            div.appendChild(badge);
        }

        div.appendChild(removeBtn);
        container.appendChild(div);
    });
};

/* Drag-and-drop state for Edit Modal */
let draggedEditCorpIndex = null;

function handleEditCorpDragStart(e) {
    draggedEditCorpIndex = parseInt(this.dataset.index);
    if (e.dataTransfer) {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', draggedEditCorpIndex);
    }
    this.classList.add('opacity-40', 'scale-95');
}

function handleEditCorpDragOver(e) {
    e.preventDefault();
    if (e.dataTransfer) {
        e.dataTransfer.dropEffect = 'move';
    }
    return false;
}

function handleEditCorpDragEnter(e) {
    this.classList.add('border-amber-500', 'border-2', 'scale-105');
}

function handleEditCorpDragLeave(e) {
    this.classList.remove('border-amber-500', 'border-2', 'scale-105');
}

function handleEditCorpDrop(e) {
    e.stopPropagation();
    e.preventDefault();
    this.classList.remove('border-amber-500', 'border-2', 'scale-105');
    const targetIndex = parseInt(this.dataset.index);
    
    if (draggedEditCorpIndex !== null && !isNaN(targetIndex) && draggedEditCorpIndex !== targetIndex) {
        const item = window.currentEditCorpImages.splice(draggedEditCorpIndex, 1)[0];
        window.currentEditCorpImages.splice(targetIndex, 0, item);
        renderEditCorpImagePreviews();
    }
    draggedEditCorpIndex = null;
    return false;
}

document.addEventListener('dragend', () => {
    draggedTambahCorpIndex = null;
    draggedEditCorpIndex = null;
    document.querySelectorAll('#tambah_corp_gambar_preview_container > div, #edit_corp_gambar_preview_container > div').forEach(div => {
        div.classList.remove('opacity-40', 'scale-95', 'border-amber-500', 'border-2', 'scale-105');
    });
});

window.handleEditCorpGambarChange = function(event) {
    const files = Array.from(event.target.files);
    const validFiles = [];
    
    files.forEach(file => {
        if (file.size > 2 * 1024 * 1024) {
            if (window.showAdminAlertModal) {
                window.showAdminAlertModal({
                    type: 'warning',
                    title: 'Ukuran Gambar Terlalu Besar',
                    message: `Gambar "${file.name}" gagal ditambahkan karena ukurannya melebihi batas maksimal 2MB.`
                });
            } else {
                alert(`Gambar "${file.name}" gagal diupload karena ukurannya melebihi 2MB.`);
            }
        } else {
            validFiles.push(file);
        }
    });

    validFiles.sort((a, b) => a.name.localeCompare(b.name));
    
    const results = validFiles.map(file => ({
        type: 'new',
        file: file,
        url: URL.createObjectURL(file)
    }));

    window.currentEditCorpImages = window.currentEditCorpImages.concat(results);
    renderEditCorpImagePreviews();
    event.target.value = '';
};

window.renderEditCorpImagePreviews = function() {
    const container = document.getElementById('edit_corp_gambar_preview_container');
    if (!container) return;
    container.innerHTML = '';
    if (!window.currentEditCorpImages || window.currentEditCorpImages.length === 0) {
        container.innerHTML = '<span class="text-xs text-stone-400">Belum ada gambar.</span>';
        return;
    }

    const total = window.currentEditCorpImages.length;
    window.currentEditCorpImages.forEach((imgObj, index) => {
        const div = document.createElement('div');
        div.className = 'relative group w-24 h-24 rounded-xl overflow-hidden border border-stone-200 cursor-grab active:cursor-grabbing bg-white shadow-sm flex-shrink-0 transition-all select-none hover:shadow-md';
        div.draggable = true;
        div.dataset.index = index;
        div.title = 'Tahan dan geser untuk memindahkan urutan gambar';

        div.addEventListener('dragstart', handleEditCorpDragStart);
        div.addEventListener('dragover', handleEditCorpDragOver);
        div.addEventListener('drop', handleEditCorpDrop);
        div.addEventListener('dragenter', handleEditCorpDragEnter);
        div.addEventListener('dragleave', handleEditCorpDragLeave);

        const image = document.createElement('img');
        image.src = imgObj.url;
        image.className = 'w-full h-full object-cover pointer-events-none';
        div.appendChild(image);
        
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.title = 'Hapus gambar';
        removeBtn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
        removeBtn.className = 'absolute top-1 right-1 w-6 h-6 bg-red-500/95 hover:bg-red-600 text-white rounded-full flex items-center justify-center font-bold opacity-100 sm:opacity-0 sm:group-hover:opacity-100 focus:opacity-100 transition-all z-20 shadow cursor-pointer';
        removeBtn.onclick = (e) => {
            e.preventDefault();
            e.stopPropagation();
            window.currentEditCorpImages.splice(index, 1);
            renderEditCorpImagePreviews();
        };

        const badge = document.createElement('div');
        if (index === 0) {
            badge.innerHTML = 'Depan';
            badge.className = 'absolute bottom-0 left-0 right-0 bg-amber-500/90 text-white text-[9px] text-center font-bold py-0.5 z-10 pointer-events-none shadow-sm';
            div.appendChild(badge);
        } else if (total > 2 && index === Math.floor(total / 2) && index !== total - 1) {
            badge.innerHTML = 'Tengah';
            badge.className = 'absolute bottom-0 left-0 right-0 bg-stone-600/85 text-white text-[9px] text-center font-bold py-0.5 z-10 pointer-events-none shadow-sm';
            div.appendChild(badge);
        } else if (total > 1 && index === total - 1) {
            badge.innerHTML = 'Belakang';
            badge.className = 'absolute bottom-0 left-0 right-0 bg-stone-600/85 text-white text-[9px] text-center font-bold py-0.5 z-10 pointer-events-none shadow-sm';
            div.appendChild(badge);
        }

        div.appendChild(removeBtn);
        container.appendChild(div);
    });
};

/* ── Modal Tambah ─────────────────────────────────────── */
window.openModalTambahCorp = function() {
    window.LandeuhSelect?.initAll(document.getElementById('modalTambahCorporate'));
    document.getElementById('tambah_corp_judul').value = '';
    if (window.LandeuhSelect) {
        window.LandeuhSelect.setValue('tambah_corp_jenis', '');
    } else {
        document.getElementById('tambah_corp_jenis').value = '';
    }
    document.getElementById('tambah_corp_jenis_akomodasi').value = '';
    document.getElementById('tambah_corp_max_orang').value = 150;
    document.getElementById('tambah_corp_harga_weekday').value = '';
    document.getElementById('tambah_corp_harga_weekend').value = '';
    document.getElementById('tambah_corp_harga_highseason').value = '';
    ['fasilitas','makanan','catatan'].forEach(k => document.getElementById(`tambah_corp_${k}_list`).innerHTML = '');
    window.tambahCorpFiles = [];
    renderTambahCorpImagePreviews();
    renderAccomCheckboxes('tambah_corp_accommodation_list', [], '');
    document.getElementById('modalTambahCorporate').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
};
window.closeModalTambahCorp = function() {
    document.getElementById('modalTambahCorporate').classList.add('hidden');
    document.body.style.overflow = '';
};

/* ── Modal Konfirmasi Simpan (Tambah / Edit) ─────────── */
let pendingSaveCorpCallback = null;

window.openConfirmSaveCorp = function({ title, desc, btnText, onConfirm }) {
    document.getElementById('confirmSaveCorpTitle').textContent = title || 'Konfirmasi Simpan';
    document.getElementById('confirmSaveCorpDesc').innerHTML = desc || 'Apakah Anda yakin ingin menyimpan data paket ini?';
    
    const btn = document.getElementById('btnProceedSaveCorp');
    btn.disabled = false;
    btn.classList.remove('opacity-75', 'cursor-not-allowed');
    btn.innerHTML = `<iconify-icon icon="lucide:check" class="text-base"></iconify-icon> <span>${btnText || 'Ya, Simpan'}</span>`;

    pendingSaveCorpCallback = onConfirm;
    document.getElementById('modalConfirmSaveCorp').classList.remove('hidden');
};

window.closeConfirmSaveCorp = function() {
    document.getElementById('modalConfirmSaveCorp').classList.add('hidden');
    pendingSaveCorpCallback = null;
};

window.proceedSaveCorpAction = function() {
    if (typeof pendingSaveCorpCallback === 'function') {
        pendingSaveCorpCallback();
    }
};

/* ── Trigger Simpan Tambah (dengan Konfirmasi Pop-up) ─── */
window.submitTambahCorp = function() {
    const judul = document.getElementById('tambah_corp_judul').value.trim();
    const jenis = document.getElementById('tambah_corp_jenis').value;
    const ja    = document.getElementById('tambah_corp_jenis_akomodasi').value;
    const accomIds = getSelectedAccomIds('tambah_corp_accommodation_list');

    if (!judul || !jenis || !ja) {
        showCorpToast('Judul dan jenis wajib diisi.', false); return;
    }
    if (!accomIds.length) {
        showCorpToast('Pilih minimal 1 unit akomodasi.', false); return;
    }

    openConfirmSaveCorp({
        title: 'Tambah Paket Corporate?',
        desc: `Apakah Anda yakin ingin menyimpan paket <strong>"${judul}"</strong> sebagai paket corporate baru? Pastikan seluruh data sudah sesuai.`,
        btnText: 'Ya, Simpan Paket',
        onConfirm: executeSubmitTambahCorp
    });
};

/* ── Eksekusi Simpan Tambah ───────────────────────────── */
async function executeSubmitTambahCorp() {
    const btnConfirm = document.getElementById('btnProceedSaveCorp');
    const btnForm = document.getElementById('btnSubmitTambahCorp');
    const origConfirmHTML = btnConfirm.innerHTML;
    const origFormHTML = btnForm.innerHTML;

    btnConfirm.disabled = true;
    btnConfirm.classList.add('opacity-75', 'cursor-not-allowed');
    btnConfirm.innerHTML = '<iconify-icon icon="lucide:loader-2" class="animate-spin text-base"></iconify-icon> Menyimpan...';

    btnForm.disabled = true;
    btnForm.classList.add('opacity-70', 'cursor-not-allowed');
    btnForm.innerHTML = '<iconify-icon icon="lucide:loader-2" class="animate-spin text-base"></iconify-icon> Mengupload & Menyimpan... Mohon Tunggu';

    const judul = document.getElementById('tambah_corp_judul').value.trim();
    const jenis = document.getElementById('tambah_corp_jenis').value;
    const ja    = document.getElementById('tambah_corp_jenis_akomodasi').value;
    const accomIds = getSelectedAccomIds('tambah_corp_accommodation_list');

    const formData = new FormData();
    formData.append('judul', judul);
    formData.append('jenis', jenis);
    formData.append('jenis_akomodasi', ja);
    formData.append('max_orang', parseInt(document.getElementById('tambah_corp_max_orang').value) || 150);
    formData.append('harga_weekday', parseFloat(document.getElementById('tambah_corp_harga_weekday').value) || 0);
    formData.append('harga_weekend', parseFloat(document.getElementById('tambah_corp_harga_weekend').value) || 0);
    formData.append('harga_highseason', parseFloat(document.getElementById('tambah_corp_harga_highseason').value) || 0);

    accomIds.forEach(id => formData.append('accommodation_ids[]', id));
    getListValues('tambah_corp_fasilitas_list').forEach(val => formData.append('fasilitas[]', val));
    getListValues('tambah_corp_makanan_list').forEach(val => formData.append('makanan[]', val));
    getListValues('tambah_corp_catatan_list').forEach(val => formData.append('catatan[]', val));

    window.tambahCorpFiles.forEach(file => {
        formData.append('gambar[]', file);
    });

    try {
        const res = await fetch('/admin/corporate', {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            },
            body: formData,
        });
        const json = await res.json();
        if (res.ok && json.success) {
            closeConfirmSaveCorp();
            closeModalTambahCorp();
            showCorpToast(json.message);
            setTimeout(() => location.reload(), 1200);
        } else {
            closeConfirmSaveCorp();
            showCorpToast(json.message || 'Terjadi kesalahan validasi.', false);
            btnForm.innerHTML = origFormHTML;
            btnForm.disabled = false;
            btnForm.classList.remove('opacity-70', 'cursor-not-allowed');
        }
    } catch(e) { 
        console.error(e);
        closeConfirmSaveCorp();
        showCorpToast('Gagal terhubung ke server.', false); 
        btnForm.innerHTML = origFormHTML;
        btnForm.disabled = false;
        btnForm.classList.remove('opacity-70', 'cursor-not-allowed');
    }
}

/* ── Modal Edit ───────────────────────────────────────── */
window.openModalEditCorp = function(id) {
    const pkg = CORP_DATA.find(p => p.id === id);
    if (!pkg) return;
    window.LandeuhSelect?.initAll(document.getElementById('modalEditCorporate'));
    const ja = pkg.jenis_akomodasi || JENIS_MAP[pkg.jenis] || '';
    document.getElementById('edit_corp_id').value = pkg.id;
    document.getElementById('edit_corp_judul').value = pkg.judul;
    if (window.LandeuhSelect) {
        window.LandeuhSelect.setValue('edit_corp_jenis', pkg.jenis || '');
    } else {
        document.getElementById('edit_corp_jenis').value = pkg.jenis;
    }
    document.getElementById('edit_corp_jenis_akomodasi').value = ja;
    document.getElementById('edit_corp_max_orang').value = pkg.max_orang;
    document.getElementById('edit_corp_harga_weekday').value = pkg.harga_weekday;
    document.getElementById('edit_corp_harga_weekend').value = pkg.harga_weekend;
    document.getElementById('edit_corp_harga_highseason').value = pkg.harga_highseason;
    const accIds = Array.isArray(pkg.accommodation_ids) ? pkg.accommodation_ids : [];
    renderAccomCheckboxes('edit_corp_accommodation_list', accIds, ja);
    populateList('edit_corp_fasilitas_list',  pkg.fasilitas);
    populateList('edit_corp_makanan_list',     pkg.makanan);
    populateList('edit_corp_catatan_list',     pkg.catatan);

    const existingImages = Array.isArray(pkg.gambar) ? pkg.gambar : (pkg.gambar ? [pkg.gambar] : []);
    window.currentEditCorpImages = existingImages.map(url => ({
        type: 'existing',
        url: formatImgUrl(url)
    }));
    renderEditCorpImagePreviews();

    document.getElementById('modalEditCorporate').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
};
window.closeModalEditCorp = function() {
    document.getElementById('modalEditCorporate').classList.add('hidden');
    document.body.style.overflow = '';
};

/* ── Trigger Simpan Edit (dengan Konfirmasi Pop-up) ───── */
window.submitEditCorp = function() {
    const id    = document.getElementById('edit_corp_id').value;
    const judul = document.getElementById('edit_corp_judul').value.trim();
    const jenis = document.getElementById('edit_corp_jenis').value;
    const ja    = document.getElementById('edit_corp_jenis_akomodasi').value;
    const accomIds = getSelectedAccomIds('edit_corp_accommodation_list');

    if (!judul || !jenis) { showCorpToast('Judul dan jenis wajib diisi.', false); return; }
    if (!accomIds.length) { showCorpToast('Pilih minimal 1 unit akomodasi.', false); return; }

    openConfirmSaveCorp({
        title: 'Simpan Perubahan Paket?',
        desc: `Apakah Anda yakin ingin menyimpan perubahan pada paket <strong>"${judul}"</strong>?`,
        btnText: 'Ya, Simpan Perubahan',
        onConfirm: executeSubmitEditCorp
    });
};

/* ── Eksekusi Simpan Edit ─────────────────────────────── */
async function executeSubmitEditCorp() {
    const btnConfirm = document.getElementById('btnProceedSaveCorp');
    const btnForm = document.getElementById('btnSubmitEditCorp');
    const origConfirmHTML = btnConfirm.innerHTML;
    const origFormHTML = btnForm.innerHTML;

    btnConfirm.disabled = true;
    btnConfirm.classList.add('opacity-75', 'cursor-not-allowed');
    btnConfirm.innerHTML = '<iconify-icon icon="lucide:loader-2" class="animate-spin text-base"></iconify-icon> Menyimpan...';

    btnForm.disabled = true;
    btnForm.classList.add('opacity-70', 'cursor-not-allowed');
    btnForm.innerHTML = '<iconify-icon icon="lucide:loader-2" class="animate-spin text-base"></iconify-icon> Mengupload & Menyimpan... Mohon Tunggu';

    const id    = document.getElementById('edit_corp_id').value;
    const judul = document.getElementById('edit_corp_judul').value.trim();
    const jenis = document.getElementById('edit_corp_jenis').value;
    const ja    = document.getElementById('edit_corp_jenis_akomodasi').value;
    const accomIds = getSelectedAccomIds('edit_corp_accommodation_list');

    const formData = new FormData();
    formData.append('_method', 'PUT');
    formData.append('judul', judul);
    formData.append('jenis', jenis);
    formData.append('jenis_akomodasi', ja);
    formData.append('max_orang', parseInt(document.getElementById('edit_corp_max_orang').value) || 150);
    formData.append('harga_weekday', parseFloat(document.getElementById('edit_corp_harga_weekday').value) || 0);
    formData.append('harga_weekend', parseFloat(document.getElementById('edit_corp_harga_weekend').value) || 0);
    formData.append('harga_highseason', parseFloat(document.getElementById('edit_corp_harga_highseason').value) || 0);

    accomIds.forEach(id => formData.append('accommodation_ids[]', id));
    getListValues('edit_corp_fasilitas_list').forEach(val => formData.append('fasilitas[]', val));
    getListValues('edit_corp_makanan_list').forEach(val => formData.append('makanan[]', val));
    getListValues('edit_corp_catatan_list').forEach(val => formData.append('catatan[]', val));

    if (window.currentEditCorpImages && window.currentEditCorpImages.length > 0) {
        let newFileCounter = 0;
        window.currentEditCorpImages.forEach(imgObj => {
            if (imgObj.type === 'existing') {
                formData.append('existing_gambar[]', imgObj.url);
                formData.append('images_order[]', 'existing:' + imgObj.url);
            } else if (imgObj.type === 'new' && imgObj.file) {
                formData.append('gambar[]', imgObj.file);
                formData.append('images_order[]', 'new:' + newFileCounter);
                newFileCounter++;
            }
        });
    }

    try {
        const res = await fetch(`/admin/corporate/${id}`, {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            },
            body: formData,
        });
        const json = await res.json();
        if (res.ok && json.success) {
            closeConfirmSaveCorp();
            closeModalEditCorp();
            showCorpToast(json.message);
            setTimeout(() => location.reload(), 1200);
        } else { 
            closeConfirmSaveCorp();
            showCorpToast(json.message || 'Terjadi kesalahan.', false); 
            btnForm.innerHTML = origFormHTML;
            btnForm.disabled = false;
            btnForm.classList.remove('opacity-70', 'cursor-not-allowed');
        }
    } catch(e) { 
        console.error(e);
        closeConfirmSaveCorp();
        showCorpToast('Gagal terhubung ke server.', false); 
        btnForm.innerHTML = origFormHTML;
        btnForm.disabled = false;
        btnForm.classList.remove('opacity-70', 'cursor-not-allowed');
    }
};

/* ── Modal Hapus ──────────────────────────────────────── */
window.openModalDeleteCorp = function(id, name) {
    document.getElementById('delete_corp_id').value = id;
    document.getElementById('delete_corp_name').textContent = name;
    document.getElementById('modalDeleteCorporate').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
};
window.closeModalDeleteCorp = function() {
    document.getElementById('modalDeleteCorporate').classList.add('hidden');
    document.body.style.overflow = '';
};

window.submitDeleteCorp = async function() {
    const id = document.getElementById('delete_corp_id').value;
    try {
        const res = await fetch(`/admin/corporate/${id}`, {
            method: 'DELETE',
            headers: { 
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json'
            },
        });
        const json = await res.json();
        if (res.ok && json.success) {
            closeModalDeleteCorp();
            showCorpToast(json.message);
            setTimeout(() => location.reload(), 1200);
        } else { showCorpToast(json.message || 'Terjadi kesalahan.', false); }
    } catch(e) { 
        console.error(e);
        showCorpToast('Gagal terhubung ke server.', false); 
    }
};

    // ── Blocked/Libur Paket Logic ──────────────────────────────
    let liburPaketFp = null;
    let pendingLiburPaketCallback = null;
    window.currentLiburPaketDates = null;
    window.currentLiburPaketIds = null;

    window.checkIsCurrentlyLiburCorp = function(pkg) {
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

        const specificBlocked = pkg.blocked_dates || [];
        for (let sb of specificBlocked) {
            if (sb.dates) {
                const datesArr = typeof sb.dates === 'string' ? sb.dates.split(',').map(d => d.trim()) : (Array.isArray(sb.dates) ? sb.dates : []);
                if (datesArr.includes(todayStr)) return true;
            }
        }

        return false;
    };

    window.hasBlockedPeriodsCorp = function(pkg) {
        const globalLibur = (DATE_SETTINGS || []).filter(d => d.type === 'libur_landeuh');
        const specificLibur = pkg.blocked_dates || [];
        return globalLibur.length > 0 || specificLibur.length > 0;
    };

    window.openModalListLiburCorp = function(id) {
        const pkg = CORP_DATA.find(d => d.id === id);
        if (!pkg) return;
        const html = renderBlockedPeriodsHtml(pkg);
        document.getElementById('modalListLiburCorpTitle').innerText = `Tanggal Libur/Blokir: ${pkg.judul}`;
        document.getElementById('modalListLiburCorpContent').innerHTML = html || '<p class="text-sm text-stone-500">Tidak ada jadwal libur/blokir.</p>';
        document.getElementById('modalListLiburCorp').classList.remove('hidden');
    };

    window.closeModalListLiburCorp = function() {
        document.getElementById('modalListLiburCorp').classList.add('hidden');
    };

    window.renderBlockedPeriodsHtml = function(pkg) {
        const globalLibur = (DATE_SETTINGS || []).filter(d => d.type === 'libur_landeuh');
        const specificLibur = pkg.blocked_dates || [];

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
                category: sl.category || pkg.jenis_akomodasi || '',
                name: sl.name,
                dates: datesVal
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
                } else {
                    const safeCat = String(lib.category || '').replace(/"/g, '&quot;');
                    const catTag = lib.category ? ` (${lib.category})` : '';
                    deleteBtn = `
                        <button type="button" data-corp-del-libur="${pkg.id}" data-lib-id="${lib.id}" data-lib-cat="${safeCat}" 
                                class="w-6 h-6 rounded-lg bg-red-100 hover:bg-red-200 text-red-600 flex items-center justify-center transition shrink-0">
                            <iconify-icon icon="lucide:trash" class="text-xs"></iconify-icon>
                        </button>
                    `;
                    return `
                        <div class="flex items-center justify-between gap-2 p-2 rounded-xl bg-red-50 border border-red-150 text-red-700 text-[10px] font-semibold w-full">
                            <span>🚫 Libur Paket${catTag}: <strong>${lib.name}</strong> (${lib.rangeLabel})</span>
                            ${deleteBtn}
                        </div>
                    `;
                }
            }).join('');

            return `
            <div class="border border-stone-200/60 rounded-xl overflow-hidden bg-white/40 shadow-sm mt-1.5">
                <div class="px-3 py-2 bg-stone-50/80 cursor-pointer flex justify-between items-center hover:bg-stone-100 transition" data-corp-accordion="1">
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

    const LIBUR_PACKAGE_OPTIONS = [
        { value: 'Cabin', label: 'Paket Cabin' },
        { value: 'Glamping', label: 'Paket Glamping (VIP & Reguler)' },
    ];

    function getCorpPackageCategory(pkg) {
        const ja = String(pkg?.jenis_akomodasi || '').trim().toLowerCase();
        if (ja.includes('cabin')) return 'Cabin';
        if (ja.includes('glamping')) return 'Glamping';
        const j = String(pkg?.jenis || '').trim().toLowerCase();
        if (j.includes('cabin')) return 'Cabin';
        if (j.includes('glamping')) return 'Glamping';
        return '';
    }

    let pendingLiburAlertFocusId = null;

    window.showLiburPaketAlert = function({ title = 'Data Belum Lengkap', message = '', type = 'warning', focusId = null, btnText = 'Mengerti, Lengkapi' } = {}) {
        const modal = document.getElementById('modalLiburPaketAlert');
        const box = document.getElementById('liburPaketAlertBox');
        const bar = document.getElementById('liburPaketAlertBar');
        const iconWrap = document.getElementById('liburPaketAlertIconWrap');
        const iconEl = document.getElementById('liburPaketAlertIcon');
        const titleEl = document.getElementById('liburPaketAlertTitle');
        const msgEl = document.getElementById('liburPaketAlertMsg');
        const btnTextEl = document.getElementById('liburPaketAlertBtnText');

        const isError = type === 'error';
        bar.className = isError
            ? 'h-1.5 w-full bg-gradient-to-r from-red-500 via-rose-500 to-red-600'
            : 'h-1.5 w-full bg-gradient-to-r from-amber-400 via-orange-500 to-red-500';
        iconWrap.className = isError
            ? 'w-16 h-16 bg-red-100/90 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner ring-4 ring-red-50'
            : 'w-16 h-16 bg-amber-100/90 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner ring-4 ring-amber-50';
        iconEl.setAttribute('icon', isError ? 'lucide:x-circle' : 'lucide:alert-triangle');

        titleEl.textContent = title;
        msgEl.textContent = message;
        btnTextEl.textContent = btnText;
        pendingLiburAlertFocusId = focusId;

        // Re-trigger entry animation cleanly
        box.classList.remove('animate-[modalIn_0.22s_ease-out_forwards]');
        void box.offsetWidth;
        box.classList.add('animate-[modalIn_0.22s_ease-out_forwards]');

        modal.classList.remove('hidden');
        document.getElementById('btnCloseLiburPaketAlert')?.focus();
    };

    window.closeLiburPaketAlert = function() {
        const modal = document.getElementById('modalLiburPaketAlert');
        if (!modal || modal.classList.contains('hidden')) return;
        modal.classList.add('hidden');
        if (pendingLiburAlertFocusId) {
            const target = document.getElementById(pendingLiburAlertFocusId);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                target.focus?.();
            }
            pendingLiburAlertFocusId = null;
        }
    };

    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Escape') return;

        const alertModal = document.getElementById('modalLiburPaketAlert');
        if (alertModal && !alertModal.classList.contains('hidden')) {
            closeLiburPaketAlert();
            return;
        }
        const adminAlertModal = document.getElementById('modalAdminAlert');
        if (adminAlertModal && !adminAlertModal.classList.contains('hidden')) return;

        const liburPaketModal = document.getElementById('modalLiburkanPaket');
        if (liburPaketModal && !liburPaketModal.classList.contains('hidden')) {
            if (liburPaketFp && liburPaketFp.isOpen) {
                e.stopPropagation();
                liburPaketFp.close();
                return;
            }
            closeLiburPaketModal();
            return;
        }
        const listLiburCorpModal = document.getElementById('modalListLiburCorp');
        if (listLiburCorpModal && !listLiburCorpModal.classList.contains('hidden')) {
            closeModalListLiburCorp();
        }
    }, true);

    function clearLiburPaketFieldError(field) {
        const errEl = document.getElementById(`liburPaket_${field}_err`);
        if (errEl) {
            errEl.classList.add('hidden');
            const span = errEl.querySelector('span');
            if (span) span.textContent = '';
        }
        if (field === 'categories') {
            const box = document.getElementById('liburPaketCheckboxes');
            box?.classList.remove('border-red-400', 'ring-2', 'ring-red-200', 'libur-field-shake');
            box?.classList.add('border-stone-200');
        } else if (field === 'name') {
            const input = document.getElementById('liburPaket_name');
            input?.classList.remove('border-red-400', 'ring-2', 'ring-red-200', 'libur-field-shake');
            input?.classList.add('border-stone-200');
        } else if (field === 'dates') {
            const btn = document.getElementById('btnOpenKalenderLiburPaket');
            btn?.classList.remove('ring-2', 'ring-red-300', 'border-red-500', 'libur-field-shake');
            btn?.classList.add('border-red-300');
        }
    }

    function clearLiburPaketErrors() {
        ['categories', 'name', 'dates'].forEach(clearLiburPaketFieldError);
    }

    function setLiburPaketFieldError(field, message) {
        const errEl = document.getElementById(`liburPaket_${field}_err`);
        if (errEl) {
            const span = errEl.querySelector('span');
            if (span) span.textContent = message;
            errEl.classList.remove('hidden');
        }
        let targetEl = null;
        if (field === 'categories') {
            targetEl = document.getElementById('liburPaketCheckboxes');
            targetEl?.classList.remove('border-stone-200');
            targetEl?.classList.add('border-red-400', 'ring-2', 'ring-red-200');
        } else if (field === 'name') {
            targetEl = document.getElementById('liburPaket_name');
            targetEl?.classList.remove('border-stone-200');
            targetEl?.classList.add('border-red-400', 'ring-2', 'ring-red-200');
        } else if (field === 'dates') {
            targetEl = document.getElementById('btnOpenKalenderLiburPaket');
            targetEl?.classList.remove('border-red-300');
            targetEl?.classList.add('border-red-500', 'ring-2', 'ring-red-300');
        }
        if (targetEl) {
            targetEl.classList.remove('libur-field-shake');
            void targetEl.offsetWidth;
            targetEl.classList.add('libur-field-shake');
        }
    }

    window.openModalLiburkanPaket = function() {
        clearLiburPaketErrors();
        const checkboxes = document.getElementById('liburPaketCheckboxes');
        checkboxes.innerHTML = LIBUR_PACKAGE_OPTIONS.map(opt => `
            <label class="flex items-center gap-2.5 cursor-pointer text-stone-700 hover:text-[#3a523a] text-xs font-semibold py-1 px-1 rounded-lg transition">
                <input type="checkbox" name="libur_pkg_categories[]" value="${opt.value}" class="rounded border-stone-300 text-red-600 focus:ring-red-500 w-4 h-4 cursor-pointer shrink-0">
                <span>${opt.label}</span>
            </label>
        `).join('');

        const formWrap = document.getElementById('liburPaketFormWrap');
        const btnCal = document.getElementById('btnOpenKalenderLiburPaket');
        const datesInput = document.getElementById('liburPaket_dates');
        const nameInput = document.getElementById('liburPaket_name');
        nameInput.value = '';
        nameInput.oninput = () => clearLiburPaketFieldError('name');

        const btnSave = document.getElementById('btnSaveLiburPaket');
        btnSave.disabled = false;
        btnSave.innerHTML = '<iconify-icon icon="lucide:check" class="text-base" aria-hidden="true"></iconify-icon> Terapkan Libur';
        const btnSaveCleared = document.getElementById('btnSaveAfterLiburPaketConflictsCleared');
        btnSaveCleared.disabled = false;
        btnSaveCleared.innerHTML = 'Konflik Bersih, Simpan Libur';

        window.LandeuhHolidayModalHelper.renderDatePickerButton({
            buttonEl: btnCal,
            inputEl: datesInput,
            dateStr: '',
            emptyLabel: 'Pilih Tanggal Blokir',
            theme: 'red',
        });

        if (liburPaketFp) liburPaketFp.destroy();
        liburPaketFp = flatpickr("#btnOpenKalenderLiburPaket", {
            mode: "multiple",
            minDate: "today",
            onOpen: function(selectedDates, dateStr, instance) {
                window.LandeuhHolidayModalHelper.repositionCalendar(instance, formWrap);
            },
            onChange: function(selectedDates, dateStr, instance) {
                const sorted = window.LandeuhHolidayModalHelper.renderDatePickerButton({
                    buttonEl: btnCal,
                    inputEl: datesInput,
                    dateStr: dateStr,
                    emptyLabel: 'Pilih Tanggal Blokir',
                    theme: 'red',
                });
                if (sorted.length > 0) clearLiburPaketFieldError('dates');
                window.LandeuhHolidayModalHelper.repositionCalendar(instance, formWrap);
            }
        });
        window.LandeuhHolidayModalHelper.bindScrollableCalendar(formWrap, () => liburPaketFp);

        formWrap.classList.remove('hidden');
        formWrap.scrollTop = 0;
        document.getElementById('liburPaketConflictWrap').classList.add('hidden');
        btnSave.classList.remove('hidden');
        btnSaveCleared.classList.add('hidden');
        pendingLiburPaketCallback = null;

        document.getElementById('modalLiburkanPaket').classList.remove('hidden');
    };

    window.closeLiburPaketModal = function() {
        if (liburPaketFp) { liburPaketFp.close(); liburPaketFp.destroy(); liburPaketFp = null; }
        document.getElementById('modalLiburkanPaket').classList.add('hidden');
        pendingLiburPaketCallback = null;
    };

    window.submitLiburPaket = function() {
        clearLiburPaketErrors();

        const checkedBoxes = document.querySelectorAll('input[name="libur_pkg_categories[]"]:checked');
        const selectedCategories = Array.from(checkedBoxes).map(cb => cb.value);
        const corporatePackageIds = CORP_DATA
            .filter(pkg => selectedCategories.includes(getCorpPackageCategory(pkg)))
            .map(pkg => parseInt(pkg.id));
        const name = document.getElementById('liburPaket_name').value.trim();
        const dates = document.getElementById('liburPaket_dates').value.trim();

        const missingMessages = [];
        let firstFocusId = null;

        if (selectedCategories.length === 0) {
            const msg = 'Pilih minimal satu paket yang akan diliburkan.';
            setLiburPaketFieldError('categories', msg);
            missingMessages.push(msg);
            if (!firstFocusId) firstFocusId = 'liburPaketCheckboxes';
        } else if (corporatePackageIds.length === 0) {
            const msg = 'Tidak ditemukan paket corporate yang sesuai dengan pilihan tersebut.';
            setLiburPaketFieldError('categories', msg);
            missingMessages.push(msg);
            if (!firstFocusId) firstFocusId = 'liburPaketCheckboxes';
        }

        if (!name) {
            const msg = 'Masukkan nama periode atau alasan libur.';
            setLiburPaketFieldError('name', msg);
            missingMessages.push(msg);
            if (!firstFocusId) firstFocusId = 'liburPaket_name';
        }

        if (!dates) {
            const msg = 'Pilih tanggal libur terlebih dahulu.';
            setLiburPaketFieldError('dates', msg);
            missingMessages.push(msg);
            if (!firstFocusId) firstFocusId = 'btnOpenKalenderLiburPaket';
        }

        if (missingMessages.length > 0) {
            showLiburPaketAlert({
                title: 'Data Belum Lengkap',
                message: missingMessages.length === 1
                    ? missingMessages[0]
                    : 'Mohon lengkapi bagian yang ditandai merah sebelum menerapkan libur.',
                type: 'warning',
                focusId: firstFocusId,
                btnText: 'Mengerti, Lengkapi'
            });
            return;
        }

        const proceedSave = () => {
            const btn = document.getElementById('btnSaveLiburPaket');
            const btnCleared = document.getElementById('btnSaveAfterLiburPaketConflictsCleared');
            btn.disabled = true;
            btn.innerHTML = '<iconify-icon icon="lucide:loader-2" class="animate-spin"></iconify-icon> Memproses...';
            btnCleared.disabled = true;
            btnCleared.innerHTML = '<iconify-icon icon="lucide:loader-2" class="animate-spin"></iconify-icon> Menyimpan...';

            fetch('/admin/corporate/blocked-dates', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({
                    action: 'create',
                    categories: selectedCategories,
                    corporate_package_ids: corporatePackageIds,
                    name: name,
                    dates: dates
                })
            })
            .then(async res => {
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.success) {
                    window.location.reload();
                } else {
                    btn.disabled = false;
                    btn.innerHTML = '<iconify-icon icon="lucide:check" class="text-base"></iconify-icon> Terapkan Libur';
                    btnCleared.disabled = false;
                    btnCleared.innerHTML = 'Konflik Bersih, Simpan Libur';
                    showLiburPaketAlert({
                        title: 'Gagal Menyimpan',
                        message: data.message || `Terjadi kesalahan (HTTP ${res.status}) saat menyimpan jadwal libur.`,
                        type: 'error',
                        btnText: 'Tutup'
                    });
                }
            })
            .catch(err => {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = '<iconify-icon icon="lucide:check" class="text-base"></iconify-icon> Terapkan Libur';
                btnCleared.disabled = false;
                btnCleared.innerHTML = 'Konflik Bersih, Simpan Libur';
                showLiburPaketAlert({
                    title: 'Kesalahan Jaringan',
                    message: 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda lalu coba lagi.',
                    type: 'error',
                    btnText: 'Tutup'
                });
            });
        };

        if (pendingLiburPaketCallback) {
            proceedSave();
            return;
        }

        fetch('/admin/tanggal/check-conflicts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({
                dates: dates,
                corporate_package_ids: corporatePackageIds,
                corporate_categories: selectedCategories
            })
        })
        .then(async res => {
            const data = await res.json().catch(() => null);
            if (!res.ok || !data) {
                throw new Error(data?.message || `HTTP ${res.status}`);
            }
            if (data.conflicts && data.conflicts.length > 0) {
                showLiburPaketConflict(data.conflicts, dates, corporatePackageIds, selectedCategories, proceedSave);
            } else {
                proceedSave();
            }
        })
        .catch(err => {
            console.error(err);
            showLiburPaketAlert({
                title: 'Gagal Memeriksa Konflik',
                message: 'Terjadi gangguan saat memeriksa konflik pesanan. Silakan coba lagi.',
                type: 'error',
                btnText: 'Tutup'
            });
        });
    };

    function showLiburPaketConflict(conflicts, datesStr, corporatePackageIds, selectedCategories, onClearCallback) {
        pendingLiburPaketCallback = onClearCallback;
        window.currentLiburPaketDates = datesStr;
        window.currentLiburPaketIds = corporatePackageIds;
        window.currentLiburPaketCategories = selectedCategories;

        renderLiburPaketConflictsList(conflicts);

        document.getElementById('liburPaketFormWrap').classList.add('hidden');
        document.getElementById('liburPaketConflictWrap').classList.remove('hidden');
        document.getElementById('btnSaveLiburPaket').classList.add('hidden');
        document.getElementById('btnSaveAfterLiburPaketConflictsCleared').classList.remove('hidden');
        document.getElementById('btnSaveAfterLiburPaketConflictsCleared').disabled = conflicts.length > 0;
    }

    function renderLiburPaketConflictsList(conflicts) {
        const container = document.getElementById('liburPaketConflictList');
        const saveBtn = document.getElementById('btnSaveAfterLiburPaketConflictsCleared');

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
            prefix: 'corp',
            pendingBlockedDates: window.currentLiburPaketDates,
            waReason: 'paket/kawasan tersebut sedang diliburkan',
            onRefresh: recheckLiburPaketConflicts,
            onAlert: (type, title, message) => showAdminAlertModal({ type, title, message }),
        })).join('');
    }

    function recheckLiburPaketConflicts() {
        const dates = window.currentLiburPaketDates;
        const corporatePackageIds = window.currentLiburPaketIds;
        const corporateCategories = window.currentLiburPaketCategories || [];

        fetch('/admin/tanggal/check-conflicts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({
                dates: dates,
                corporate_package_ids: corporatePackageIds,
                corporate_categories: corporateCategories
            })
        })
        .then(res => res.json())
        .then(data => {
            renderLiburPaketConflictsList(data.conflicts);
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

    window.deleteBlockedPeriodCorp = function(corporatePackageId, blockId, category = '') {
        const targetLabel = category ? `seluruh paket corporate ${category}` : 'paket corporate';
        if (!confirm(`Apakah Anda yakin ingin membuka kembali ${targetLabel} pada periode libur ini?`)) return;

        fetch('/admin/corporate/blocked-dates', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({
                action: 'delete',
                corporate_package_id: corporatePackageId,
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
                    message: data.message || 'Gagal menghapus periode libur.'
                });
            }
        })
        .catch(err => {
            console.error(err);
            showAdminAlertModal({
                type: 'error',
                title: 'Kesalahan Jaringan',
                message: 'Terjadi kesalahan jaringan saat menghapus jadwal libur.'
            });
        });
    };

/* ── Init ─────────────────────────────────────────────── */
applyCorpFilter(true);

document.getElementById('btnOpenLiburkanPaket')?.addEventListener('click', () => window.openModalLiburkanPaket());
document.getElementById('btnOpenTambahCorp')?.addEventListener('click', () => window.openModalTambahCorp());
document.getElementById('lightbox')?.addEventListener('click', (e) => window.closeLightbox(e));
document.getElementById('btnCloseCorpLightbox')?.addEventListener('click', () => window.closeLightbox());
document.getElementById('lbBtnPrev')?.addEventListener('click', () => window.lbPrev());
document.getElementById('lbBtnNext')?.addEventListener('click', () => window.lbNext());

document.getElementById('modalConfirmSaveCorp')?.addEventListener('click', function(e) {
    if (e.target === this) window.closeConfirmSaveCorp();
});
document.getElementById('btnCancelConfirmSaveCorp')?.addEventListener('click', () => window.closeConfirmSaveCorp());
document.getElementById('btnProceedSaveCorp')?.addEventListener('click', () => window.proceedSaveCorpAction());
document.getElementById('btnCancelDeleteCorp')?.addEventListener('click', () => window.closeModalDeleteCorp());
document.getElementById('btnSubmitDeleteCorp')?.addEventListener('click', () => window.submitDeleteCorp());

document.getElementById('btnCloseEditCorpTop')?.addEventListener('click', () => window.closeModalEditCorp());
document.getElementById('btnAddEditFasilitas')?.addEventListener('click', () => window.addFasilitasRow('edit'));
document.getElementById('btnAddEditMakanan')?.addEventListener('click', () => window.addMakananRow('edit'));
document.getElementById('btnAddEditCatatan')?.addEventListener('click', () => window.addCatatanRow('edit'));
document.getElementById('edit_corp_gambar')?.addEventListener('change', (e) => window.handleEditCorpGambarChange(e));
document.getElementById('btnCancelEditCorp')?.addEventListener('click', () => window.closeModalEditCorp());
document.getElementById('btnSubmitEditCorp')?.addEventListener('click', () => window.submitEditCorp());

document.getElementById('btnCloseTambahCorpTop')?.addEventListener('click', () => window.closeModalTambahCorp());
document.getElementById('btnAddTambahFasilitas')?.addEventListener('click', () => window.addFasilitasRow('tambah'));
document.getElementById('btnAddTambahMakanan')?.addEventListener('click', () => window.addMakananRow('tambah'));
document.getElementById('btnAddTambahCatatan')?.addEventListener('click', () => window.addCatatanRow('tambah'));
document.getElementById('tambah_corp_gambar')?.addEventListener('change', (e) => window.handleTambahCorpGambarChange(e));
document.getElementById('btnCancelTambahCorp')?.addEventListener('click', () => window.closeModalTambahCorp());
document.getElementById('btnSubmitTambahCorp')?.addEventListener('click', () => window.submitTambahCorp());

document.getElementById('btnCloseLiburPaketTop')?.addEventListener('click', () => window.closeLiburPaketModal());
document.getElementById('btnCancelLiburPaket')?.addEventListener('click', () => window.closeLiburPaketModal());
document.getElementById('btnSaveLiburPaket')?.addEventListener('click', () => window.submitLiburPaket());
document.getElementById('btnSaveAfterLiburPaketConflictsCleared')?.addEventListener('click', () => window.submitLiburPaket());
document.getElementById('modalLiburPaketAlert')?.addEventListener('click', function(e) {
    if (e.target === this) window.closeLiburPaketAlert();
});
document.getElementById('btnCloseLiburPaketAlert')?.addEventListener('click', () => window.closeLiburPaketAlert());
document.getElementById('liburPaketCheckboxes')?.addEventListener('change', function(e) {
    if (e.target && e.target.name === 'libur_pkg_categories[]' && typeof window.clearLiburPaketFieldError === 'function') {
        window.clearLiburPaketFieldError('categories');
    }
});

document.getElementById('modalListLiburCorp')?.addEventListener('click', function(e) {
    if (e.target === this) window.closeModalListLiburCorp();
});
document.getElementById('btnCloseListLiburCorp')?.addEventListener('click', () => window.closeModalListLiburCorp());

document.addEventListener('click', function(e) {
    const dynDel = e.target.closest('[data-corp-dyn-del]');
    if (dynDel) {
        dynDel.closest('div')?.remove();
        return;
    }
    const accHead = e.target.closest('[data-corp-accordion]');
    if (accHead) {
        accHead.nextElementSibling?.classList.toggle('hidden');
        accHead.querySelector('.chevron')?.classList.toggle('rotate-180');
        return;
    }
    const lbTarget = e.target.closest('[data-corp-lightbox]');
    if (lbTarget) {
        window.openCorpLightbox(Number(lbTarget.getAttribute('data-corp-lightbox')));
        return;
    }
    const liburListBtn = e.target.closest('[data-corp-libur-list]');
    if (liburListBtn) {
        window.openModalListLiburCorp(Number(liburListBtn.getAttribute('data-corp-libur-list')));
        return;
    }
    const collapseBtn = e.target.closest('[data-corp-collapse]');
    if (collapseBtn) {
        window.toggleCollapseCorp(Number(collapseBtn.getAttribute('data-corp-collapse')));
        return;
    }
    const kalBtn = e.target.closest('[data-corp-kalender]');
    if (kalBtn) {
        window.openKalenderModalCorp(Number(kalBtn.getAttribute('data-corp-kalender')));
        return;
    }
    const editBtn = e.target.closest('[data-corp-edit]');
    if (editBtn) {
        window.openModalEditCorp(Number(editBtn.getAttribute('data-corp-edit')));
        return;
    }
    const delBtn = e.target.closest('[data-corp-delete]');
    if (delBtn) {
        const id = Number(delBtn.getAttribute('data-corp-delete'));
        const pkg = CORP_DATA.find(x => x.id === id);
        window.openModalDeleteCorp(id, pkg ? pkg.judul : '');
        return;
    }
    const navBtn = e.target.closest('[data-corp-nav]');
    if (navBtn && !navBtn.disabled) {
        window.corpNav(Number(navBtn.getAttribute('data-corp-nav')));
        return;
    }
    const delLiburBtn = e.target.closest('[data-corp-del-libur]');
    if (delLiburBtn) {
        window.deleteBlockedPeriodCorp(
            Number(delLiburBtn.getAttribute('data-corp-del-libur')),
            delLiburBtn.getAttribute('data-lib-id') || '',
            delLiburBtn.getAttribute('data-lib-cat') || ''
        );
    }
});
</script>

{{-- MODAL LIST LIBUR --}}
<div id="modalListLiburCorp" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm p-3 sm:p-4 hidden" role="dialog" aria-modal="true" aria-labelledby="modalListLiburCorpTitle">
    <div class="relative w-full max-w-lg bg-[#fdf6e3] rounded-2xl sm:rounded-3xl shadow-2xl border border-amber-200/60 overflow-hidden animate-[modalIn_0.25s_ease-out_forwards] max-h-[92dvh] flex flex-col corp-modal-serif">
        <div class="h-1.5 w-full shrink-0 bg-gradient-to-r from-red-400 via-rose-500 to-red-600"></div>
        <div class="shrink-0 flex items-center justify-between gap-3 px-5 sm:px-6 pt-5 pb-3 border-b border-amber-200/50">
            <h2 class="text-lg font-bold text-stone-900 tracking-tight" id="modalListLiburCorpTitle">Tanggal Libur/Blokir</h2>
            <button type="button" id="btnCloseListLiburCorp" aria-label="Tutup daftar tanggal libur" class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-stone-600 hover:bg-stone-200/70 hover:text-stone-900 transition shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="flex-1 min-h-0 px-5 sm:px-6 pt-3 pb-6 overflow-y-auto custom-scrollbar font-sans" id="modalListLiburCorpContent">
            <!-- Content injected here -->
        </div>
    </div>
</div>
@endpush
@endsection
