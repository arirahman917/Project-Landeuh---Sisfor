@extends('layouts.admin')
@section('content')

{{-- ============================================================
     PENENTUAN TANGGAL — Weekday / Weekend / Highseason
     ============================================================ --}}

<div id="modalEditTanggal"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm p-3 sm:p-4 hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalTglTitle"
>
    <div class="relative w-full max-w-xl bg-[#fdf6e3] rounded-2xl sm:rounded-3xl shadow-2xl border border-amber-200/60
                animate-[modalIn_0.25s_ease-out_forwards] max-h-[92dvh] flex flex-col overflow-hidden tgl-modal-serif">
        <div class="h-1 w-full shrink-0 rounded-t-3xl bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-600"></div>
        <div class="shrink-0 flex items-start sm:items-center justify-between gap-3 px-5 sm:px-8 pt-5 sm:pt-7 pb-3.5 border-b border-amber-200/50">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-stone-900 tracking-tight" id="modalTglTitle">Edit Tanggal</h2>
                <p class="text-xs text-stone-600 mt-0.5 font-sans" id="modalTglSubtitle">Perbarui daftar tanggal</p>
            </div>
            <button type="button" id="btnCloseTglTop" class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-stone-600 hover:bg-stone-200/70 hover:text-stone-900 transition shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2d4a2d]" aria-label="Tutup Modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <input type="hidden" id="editTgl_key">
        <input type="hidden" id="editTgl_idx">
        <div id="editTglFormWrap" class="flex-1 min-h-0 overflow-y-auto custom-scrollbar px-5 sm:px-8 pt-4 sm:pt-5 pb-4 font-sans">
            <div id="editTgl_nameWrap" class="mb-4 hidden">
                <label for="editTgl_name" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Nama Periode</label>
                <input type="text" id="editTgl_name"
                    class="w-full px-4 py-2.5 rounded-xl border border-stone-200 bg-white text-stone-800 text-sm placeholder-stone-400
                           focus:outline-none focus:ring-2 focus:ring-amber-600 focus:border-amber-600 transition"/>
            </div>
            
            <label for="editTgl_nonDates" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Teks Manual (Opsional)</label>
            <div id="editTgl_nonDatesWrap" class="mb-4 flex items-center gap-2.5 w-full px-4 sm:px-5 py-3.5 rounded-2xl border-2 border-dashed border-amber-300 bg-amber-50/50 hover:bg-amber-100/50 focus-within:bg-amber-50/90 focus-within:border-amber-400 focus-within:ring-2 focus-within:ring-amber-300/60 transition shadow-sm cursor-text">
                <iconify-icon icon="lucide:pencil" class="text-lg sm:text-xl text-amber-800 shrink-0 pointer-events-none" aria-hidden="true"></iconify-icon>
                <input type="text" id="editTgl_nonDates"
                    class="w-full bg-transparent text-amber-900 placeholder:text-amber-800/70 text-xs sm:text-base font-bold placeholder:font-normal leading-6 focus:outline-none"
                    placeholder="Misal: Jum'at, Sabtu (Pisahkan dengan koma)"/>
            </div>

            <label for="btnOpenKalender" class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Pilih Tanggal</label>
            <div class="mb-5">
                <input type="text" id="editTgl_dates" class="hidden">
                <button type="button" id="btnOpenKalender"
                    class="w-full min-h-[48px] px-4 sm:px-5 py-3.5 rounded-2xl border-2 border-dashed border-amber-400 bg-amber-50/60 hover:bg-amber-100/70 text-amber-800 font-bold flex items-center justify-center gap-2 transition shadow-xs active:scale-[0.99] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-700">
                    <iconify-icon icon="lucide:calendar-plus" class="text-xl shrink-0" aria-hidden="true"></iconify-icon>
                    <span>Pilih Tanggal</span>
                </button>
            </div>

            <label class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Preview Tanggal Terpilih</label>
            <div id="editTgl_preview" class="p-4 rounded-xl bg-white border border-stone-200 min-h-[60px] text-sm text-stone-700">
                <!-- Preview formatDatesGrouped -->
            </div>
        </div>
        <div class="shrink-0 flex flex-wrap items-center justify-end gap-3 px-5 sm:px-8 pb-5 sm:pb-6 pt-3.5 border-t border-amber-200/60 bg-[#fdf6e3] font-sans">
            <button type="button" id="btnCancelModalTanggal"
                class="min-h-[44px] px-5 sm:px-6 py-2.5 rounded-full text-sm font-semibold text-stone-700 bg-stone-100 hover:bg-stone-200 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-600">Batal</button>
            <button type="button" id="btnSaveModalTanggal"
                class="min-h-[44px] px-6 sm:px-8 py-2.5 rounded-full text-sm font-bold text-white bg-gradient-to-r from-amber-700 to-amber-800
                       hover:from-amber-800 hover:to-amber-900 shadow-lg shadow-amber-900/20 transition-all active:scale-[0.98] flex items-center justify-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-800">
                <iconify-icon icon="lucide:check" class="text-base" aria-hidden="true"></iconify-icon> Selesai
            </button>
        </div>
    </div>
</div>

{{-- ── MODAL KONFLIK PESANAN ────────────────────────────────────────── --}}
<div id="modalKonflikTanggal"
    class="fixed inset-0 z-[110] flex items-center justify-center bg-black/60 backdrop-blur-sm p-3 sm:p-4 hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalKonflikTanggalTitle"
>
    <div class="relative w-full max-w-2xl bg-white rounded-2xl sm:rounded-3xl shadow-2xl border border-stone-200
                animate-[modalIn_0.25s_ease-out_forwards] max-h-[92dvh] flex flex-col overflow-hidden tgl-modal-serif">
        <div class="h-1.5 w-full shrink-0 rounded-t-3xl bg-red-500"></div>
        <div class="shrink-0 flex items-start sm:items-center justify-between gap-3 px-5 sm:px-8 pt-5 pb-3.5 border-b border-stone-100">
            <div>
                <h2 id="modalKonflikTanggalTitle" class="text-lg sm:text-xl font-bold text-stone-900 tracking-tight">Tabrakan Pesanan Ditemukan</h2>
                <p class="text-xs text-stone-600 mt-0.5 font-sans">Selesaikan konflik pesanan di bawah ini sebelum melanjutkan.</p>
            </div>
            <button type="button" id="btnCloseConflictTop" class="min-w-[44px] min-h-[44px] flex items-center justify-center rounded-xl text-stone-600 hover:bg-stone-100 hover:text-stone-900 transition shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-700" aria-label="Tutup Modal">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        
        <div class="flex-1 min-h-0 px-5 sm:px-8 py-5 overflow-y-auto custom-scrollbar font-sans">
            <div class="p-3 bg-red-50 text-red-800 rounded-xl border border-red-200 text-xs font-semibold mb-4 flex items-start gap-2">
                <iconify-icon icon="lucide:triangle-alert" class="text-base shrink-0 mt-0.5" aria-hidden="true"></iconify-icon>
                <p class="leading-relaxed">Tanggal yang dipilih memiliki pesanan aktif. Silakan reschedule/hubungi tamu terlebih dahulu.</p>
            </div>
            <div id="conflictList" class="space-y-3">
                <!-- Conflict items will be rendered dynamically here -->
            </div>
        </div>

        <div class="shrink-0 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 px-5 sm:px-8 pb-5 sm:pb-6 pt-4 border-t border-stone-100 bg-stone-50 rounded-b-3xl font-sans">
            <span class="text-xs text-stone-600 font-medium text-center sm:text-left" id="conflictCountLabel">Tersisa 0 bentrokan</span>
            <div class="flex flex-wrap items-center justify-end gap-3">
                <button type="button" id="btnCancelConflictModal"
                    class="min-h-[44px] px-5 sm:px-6 py-2.5 rounded-full text-sm font-semibold text-stone-700 bg-white border border-stone-200 hover:bg-stone-50 transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-stone-600">Batal</button>
                <button type="button" id="btnForceProceedConflict" disabled
                    class="min-h-[44px] px-6 sm:px-8 py-2.5 rounded-full text-sm font-bold text-white bg-stone-400 cursor-not-allowed transition-all shadow-sm">
                    Simpan & Terapkan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ── MAIN CONTENT ───────────────────────────────────────────── --}}
<div class="bg-[#fdf6e3]/80 backdrop-blur-sm rounded-2xl border border-amber-200/60 shadow-sm overflow-hidden">

    {{-- ── WEEKDAY ─────────────────────────────────────────── --}}
    <div class="flex flex-col gap-3 px-4 sm:px-8 py-5 border-b border-amber-200/40" id="rowWeekday">
        <div class="flex items-center justify-between gap-3">
            <span class="inline-flex items-center px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-bold text-white bg-[#3a523a] shadow-sm whitespace-nowrap">
                Weekday
            </span>
            <button type="button" id="btnEditWeekday"
                class="w-9 h-9 rounded-lg bg-amber-400 hover:bg-amber-500 text-white flex items-center justify-center transition shadow-sm active:scale-95 shrink-0"
                title="Edit Weekday"
                aria-label="Edit Weekday">
                <iconify-icon icon="lucide:pencil" class="text-base"></iconify-icon>
            </button>
        </div>
        <div class="bg-white rounded-xl border border-stone-200 px-4 sm:px-5 py-3.5 sm:py-4 text-sm text-stone-700 leading-relaxed min-h-[60px]" id="weekdayContent">
            Minggu, Senin, Selasa, Rabu, Kamis
        </div>
    </div>

    {{-- ── WEEKEND ─────────────────────────────────────────── --}}
    <div class="flex flex-col gap-3 px-4 sm:px-8 py-5 border-b border-amber-200/40" id="rowWeekend">
        <div class="flex items-center justify-between gap-3">
            <span class="inline-flex items-center px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-bold text-white bg-amber-500 shadow-sm whitespace-nowrap">
                Weekend
            </span>
            <button type="button" id="btnEditWeekend"
                class="w-9 h-9 rounded-lg bg-amber-400 hover:bg-amber-500 text-white flex items-center justify-center transition shadow-sm active:scale-95 shrink-0"
                title="Edit Weekend"
                aria-label="Edit Weekend">
                <iconify-icon icon="lucide:pencil" class="text-base"></iconify-icon>
            </button>
        </div>
        <div class="bg-white rounded-xl border border-stone-200 px-4 sm:px-5 py-3.5 sm:py-4 text-sm text-stone-700 leading-relaxed min-h-[60px]" id="weekendContent">
            —
        </div>
    </div>

    {{-- ── HIGHSEASON ──────────────────────────────────────── --}}
    <div class="px-4 sm:px-8 py-5 sm:py-6">
        <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-3 mb-5">
            <span class="inline-flex items-center px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-bold text-white bg-red-500 shadow-sm whitespace-nowrap">
                Highseason
            </span>
            <button type="button" id="btnAddHighseason"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 sm:px-4 sm:py-2 rounded-lg text-xs font-bold text-[#fdf6e3]
                       bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a]
                       shadow-md transition-all active:scale-[0.98] whitespace-nowrap shrink-0">
                <iconify-icon icon="lucide:plus" class="text-sm shrink-0"></iconify-icon>
                <span>Tambah Periode</span>
            </button>
        </div>
        <div id="highseasonList" class="flex flex-col gap-6"></div>
    </div>

    {{-- ── LIBUR GLOBAL ────────────────────────────────────── --}}
    <div class="px-4 sm:px-8 py-5 sm:py-6 border-t border-amber-200/40">
        <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-3 mb-5">
            <span class="inline-flex items-center px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-bold text-white bg-stone-600 shadow-sm whitespace-nowrap">
                Libur Global
            </span>
            <button type="button" id="btnAddLiburLandeuh"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 sm:px-4 sm:py-2 rounded-lg text-xs font-bold text-[#fdf6e3]
                       bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a]
                       shadow-md transition-all active:scale-[0.98] whitespace-nowrap shrink-0">
                <iconify-icon icon="lucide:plus" class="text-sm shrink-0"></iconify-icon>
                <span>Tambah Periode<span class="hidden sm:inline"> Libur</span></span>
            </button>
        </div>
        <div id="liburLandeuhList" class="flex flex-col gap-6"></div>
    </div>
</div>

<style nonce="{{ $cspNonce ?? '' }}">
.tgl-modal-serif { font-family: 'Georgia', serif; }
@keyframes modalIn {
    from { opacity: 0; transform: scale(0.95) translateY(8px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}
@media (prefers-reduced-motion: reduce) {
    #modalEditTanggal > div,
    #modalKonflikTanggal > div {
        animation: none !important;
    }
}
</style>

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
(function(){
    // ── Data (dari backend) ───────────────────────────────────
    const TANGGAL_DATA = {
        weekday: {
            label: 'Weekday',
            dates: `{!! addslashes($weekday ? $weekday->dates : 'Minggu, Senin, Selasa, Rabu, Kamis') !!}`
        },
        weekend: {
            label: 'Weekend',
            dates: `{!! addslashes($weekend ? $weekend->dates : '') !!}`
        },
        highseason: [
            @foreach($highseason as $hs)
            { name: `{!! addslashes($hs->name) !!}`, dates: `{!! addslashes($hs->dates) !!}` },
            @endforeach
        ],
        libur_landeuh: [
            @foreach($liburLandeuh as $ll)
            { name: `{!! addslashes($ll->name) !!}`, dates: `{!! addslashes($ll->dates) !!}` },
            @endforeach
        ]
    };

    // ── Date Formatter ──────────────────────────────────────────
    function formatDatesGrouped(datesString) {
        if (!datesString) return '<span class="text-stone-400 italic">Kosong</span>';

        const monthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        const monthColors = [
            "bg-orange-100 text-orange-800 border-orange-200",   // Jan
            "bg-yellow-100 text-yellow-800 border-yellow-200",   // Feb
            "bg-emerald-100 text-emerald-800 border-emerald-200",// Mar
            "bg-sky-100 text-sky-800 border-sky-200",           // Apr
            "bg-pink-100 text-pink-800 border-pink-200",         // Mei
            "bg-indigo-100 text-indigo-800 border-indigo-200",   // Jun
            "bg-rose-100 text-rose-800 border-rose-200",         // Jul
            "bg-purple-100 text-purple-800 border-purple-200",   // Aug
            "bg-teal-100 text-teal-800 border-teal-200",         // Sep
            "bg-cyan-100 text-cyan-800 border-cyan-200",         // Oct
            "bg-fuchsia-100 text-fuchsia-800 border-fuchsia-200",// Nov
            "bg-blue-100 text-blue-800 border-blue-200"          // Dec
        ];

        let dates = datesString.split(',').map(s => s.trim()).filter(s => s);
        let parsedDates = [];
        let nonDates = [];
        
        dates.forEach(dStr => {
            let parts = dStr.split('-');
            if (parts.length === 3) {
                let y = parseInt(parts[0], 10);
                let m = parseInt(parts[1], 10);
                let d = parseInt(parts[2], 10);
                if (!isNaN(y) && !isNaN(m) && !isNaN(d)) {
                    parsedDates.push({ str: dStr, y: y, m: m, d: d, time: new Date(y, m-1, d).getTime() });
                } else {
                    nonDates.push(dStr);
                }
            } else {
                nonDates.push(dStr);
            }
        });

        let html = '<div class="flex flex-wrap gap-2.5">';
        
        if (nonDates.length > 0) {
            html += `<span class="inline-flex items-baseline px-3 py-1.5 rounded-xl text-sm font-bold border shadow-sm bg-stone-100 text-stone-700 border-stone-200">
                        ${nonDates.join(', ')}
                     </span>`;
        }

        if (parsedDates.length > 0) {
            parsedDates.sort((a, b) => a.time - b.time);

            let groups = {};
            parsedDates.forEach(pd => {
                let key = `${pd.y}-${pd.m}`;
                if (!groups[key]) groups[key] = { y: pd.y, m: pd.m, days: [] };
                if (!groups[key].days.includes(pd.d)) {
                    groups[key].days.push(pd.d);
                }
            });

            for (let key in groups) {
                let g = groups[key];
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

                let monthName = monthNames[g.m - 1];
                let colorClass = monthColors[g.m - 1] || "bg-stone-100 text-stone-700 border-stone-200";

                html += `<span class="inline-flex items-baseline gap-1.5 px-3 py-1.5 rounded-xl text-sm font-bold border shadow-sm ${colorClass}">
                            <span>${monthName} ${ranges.join(', ')}</span>
                            <span class="opacity-70 font-bold text-[11px] tracking-wider">${g.y}</span>
                         </span>`;
            }
        }

        html += '</div>';
        return html;
    }

    // ── Render ──────────────────────────────────────────────────
    function renderAll() {
        document.getElementById('weekdayContent').innerHTML = formatDatesGrouped(TANGGAL_DATA.weekday.dates);
        document.getElementById('weekendContent').innerHTML = formatDatesGrouped(TANGGAL_DATA.weekend.dates);
        renderHighseason();
        renderLiburLandeuh();
    }

    function renderHighseason() {
        const list = document.getElementById('highseasonList');
        list.innerHTML = TANGGAL_DATA.highseason.map((h, i) => `
            <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3">
                    <div class="text-sm font-extrabold text-stone-700 tracking-wide min-w-0 pr-1 break-words">
                        ${i+1}. ${h.name}
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" data-tgl-edit-hs="${i}"
                            class="w-9 h-9 rounded-lg bg-amber-400 hover:bg-amber-500 text-white flex items-center justify-center transition shadow-sm active:scale-95"
                            title="Edit" aria-label="Edit">
                            <iconify-icon icon="lucide:pencil" class="text-base"></iconify-icon>
                        </button>
                        <button type="button" data-tgl-del-hs="${i}"
                            class="w-9 h-9 rounded-lg bg-red-500 hover:bg-red-600 text-white flex items-center justify-center transition shadow-sm active:scale-95"
                            title="Hapus" aria-label="Hapus">
                            <iconify-icon icon="lucide:trash-2" class="text-base"></iconify-icon>
                        </button>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-stone-200 px-4 sm:px-5 py-3.5 sm:py-4 text-sm text-stone-700 leading-relaxed border-l-4 border-l-red-500 min-h-[60px]">
                    ${formatDatesGrouped(h.dates)}
                </div>
            </div>
        `).join('');
    }

    function renderLiburLandeuh() {
        const list = document.getElementById('liburLandeuhList');
        if (!list) return;
        list.innerHTML = (TANGGAL_DATA.libur_landeuh || []).map((ll, i) => `
            <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between gap-3">
                    <div class="text-sm font-extrabold text-stone-700 tracking-wide min-w-0 pr-1 break-words">
                        ${i+1}. ${ll.name}
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" data-tgl-edit-ll="${i}"
                            class="w-9 h-9 rounded-lg bg-amber-400 hover:bg-amber-500 text-white flex items-center justify-center transition shadow-sm active:scale-95"
                            title="Edit" aria-label="Edit">
                            <iconify-icon icon="lucide:pencil" class="text-base"></iconify-icon>
                        </button>
                        <button type="button" data-tgl-del-ll="${i}"
                            class="w-9 h-9 rounded-lg bg-red-500 hover:bg-red-600 text-white flex items-center justify-center transition shadow-sm active:scale-95"
                            title="Hapus" aria-label="Hapus">
                            <iconify-icon icon="lucide:trash-2" class="text-base"></iconify-icon>
                        </button>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-stone-200 px-4 sm:px-5 py-3.5 sm:py-4 text-sm text-stone-700 leading-relaxed border-l-4 border-l-stone-500 min-h-[60px]">
                    ${formatDatesGrouped(ll.dates)}
                </div>
            </div>
        `).join('');
    }

    // ── Modal Logic ────────────────────────────────────────────
    function updatePreview() {
        let nonDates = document.getElementById('editTgl_nonDates').value.trim();
        let dates = document.getElementById('editTgl_dates').value.trim();
        let combined = [nonDates, dates].filter(s => s).join(', ');
        document.getElementById('editTgl_preview').innerHTML = formatDatesGrouped(combined);
    }

    document.getElementById('editTgl_nonDates').addEventListener('input', updatePreview);

    window.openEditTanggal = function(key, idx) {
        document.getElementById('editTgl_key').value = key;
        document.getElementById('editTgl_idx').value = idx ?? '';
        const nameWrap = document.getElementById('editTgl_nameWrap');
        const nameInput = document.getElementById('editTgl_name');
        const title = document.getElementById('modalTglTitle');

        let datesStr = '';

        if (key === 'weekday') {
            title.textContent = 'Edit Weekday';
            nameWrap.classList.add('hidden');
            datesStr = TANGGAL_DATA.weekday.dates;
        } else if (key === 'weekend') {
            title.textContent = 'Edit Weekend';
            nameWrap.classList.add('hidden');
            datesStr = TANGGAL_DATA.weekend.dates;
        } else if (key === 'highseason') {
            nameInput.placeholder = 'Misal: Libur Natal & Tahun Baru';
            if (idx === 'new') {
                title.textContent = 'Tambah Highseason';
                nameWrap.classList.remove('hidden');
                nameInput.value = 'Periode Baru';
                datesStr = '';
            } else {
                const h = TANGGAL_DATA.highseason[idx];
                title.textContent = 'Edit Highseason';
                nameWrap.classList.remove('hidden');
                nameInput.value = h.name;
                datesStr = h.dates;
            }
        } else if (key === 'libur_landeuh') {
            nameInput.placeholder = 'Misal: Libur Lebaran/Tahun Baru';
            if (idx === 'new') {
                title.textContent = 'Tambah Libur Landeuh';
                nameWrap.classList.remove('hidden');
                nameInput.value = '';
                datesStr = '';
            } else {
                const ll = TANGGAL_DATA.libur_landeuh[idx];
                title.textContent = 'Edit Libur Landeuh';
                nameWrap.classList.remove('hidden');
                nameInput.value = ll.name;
                datesStr = ll.dates;
            }
        }
        
        let parts = datesStr.split(',').map(s => s.trim()).filter(s => s);
        let datesArr = [];
        let nonDatesArr = [];
        parts.forEach(p => {
            if (/^\d{4}-\d{2}-\d{2}$/.test(p)) datesArr.push(p);
            else nonDatesArr.push(p);
        });
        
        const formWrap = document.getElementById('editTglFormWrap');
        const btnCal = document.getElementById('btnOpenKalender');
        const datesInput = document.getElementById('editTgl_dates');

        document.getElementById('editTgl_nonDates').value = nonDatesArr.join(', ');
        window.LandeuhHolidayModalHelper.renderDatePickerButton({
            buttonEl: btnCal,
            inputEl: datesInput,
            dateStr: datesArr.join(', '),
            emptyLabel: 'Pilih Tanggal',
            theme: 'amber',
            countOnly: true,
        });
        
        if (window.editFp) window.editFp.destroy();
        window.editFp = flatpickr("#btnOpenKalender", {
            mode: "multiple",
            defaultDate: datesArr,
            position: "auto center",
            onOpen: function(selectedDates, dateStr, instance) {
                window.LandeuhHolidayModalHelper.repositionCalendar(instance, formWrap);
            },
            onChange: function(selectedDates, dateStr, instance) {
                window.LandeuhHolidayModalHelper.renderDatePickerButton({
                    buttonEl: btnCal,
                    inputEl: datesInput,
                    dateStr: dateStr,
                    emptyLabel: 'Pilih Tanggal',
                    theme: 'amber',
                    countOnly: true,
                });
                updatePreview();
                window.LandeuhHolidayModalHelper.repositionCalendar(instance, formWrap);
            }
        });
        window.LandeuhHolidayModalHelper.bindScrollableCalendar(formWrap, () => window.editFp);
        updatePreview();

        formWrap.scrollTop = 0;
        document.getElementById('modalEditTanggal').classList.remove('hidden');
    };

    window.closeModalTanggal = function() {
        if (window.editFp) { window.editFp.close(); window.editFp.destroy(); window.editFp = null; }
        document.getElementById('modalEditTanggal').classList.add('hidden');
    };

    let pendingSaveCallback = null;

    window.saveModalTanggal = function() {
        const key = document.getElementById('editTgl_key').value;
        const idx = document.getElementById('editTgl_idx').value;

        if (key === 'highseason' || key === 'libur_landeuh') {
            const name = document.getElementById('editTgl_name').value.trim();
            if (!name) {
                showAdminAlertModal({
                    type: 'warning',
                    title: 'Nama Periode Belum Diisi',
                    message: 'Mohon isi nama periode atau alasan terlebih dahulu sebelum menyimpan.',
                    buttonText: 'Isi Nama Periode',
                    focusTarget: 'editTgl_name'
                });
                return;
            }
        }
        
        let nonDates = document.getElementById('editTgl_nonDates').value.trim();
        let pickedDates = document.getElementById('editTgl_dates').value.trim();
        const dates = [nonDates, pickedDates].filter(s => s).join(', ');

        const proceedSave = () => {
            if (key === 'weekday') {
                TANGGAL_DATA.weekday.dates = dates;
            } else if (key === 'weekend') {
                TANGGAL_DATA.weekend.dates = dates;
            } else if (key === 'highseason') {
                const name = document.getElementById('editTgl_name').value.trim();
                if (idx === 'new') {
                    TANGGAL_DATA.highseason.push({ name, dates });
                } else {
                    TANGGAL_DATA.highseason[parseInt(idx)] = { name, dates };
                }
            } else if (key === 'libur_landeuh') {
                const name = document.getElementById('editTgl_name').value.trim();
                if (idx === 'new') {
                    TANGGAL_DATA.libur_landeuh.push({ name, dates });
                } else {
                    TANGGAL_DATA.libur_landeuh[parseInt(idx)] = { name, dates };
                }
            }
            
            // Save to backend
            fetch('/admin/tanggal', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(TANGGAL_DATA)
            }).then(res => res.json()).then(data => {
                renderAll();
                closeModalTanggal();
                if (typeof showToast === 'function') showToast('Tanggal berhasil diperbarui.');
            }).catch(err => {
                console.error(err);
                showAdminAlertModal({
                    type: 'error',
                    title: 'Gagal Menyimpan Data',
                    message: 'Terjadi kesalahan saat menyimpan pengaturan tanggal.'
                });
            });
        };

        if (key === 'libur_landeuh') {
            // Check conflicts
            fetch('/admin/tanggal/check-conflicts', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ dates: dates })
            })
            .then(res => res.json())
            .then(data => {
                if (data.conflicts && data.conflicts.length > 0) {
                    showConflictModal(data.conflicts, dates, proceedSave);
                } else {
                    proceedSave();
                }
            })
            .catch(err => {
                console.error(err);
                showAdminAlertModal({
                    type: 'error',
                    title: 'Gagal Memeriksa Bentrokan',
                    message: 'Gagal memeriksa konflik pesanan pada tanggal tersebut.'
                });
            });
        } else {
            proceedSave();
        }
    };

    // ── Conflict Modal Logic ───────────────────────────────────
    window.showConflictModal = function(conflicts, datesStr, onClearCallback) {
        pendingSaveCallback = onClearCallback;
        window.currentConflictDates = datesStr;

        renderConflictsList(conflicts);

        document.getElementById('modalKonflikTanggal').classList.remove('hidden');
    };

    window.closeConflictModal = function() {
        document.getElementById('modalKonflikTanggal').classList.add('hidden');
        pendingSaveCallback = null;
    };

    window.saveAfterConflictsCleared = function() {
        if (pendingSaveCallback) {
            const cb = pendingSaveCallback;
            closeConflictModal();
            cb();
        }
    };

    function renderConflictsList(conflicts) {
        const container = document.getElementById('conflictList');
        const proceedBtn = document.getElementById('btnForceProceedConflict');
        const countLabel = document.getElementById('conflictCountLabel');

        countLabel.textContent = `Tersisa ${conflicts.length} bentrokan`;

        if (conflicts.length === 0) {
            container.innerHTML = `
                <div class="text-center py-6 text-emerald-600 bg-emerald-50 rounded-2xl border border-emerald-200">
                    <iconify-icon icon="lucide:check-circle" class="text-3xl mb-2"></iconify-icon>
                    <p class="text-sm font-bold">Semua konflik telah terselesaikan!</p>
                    <p class="text-xs text-emerald-700 mt-1">Anda sekarang dapat menerapkan periode libur ini.</p>
                </div>
            `;
            proceedBtn.disabled = false;
            proceedBtn.className = 'px-8 py-2.5 rounded-full text-sm font-bold text-white bg-[#3a523a] hover:bg-[#2c402c] transition-all shadow';
            return;
        }

        proceedBtn.disabled = true;
        proceedBtn.className = 'px-8 py-2.5 rounded-full text-sm font-bold text-white bg-stone-400 cursor-not-allowed transition-all shadow-sm';

        container.innerHTML = conflicts.map(p => window.LandeuhReschedulePicker.buildAdminConflictCardHtml(p, {
            prefix: 'tgl',
            pendingBlockedDates: window.currentConflictDates,
            waReason: 'terdapat agenda libur kawasan pada tanggal tersebut',
            onRefresh: recheckConflictsAfterReschedule,
            onAlert: (type, title, message) => showAdminAlertModal({ type, title, message }),
        })).join('');
    }

    function recheckConflictsAfterReschedule() {
        const dates = window.currentConflictDates;
        fetch('/admin/tanggal/check-conflicts', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ dates: dates })
        })
        .then(res => res.json())
        .then(data => {
            renderConflictsList(data.conflicts);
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

    window.addHighseason = function() {
        openEditTanggal('highseason', 'new');
    };

    window.deleteHighseason = async function(idx) {
        const confirmed = await window.showAdminConfirmModal?.({
            type: 'danger',
            title: 'Hapus Periode High Season?',
            message: 'Periode harga high season yang dipilih akan dihapus dari daftar.',
            confirmText: 'Ya, Hapus',
            cancelText: 'Batal'
        });
        if (!confirmed) return;
        TANGGAL_DATA.highseason.splice(idx, 1);
        
        // Save to backend
        fetch('/admin/tanggal', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(TANGGAL_DATA)
        }).then(res => res.json()).then(data => {
            renderHighseason();
            if (typeof showToast === 'function') showToast('Periode berhasil dihapus.', 'lucide:trash-2', 'text-red-400');
        });
    };

    window.addLiburLandeuh = function() {
        openEditTanggal('libur_landeuh', 'new');
    };

    window.deleteLiburLandeuh = async function(idx) {
        const confirmed = await window.showAdminConfirmModal?.({
            type: 'danger',
            title: 'Hapus Periode Libur?',
            message: 'Periode libur Landeuh yang dipilih akan dihapus dari kalender.',
            confirmText: 'Ya, Hapus',
            cancelText: 'Batal'
        });
        if (!confirmed) return;
        TANGGAL_DATA.libur_landeuh.splice(idx, 1);
        
        // Save to backend
        fetch('/admin/tanggal', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(TANGGAL_DATA)
        }).then(res => res.json()).then(data => {
            renderLiburLandeuh();
            if (typeof showToast === 'function') showToast('Periode libur berhasil dihapus.', 'lucide:trash-2', 'text-red-400');
        });
    };

    // ── Init ───────────────────────────────────────────────────
    renderAll();

    // Pastikan flatpickr tertutup jika di-klik di luarnya
    document.addEventListener('click', function(e) {
        if (window.editFp && window.editFp.isOpen) {
            const btn = document.getElementById('btnOpenKalender');
            const cal = window.editFp.calendarContainer;
            if (btn && cal && !btn.contains(e.target) && !cal.contains(e.target)) {
                window.editFp.close();
            }
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Escape') return;
        const alertModal = document.getElementById('modalAdminAlert');
        if (alertModal && !alertModal.classList.contains('hidden')) return;

        const conflictModal = document.getElementById('modalKonflikTanggal');
        if (conflictModal && !conflictModal.classList.contains('hidden')) {
            closeConflictModal();
            return;
        }
        const editModal = document.getElementById('modalEditTanggal');
        if (editModal && !editModal.classList.contains('hidden')) {
            if (window.editFp && window.editFp.isOpen) {
                e.stopPropagation();
                window.editFp.close();
                return;
            }
            closeModalTanggal();
        }
    }, true);

    document.getElementById('btnCloseTglTop')?.addEventListener('click', closeModalTanggal);
    document.getElementById('editTgl_nonDatesWrap')?.addEventListener('click', function() {
        document.getElementById('editTgl_nonDates')?.focus();
    });
    document.getElementById('btnCancelModalTanggal')?.addEventListener('click', closeModalTanggal);
    document.getElementById('btnSaveModalTanggal')?.addEventListener('click', saveModalTanggal);
    document.getElementById('btnCloseConflictTop')?.addEventListener('click', closeConflictModal);
    document.getElementById('btnCancelConflictModal')?.addEventListener('click', closeConflictModal);
    document.getElementById('btnForceProceedConflict')?.addEventListener('click', saveAfterConflictsCleared);
    document.getElementById('btnEditWeekday')?.addEventListener('click', function() { openEditTanggal('weekday'); });
    document.getElementById('btnEditWeekend')?.addEventListener('click', function() { openEditTanggal('weekend'); });
    document.getElementById('btnAddHighseason')?.addEventListener('click', addHighseason);
    document.getElementById('btnAddLiburLandeuh')?.addEventListener('click', addLiburLandeuh);

    document.getElementById('highseasonList')?.addEventListener('click', function(e) {
        const editBtn = e.target.closest('[data-tgl-edit-hs]');
        if (editBtn) {
            openEditTanggal('highseason', Number(editBtn.getAttribute('data-tgl-edit-hs')));
            return;
        }
        const delBtn = e.target.closest('[data-tgl-del-hs]');
        if (delBtn) {
            deleteHighseason(Number(delBtn.getAttribute('data-tgl-del-hs')));
        }
    });

    document.getElementById('liburLandeuhList')?.addEventListener('click', function(e) {
        const editBtn = e.target.closest('[data-tgl-edit-ll]');
        if (editBtn) {
            openEditTanggal('libur_landeuh', Number(editBtn.getAttribute('data-tgl-edit-ll')));
            return;
        }
        const delBtn = e.target.closest('[data-tgl-del-ll]');
        if (delBtn) {
            deleteLiburLandeuh(Number(delBtn.getAttribute('data-tgl-del-ll')));
        }
    });
})();
</script>
@endpush
@endsection
