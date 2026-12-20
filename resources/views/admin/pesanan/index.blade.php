@extends('layouts.admin')
@section('content')

{{-- ============================================================
     DATA PESANAN — Tabel Reservasi + Search + Sort + PDF
     ============================================================ --}}

{{-- ── TAB NAVIGATION ─────────────────────────────────────────── --}}
<div class="grid grid-cols-2 gap-2.5 sm:flex sm:items-center mb-5">
    <a href="/admin/pesanan"
       class="w-full sm:w-auto flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 min-h-[44px] rounded-xl font-bold text-xs sm:text-sm transition-all text-center
              bg-[#3a523a] text-white shadow-md">
        <iconify-icon icon="lucide:clipboard-list" class="text-sm sm:text-base shrink-0"></iconify-icon>
        <span class="leading-tight">Data Pesanan</span>
    </a>
    <a href="/admin/reschedule"
       class="w-full sm:w-auto flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-5 py-2.5 min-h-[44px] rounded-xl font-bold text-xs sm:text-sm transition-all text-center
              bg-white/85 text-stone-600 border border-stone-200 hover:bg-amber-50 hover:border-amber-300">
        <iconify-icon icon="lucide:calendar-clock" class="text-sm sm:text-base shrink-0"></iconify-icon>
        <span class="leading-tight">Ajuan Reschedule</span>
    </a>
</div>

{{-- ── STAT CARD ──────────────────────────────────────────────── --}}
<div class="bg-[#fdf6e3]/80 backdrop-blur-sm rounded-2xl border border-amber-200/60 shadow-sm p-4 sm:p-5 flex items-center justify-between mb-6">
    <div class="flex items-center gap-3.5 sm:gap-4">
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-[#3a523a]/10 flex items-center justify-center shrink-0">
            <iconify-icon icon="lucide:clipboard-list" class="text-xl sm:text-2xl text-[#3a523a]"></iconify-icon>
        </div>
        <div>
            <p class="text-[11px] sm:text-xs font-semibold text-stone-500 tracking-wider uppercase">Jumlah Pesanan</p>
        </div>
    </div>
    <p class="text-2xl sm:text-3xl font-extrabold text-stone-800" id="statPesanan">—</p>
</div>

{{-- ── TOOLBAR ────────────────────────────────────────────────── --}}
<div class="flex flex-col lg:flex-row lg:items-center gap-2.5 mb-5">
    {{-- Search --}}
    <div class="relative w-full lg:w-60 xl:w-72">
        <span class="absolute inset-y-0 left-3.5 flex items-center text-stone-400 pointer-events-none">
            <iconify-icon icon="lucide:search" class="text-base"></iconify-icon>
        </span>
        <input type="text" id="searchPesanan" placeholder="Cari pesanan…"
            class="w-full pl-9 pr-4 py-2.5 min-h-[42px] rounded-xl border border-stone-200 bg-white/90 text-stone-800 text-sm
                   placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"/>
    </div>

    {{-- Filters (2x2 simetris 50%:50% di mobile sejajar dengan Search) --}}
    <div class="grid grid-cols-2 gap-2.5 lg:flex lg:items-center lg:gap-2 w-full lg:w-auto">
        {{-- Bulan --}}
        <div class="landeuh-select relative select-none w-full lg:w-[138px]" data-modern-select data-select-id="filterBulanBooking" data-menu-min-width="165">
            <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="Filter bulan pesanan">
                <span class="flex items-center gap-1.5 min-w-0 flex-1">
                    <span class="landeuh-select-label truncate">Bulan</span>
                </span>
                <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
            </button>
            <input type="hidden" id="filterBulanBooking" value="semua">
            <div class="landeuh-select-menu hidden" role="listbox">
                <button type="button" class="landeuh-select-option" data-value="semua" data-display="Bulan">Semua Bulan</button>
                <button type="button" class="landeuh-select-option" data-value="01">Januari</button>
                <button type="button" class="landeuh-select-option" data-value="02">Februari</button>
                <button type="button" class="landeuh-select-option" data-value="03">Maret</button>
                <button type="button" class="landeuh-select-option" data-value="04">April</button>
                <button type="button" class="landeuh-select-option" data-value="05">Mei</button>
                <button type="button" class="landeuh-select-option" data-value="06">Juni</button>
                <button type="button" class="landeuh-select-option" data-value="07">Juli</button>
                <button type="button" class="landeuh-select-option" data-value="08">Agustus</button>
                <button type="button" class="landeuh-select-option" data-value="09">September</button>
                <button type="button" class="landeuh-select-option" data-value="10">Oktober</button>
                <button type="button" class="landeuh-select-option" data-value="11">November</button>
                <button type="button" class="landeuh-select-option" data-value="12">Desember</button>
            </div>
        </div>

        {{-- Tahun --}}
        <div class="landeuh-select relative select-none w-full lg:w-[125px]" data-modern-select data-select-id="filterTahunBooking" data-menu-min-width="150">
            <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="Filter tahun pesanan">
                <span class="flex items-center gap-1.5 min-w-0 flex-1">
                    <span class="landeuh-select-label truncate">Tahun</span>
                </span>
                <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
            </button>
            <input type="hidden" id="filterTahunBooking" value="semua">
            <div class="landeuh-select-menu hidden" role="listbox">
                <button type="button" class="landeuh-select-option" data-value="semua" data-display="Tahun">Semua Tahun</button>
            </div>
        </div>

        {{-- Jenis Layanan --}}
        <div class="landeuh-select relative select-none w-full lg:w-[155px]" data-modern-select data-select-id="filterJenisLayanan" data-menu-min-width="180">
            <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="Filter jenis layanan">
                <span class="flex items-center gap-1.5 min-w-0 flex-1">
                    <span class="landeuh-select-label truncate">Jenis Layanan</span>
                </span>
                <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
            </button>
            <input type="hidden" id="filterJenisLayanan" value="semua">
            <div class="landeuh-select-menu hidden" role="listbox">
                <button type="button" class="landeuh-select-option" data-value="semua" data-display="Jenis Layanan">Semua Layanan</button>
                <button type="button" class="landeuh-select-option" data-value="Reguler">Reguler</button>
                <button type="button" class="landeuh-select-option" data-value="Paket Corporate">Paket Corporate</button>
            </div>
        </div>

        {{-- Urutkan --}}
        <div class="landeuh-select relative select-none w-full lg:w-[145px]" data-modern-select data-select-id="sortPesanan" data-menu-min-width="185">
            <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false" aria-label="Urutkan pesanan">
                <span class="flex items-center gap-1.5 min-w-0 flex-1">
                    <iconify-icon icon="lucide:arrow-up-down" class="text-sm text-stone-400 shrink-0"></iconify-icon>
                    <span class="landeuh-select-label truncate">Urutkan</span>
                </span>
                <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
            </button>
            <input type="hidden" id="sortPesanan" value="tanggal-desc">
            <div class="landeuh-select-menu hidden" role="listbox">
                <button type="button" class="landeuh-select-option" data-value="tanggal-desc" data-display="Urutkan">Terbaru</button>
                <button type="button" class="landeuh-select-option" data-value="tanggal-asc" data-display="Terlama">Terlama</button>
                <button type="button" class="landeuh-select-option" data-value="malam-asc" data-display="Malam Min">Malam Terpendek</button>
                <button type="button" class="landeuh-select-option" data-value="malam-desc" data-display="Malam Max">Malam Terpanjang</button>
            </div>
        </div>
    </div>

    <div class="hidden lg:block lg:flex-1"></div>

    {{-- Cetak Laporan PDF (full width di mobile sejajar Search) --}}
    <button type="button" id="btnOpenCetakPdfPesanan"
        class="w-full lg:w-auto flex items-center justify-center gap-2 px-5 py-2.5 min-h-[42px] rounded-xl font-bold text-sm text-[#fdf6e3]
               bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a]
               shadow-lg shadow-green-900/20 transition-all active:scale-[0.98] whitespace-nowrap cursor-pointer">
        <iconify-icon icon="lucide:printer" class="text-base"></iconify-icon>
        <span>Cetak Laporan PDF</span>
    </button>
</div>

{{-- ── TABLE ──────────────────────────────────────────────────── --}}
<div class="bg-[#fdf6e3]/80 backdrop-blur-sm rounded-2xl border border-amber-200/60 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[900px]">
            <thead>
                <tr class="border-b-2 border-amber-300/60">
                    <th class="px-3 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider w-[40px]">No.</th>
                    <th class="px-3 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider">Nomor Pesanan</th>
                    <th class="px-3 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider">Identitas Pemesan</th>
                    <th class="px-3 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider">Nama Tamu</th>
                    <th class="px-3 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider">Akomodasi</th>
                    <th class="px-3 py-3.5 text-center font-bold text-stone-700 text-xs uppercase tracking-wider">Berapa Malam</th>
                    <th class="px-3 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider min-w-[180px]">Check-in dan Check-out</th>
                    <th class="px-3 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider">
                        <div class="flex items-center gap-1">
                            <button type="button" id="btnShowInfoTambahan" aria-label="Info Tambahan Orang" class="inline-flex items-center justify-center p-0.5 rounded text-stone-400 hover:text-amber-500 transition-colors cursor-pointer">
                                <iconify-icon icon="lucide:info" class="text-sm"></iconify-icon>
                            </button>
                            Tambahan Orang
                        </div>
                    </th>
                    <th class="px-3 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider min-w-[120px]">Tanggal Booking</th>
                    <th class="px-3 py-3.5 text-right font-bold text-stone-700 text-xs uppercase tracking-wider">Pembayaran</th>
                    <th class="px-3 py-3.5 text-center font-bold text-stone-700 text-xs uppercase tracking-wider w-[130px]">Status</th>
                    <th class="px-3 py-3.5 text-center font-bold text-stone-700 text-xs uppercase tracking-wider w-[70px]">Aksi</th>
                </tr>
            </thead>
            <tbody id="pesananBody"></tbody>
        </table>
    </div>

    {{-- Pagination footer --}}
    <div class="flex items-center justify-between px-5 py-4 border-t border-amber-200/40">
        <div id="btnKembaliPsn"></div>
        <div class="flex-1 flex items-center justify-center">
            <span class="text-xs text-stone-500 mr-3" id="pesananInfo"></span>
            <div class="flex items-center gap-1" id="pesananPagination"></div>
        </div>
        <div id="btnNextPsn"></div>
    </div>
</div>

{{-- ── MODAL INFO TAMBAHAN ORANG ────────────────────────────────── --}}
<div id="modalInfoTambahan" class="fixed inset-0 z-[9999] bg-black/40 backdrop-blur-sm flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="bg-white rounded-2xl max-w-sm w-[90%] p-6 shadow-2xl transform scale-90 transition-transform duration-300" id="modalInfoTambahanBox">
        <h3 class="text-base font-extrabold text-stone-800 mb-3 flex items-center gap-2">
            <iconify-icon icon="lucide:info" class="text-xl text-amber-500"></iconify-icon>
            Keterangan Tambahan Orang
        </h3>
        <p class="text-sm text-stone-600 mb-5 leading-relaxed">
            Data pada kolom ini menunjukkan jumlah tambahan tamu di luar kapasitas maksimal unit:
            <br><br>
            • <strong>Anak:</strong> Anak Kecil (di atas 5 tahun)<br>
            • <strong>Dewasa:</strong> Dewasa (di atas 17 tahun)
        </p>
        <div class="flex justify-end">
            <button type="button" id="btnCloseInfoTambahan" class="px-4 py-2 rounded-lg text-sm font-bold bg-stone-100 text-stone-600 hover:bg-stone-200 transition">Mengerti</button>
        </div>
    </div>
</div>

{{-- ── MODAL CETAK PDF PESANAN ─────────────────────────────────── --}}
<div id="modalCetakPdfPesanan" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm hidden">
    <div class="bg-[#fdf6e3] rounded-3xl shadow-2xl border border-amber-200/60 overflow-hidden w-full max-w-sm animate-[modalIn_0.25s_ease-out_forwards]">
        <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-yellow-500 to-amber-600"></div>
        <div class="p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-[#3a523a]/10 flex items-center justify-center text-[#3a523a]">
                        <iconify-icon icon="lucide:printer" class="text-lg"></iconify-icon>
                    </div>
                    <h3 class="text-lg font-bold text-stone-800">Cetak Laporan PDF</h3>
                </div>
                <button type="button" id="btnCloseCetakPdfPesananTop" aria-label="Tutup modal cetak PDF"
                    class="p-1.5 rounded-xl text-stone-500 hover:bg-stone-200/60 hover:text-stone-800 transition cursor-pointer">
                    <iconify-icon icon="lucide:x" class="text-lg"></iconify-icon>
                </button>
            </div>
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Bulan</label>
                    <div class="landeuh-select relative select-none w-full" data-modern-select data-select-id="filterBulanPesanan" data-menu-min-width="200">
                        <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false">
                            <span class="flex items-center gap-2 min-w-0 flex-1">
                                <iconify-icon icon="lucide:calendar" class="text-sm text-stone-400 shrink-0"></iconify-icon>
                                <span class="landeuh-select-label truncate">Semua Bulan</span>
                            </span>
                            <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
                        </button>
                        <input type="hidden" id="filterBulanPesanan" value="semua">
                        <div class="landeuh-select-menu hidden" role="listbox">
                            <button type="button" class="landeuh-select-option" data-value="semua">Semua Bulan</button>
                            <button type="button" class="landeuh-select-option" data-value="01">Januari</button>
                            <button type="button" class="landeuh-select-option" data-value="02">Februari</button>
                            <button type="button" class="landeuh-select-option" data-value="03">Maret</button>
                            <button type="button" class="landeuh-select-option" data-value="04">April</button>
                            <button type="button" class="landeuh-select-option" data-value="05">Mei</button>
                            <button type="button" class="landeuh-select-option" data-value="06">Juni</button>
                            <button type="button" class="landeuh-select-option" data-value="07">Juli</button>
                            <button type="button" class="landeuh-select-option" data-value="08">Agustus</button>
                            <button type="button" class="landeuh-select-option" data-value="09">September</button>
                            <button type="button" class="landeuh-select-option" data-value="10">Oktober</button>
                            <button type="button" class="landeuh-select-option" data-value="11">November</button>
                            <button type="button" class="landeuh-select-option" data-value="12">Desember</button>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Tahun</label>
                    <div class="landeuh-select relative select-none w-full" data-modern-select data-select-id="filterTahunPesanan" data-menu-min-width="200">
                        <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false">
                            <span class="flex items-center gap-2 min-w-0 flex-1">
                                <iconify-icon icon="lucide:calendar-range" class="text-sm text-stone-400 shrink-0"></iconify-icon>
                                <span class="landeuh-select-label truncate">Semua Tahun</span>
                            </span>
                            <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
                        </button>
                        <input type="hidden" id="filterTahunPesanan" value="semua">
                        <div class="landeuh-select-menu hidden" role="listbox">
                            <button type="button" class="landeuh-select-option" data-value="semua">Semua Tahun</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-2.5 pt-3 border-t border-amber-200/50">
                <button type="button" id="btnCancelCetakPdfPesanan" class="min-h-[42px] px-5 py-2 rounded-xl text-sm font-semibold text-stone-700 bg-stone-200/80 hover:bg-stone-300/80 transition cursor-pointer">Batal</button>
                <button type="button" id="btnSubmitCetakPdfPesanan" class="min-h-[42px] px-5 py-2 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a] shadow transition flex items-center gap-2 cursor-pointer">
                    <iconify-icon icon="lucide:printer" class="text-sm"></iconify-icon> Cetak
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
(function(){
    // ── Data dari Database ─────────────────────────────────────
    const PESANAN_DATA = @json($formattedBookings);

    const PER_PAGE = 10;
    let currentPage = 1;
    let filteredData = [...PESANAN_DATA];
    let sortMode = 'tanggal-desc';

    function fmt(n) { return Number(n).toLocaleString('id-ID'); }

    function formatCategoryBadges(p) {
        if (p.isSamePrice || !p.categoryCounts) return '';
        const meta = [
            { key: 'weekday', label: 'Weekday', cls: 'bg-emerald-50 text-emerald-700 border-emerald-200' },
            { key: 'weekend', label: 'Weekend', cls: 'bg-amber-50 text-amber-700 border-amber-200' },
            { key: 'highseason', label: 'Highseason', cls: 'bg-red-50 text-red-700 border-red-200' },
        ];
        const pills = meta
            .filter(m => Number(p.categoryCounts[m.key] || 0) > 0)
            .map(m => `<span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-semibold border ${m.cls}">${m.label}: ${p.categoryCounts[m.key]}</span>`);
        return pills.length > 0 ? `<div class="flex flex-wrap justify-center gap-1 mt-1">${pills.join('')}</div>` : '';
    }

    function sortFilteredData() {
        filteredData.sort((a, b) => {
            if (sortMode === 'tanggal-asc') {
                const tsDiff = (Number(a.createdAtTs) || 0) - (Number(b.createdAtTs) || 0);
                if (tsDiff !== 0) return tsDiff;
                const grpDiff = (Number(a.groupOrderId) || Number(a.id) || 0) - (Number(b.groupOrderId) || Number(b.id) || 0);
                if (grpDiff !== 0) return grpDiff;
                const ciCmp = String(a.checkInRaw || '').localeCompare(String(b.checkInRaw || ''));
                if (ciCmp !== 0) return ciCmp;
                return (Number(a.id) || 0) - (Number(b.id) || 0);
            }
            if (sortMode === 'malam-asc') {
                const mDiff = (Number(a.malam) || 0) - (Number(b.malam) || 0);
                if (mDiff !== 0) return mDiff;
            } else if (sortMode === 'malam-desc') {
                const mDiff = (Number(b.malam) || 0) - (Number(a.malam) || 0);
                if (mDiff !== 0) return mDiff;
            }
            return (Number(a.defaultOrder) || 0) - (Number(b.defaultOrder) || 0);
        });
    }

    function statusBadge(s) {
        if (s === 'rescheduled') return '<span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-100 text-purple-700">Reschedule</span>';
        if (s === 'reschedule_pending') return '<span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-700">Reschedule Diajukan</span>';
        if (s === 'reschedule_rejected') {
            return `
                <div class="flex flex-col items-center gap-1.5">
                    <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold bg-green-100 text-green-700">Sukses / Lunas</span>
                    <span class="flex items-center gap-1 px-1.5 py-0.5 rounded text-[9px] font-semibold bg-amber-50 text-amber-600 border border-amber-200" title="Pernah mengajukan reschedule namun ditolak">
                        <iconify-icon icon="lucide:info" class="text-[10px]"></iconify-icon> Ajuan Reschedule Ditolak
                    </span>
                </div>
            `;
        }
        if (s === 'pending') return '<span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-100 text-blue-600">Belum Dibayar</span>';
        return '<span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold bg-green-100 text-green-700">Sukses / Lunas</span>';
    }

    function formatTambahan(anak, dewasa) {
        let texts = [];
        if (anak > 0) texts.push(`${anak} Anak`);
        if (dewasa > 0) texts.push(`${dewasa} Dewasa`);
        return texts.length > 0 ? texts.join(', ') : '-';
    }

    window.showModalInfoTambahan = function() {
        const modal = document.getElementById('modalInfoTambahan');
        const box   = document.getElementById('modalInfoTambahanBox');
        modal.classList.remove('opacity-0','pointer-events-none');
        modal.classList.add('opacity-100');
        box.classList.remove('scale-90');
        box.classList.add('scale-100');
    };

    window.closeModalInfoTambahan = function() {
        const modal = document.getElementById('modalInfoTambahan');
        const box   = document.getElementById('modalInfoTambahanBox');
        modal.classList.add('opacity-0','pointer-events-none');
        modal.classList.remove('opacity-100');
        box.classList.add('scale-90');
        box.classList.remove('scale-100');
    };

    document.getElementById('modalInfoTambahan')?.addEventListener('click', function(e) {
        if (e.target === this) closeModalInfoTambahan();
    });

    // ── Render ─────────────────────────────────────────────────
    function render() {
        const start = (currentPage - 1) * PER_PAGE;
        const page  = filteredData.slice(start, start + PER_PAGE);
        const tbody = document.getElementById('pesananBody');

        tbody.innerHTML = page.map((p, i) => `
            <tr class="border-b border-stone-100 transition align-top ${p.isCorporate ? 'bg-blue-500/10' : 'hover:bg-amber-50/40'}">
                <td class="px-3 py-3 text-stone-600 font-semibold">${start + i + 1}</td>
                <td class="px-3 py-3 text-stone-800 font-mono text-xs">${p.noPesanan}</td>
                <td class="px-3 py-3 text-stone-700 text-xs leading-relaxed">
                    ${p.pemesanNama},<br>${p.pemesanTelp},<br>${p.pemesanEmail}
                </td>
                <td class="px-3 py-3 text-stone-800 font-medium text-xs">${p.namaTamu}</td>
                <td class="px-3 py-3 text-stone-700 text-xs">${p.akomodasi}<br><span class="text-stone-400">${p.akomodasiCap}</span></td>
                <td class="px-3 py-3 text-center text-stone-800 font-semibold text-xs">
                    <div>${p.malam} malam</div>
                    ${formatCategoryBadges(p)}
                </td>
                <td class="px-3 py-3 text-stone-700 text-xs leading-relaxed">
                    ${p.isContiguous === false && p.scheduleSummary ? `<span class="font-medium">${p.scheduleSummary}</span>` : `${p.checkin} —<br>${p.checkout}`}
                </td>
                <td class="px-3 py-3 text-stone-700 text-xs leading-relaxed font-medium">
                    ${formatTambahan(p.tambahanAnak, p.tambahanDewasa)}
                </td>
                <td class="px-3 py-3 text-stone-800 font-semibold text-xs whitespace-nowrap">${p.tanggalDipesan}</td>
                <td class="px-3 py-3 text-right text-stone-800 font-semibold text-xs whitespace-nowrap">
                    ${fmt(p.total)}<br><span class="text-stone-400 font-normal">(${p.metode})</span>
                </td>
                <td class="px-3 py-3 text-center">${statusBadge(p.status)}</td>
                <td class="px-3 py-3 text-center">
                    <button type="button" data-psn-delete="${p.id}" data-psn-no="${p.noPesanan}"
                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-red-500 hover:text-white hover:bg-red-500 bg-red-50 transition border border-red-200 shadow-2xs cursor-pointer"
                        title="Hapus Pesanan">
                        <iconify-icon icon="lucide:trash-2" class="text-sm"></iconify-icon>
                    </button>
                </td>
            </tr>
        `).join('');

        document.getElementById('statPesanan').textContent = PESANAN_DATA.length;
        document.getElementById('pesananInfo').textContent = `Terdiri dari ${filteredData.length} pesanan`;
        renderPagination();
    }

    // ── Pagination ─────────────────────────────────────────────
    function renderPagination() {
        const total      = filteredData.length;
        const totalPages = Math.ceil(total / PER_PAGE);
        const el         = document.getElementById('pesananPagination');
        const kWrap      = document.getElementById('btnKembaliPsn');
        const nWrap      = document.getElementById('btnNextPsn');

        if (totalPages <= 1) { el.innerHTML = ''; kWrap.innerHTML = ''; nWrap.innerHTML = ''; return; }

        kWrap.innerHTML = currentPage === 1
            ? '<div class="w-[90px]"></div>'
            : `<button type="button" data-psn-nav="${currentPage - 1}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-xs font-semibold px-4 py-2 rounded-full transition shadow">Kembali</button>`;

        let nums = `<button type="button" data-psn-nav="${currentPage - 1}" class="px-2 py-1 text-stone-500 hover:text-stone-800 transition text-lg ${currentPage===1?'opacity-30':''}" ${currentPage===1?'disabled':''}>‹</button>`;
        for (let i = 1; i <= totalPages; i++) {
            if (totalPages > 7 && i > 3 && i < totalPages - 1 && Math.abs(i - currentPage) > 1) {
                if (i === 4) nums += '<span class="px-1 text-stone-400">…</span>';
                continue;
            }
            nums += `<button type="button" data-psn-nav="${i}" class="w-8 h-8 rounded-lg text-sm font-bold transition ${i===currentPage?'bg-[#3a523a] text-white shadow':'text-stone-700 hover:bg-amber-100'}">${i}</button>`;
        }
        nums += `<button type="button" data-psn-nav="${currentPage + 1}" class="px-2 py-1 text-stone-500 hover:text-stone-800 transition text-lg ${currentPage===totalPages?'opacity-30':''}" ${currentPage===totalPages?'disabled':''}>›</button>`;
        el.innerHTML = nums;

        nWrap.innerHTML = currentPage === totalPages
            ? '<div class="w-[100px]"></div>'
            : `<button type="button" data-psn-nav="${currentPage + 1}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-xs font-semibold px-4 py-2 rounded-full transition shadow">Selanjutnya</button>`;
    }

    window.psnNav = function(page) {
        const totalPages = Math.ceil(filteredData.length / PER_PAGE);
        if (page < 1 || page > totalPages) return;
        currentPage = page;
        render();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    // ── Init Modern Dropdowns & Filter Tahun Booking ───────────
    if (window.LandeuhSelect) {
        window.LandeuhSelect.initAll();
    }

    function initFilterTahunBooking() {
        const tahunSet = new Set();
        PESANAN_DATA.forEach(p => {
            if(p.raw_date) tahunSet.add(p.raw_date.split('-')[0]);
        });
        const tahunList = Array.from(tahunSet).sort((a,b) => b - a);
        if (window.LandeuhSelect) {
            const opts = [
                { value: 'semua', label: 'Semua Tahun', display: 'Tahun' },
                ...tahunList.map(th => ({ value: th, label: th }))
            ];
            window.LandeuhSelect.setOptions('filterTahunBooking', opts, 'semua');
        }
    }
    initFilterTahunBooking();

    // ── Apply Filters (Search, Bulan, Tahun) ───────────────────
    function applyFilters() {
        const q = document.getElementById('searchPesanan').value.toLowerCase();
        const bulan = document.getElementById('filterBulanBooking').value;
        const tahun = document.getElementById('filterTahunBooking').value;

        filteredData = PESANAN_DATA.filter(p => {
            let matchSearch = true;
            if (q) {
                matchSearch = p.noPesanan.toLowerCase().includes(q) ||
                              p.pemesanNama.toLowerCase().includes(q) ||
                              p.namaTamu.toLowerCase().includes(q) ||
                              p.akomodasi.toLowerCase().includes(q);
            }
            
            let matchBulan = true;
            let matchTahun = true;
            let matchJenis = true;
            const jenisLayanan = document.getElementById('filterJenisLayanan').value;
            
            if (jenisLayanan === 'Reguler' && p.isCorporate) matchJenis = false;
            if (jenisLayanan === 'Paket Corporate' && !p.isCorporate) matchJenis = false;

            if (p.raw_date) {
                const parts = p.raw_date.split('-'); // [YYYY, MM, DD]
                if (parts.length === 3) {
                    if (bulan !== 'semua') matchBulan = (parts[1] === bulan);
                    if (tahun !== 'semua') matchTahun = (parts[0] === tahun);
                }
            }

            return matchSearch && matchBulan && matchTahun && matchJenis;
        });

        sortFilteredData();

        currentPage = 1;
        render();
    }

    document.getElementById('searchPesanan').addEventListener('input', applyFilters);
    document.getElementById('filterBulanBooking').addEventListener('change', applyFilters);
    document.getElementById('filterTahunBooking').addEventListener('change', applyFilters);
    document.getElementById('filterJenisLayanan').addEventListener('change', applyFilters);

    // ── Sort Selector ──────────────────────────────────────────
    document.getElementById('sortPesanan').addEventListener('change', function() {
        sortMode = this.value || 'tanggal-desc';
        sortFilteredData();
        currentPage = 1;
        render();
    });

    // ── PDF ────────────────────────────────────────────────────
    window.openModalCetakPdfPesanan = function() {
        const modal = document.getElementById('modalCetakPdfPesanan');
        window.LandeuhSelect?.initAll(modal);

        let years = new Set();
        PESANAN_DATA.forEach(p => {
            if (p.raw_date) years.add(p.raw_date.substring(0, 4));
        });
        years = Array.from(years).sort((a,b) => b - a);

        if (window.LandeuhSelect) {
            const yearOpts = [
                { value: 'semua', label: 'Semua Tahun' },
                ...years.map(y => ({ value: y, label: y }))
            ];
            window.LandeuhSelect.setOptions('filterTahunPesanan', yearOpts, 'semua');
        }

        modal.classList.remove('hidden');
    };

    window.closeModalCetakPdfPesanan = function() {
        document.getElementById('modalCetakPdfPesanan').classList.add('hidden');
    };

    window.prosesCetakPdfPesanan = function() {
        const bulan = document.getElementById('filterBulanPesanan').value;
        const tahun = document.getElementById('filterTahunPesanan').value;
        
        let dataToPrint = PESANAN_DATA;
        let titleSuffix = '';
        
        const monthNames = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        
        let periodeString = 'Semua Periode';
        if (bulan !== 'semua' && tahun !== 'semua') {
            periodeString = `${monthNames[parseInt(bulan)]} ${tahun}`;
        } else if (bulan === 'semua' && tahun !== 'semua') {
            periodeString = `Semua Bulan Tahun ${tahun}`;
        } else if (bulan !== 'semua' && tahun === 'semua') {
            periodeString = `Bulan ${monthNames[parseInt(bulan)]} (Semua Tahun)`;
        }

        const now = new Date();
        const dicetak = `${now.getDate()} ${monthNames[now.getMonth()+1]} ${now.getFullYear()} ${now.getHours().toString().padStart(2, '0')}.${now.getMinutes().toString().padStart(2, '0')} WIB`;

        if (bulan !== 'semua' || tahun !== 'semua') {
            dataToPrint = PESANAN_DATA.filter(p => {
                if (!p.raw_date) return false;
                const pTahun = p.raw_date.substring(0, 4);
                const pBulan = p.raw_date.substring(5, 7);
                
                let match = true;
                if (tahun !== 'semua' && pTahun !== tahun) match = false;
                if (bulan !== 'semua' && pBulan !== bulan) match = false;
                
                return match;
            });
        }
        
        
        if (dataToPrint.length === 0) {
            window.showAdminAlertModal?.({
                type: 'info',
                title: 'Data Tidak Ditemukan',
                message: 'Tidak ada data pesanan pada periode bulan dan tahun yang dipilih.'
            });
            return;
        }

        const rows = dataToPrint.map((p,i) => {
            let displayStatus = 'Sukses / Lunas';
            if (p.status === 'rescheduled') displayStatus = 'Reschedule';
            if (p.status === 'reschedule_pending') displayStatus = 'Reschedule Diajukan';
            if (p.status === 'reschedule_rejected') displayStatus = 'Sukses / Lunas (Ajuan Reschedule Ditolak)';
            if (p.status === 'pending') displayStatus = 'Belum Dibayar';
            
            const scheduleTxt = (p.isContiguous === false && p.scheduleSummary) ? p.scheduleSummary : `${p.checkin} — ${p.checkout}`;
            return `<tr>
                <td>${i+1}</td><td>${p.noPesanan}</td>
                <td>${p.pemesanNama}<br>${p.pemesanTelp}</td>
                <td>${p.namaTamu}</td><td>${p.akomodasi}</td>
                <td>${p.malam} mlm</td><td>${scheduleTxt}</td>
                <td>${p.tanggalDipesan}</td>
                <td class="num-col">${fmt(p.total)}</td><td>${p.metode}</td>
                <td>${displayStatus}</td>
            </tr>`;
        }).join('');

        // Calculate total omset
        const totalOmset = dataToPrint.reduce((sum, p) => sum + Number(p.total), 0);

        const w = window.open('','_blank');
        w.document.write(`<!DOCTYPE html><html><head><title>Laporan Pesanan</title></head>
        <body>
        <div class="header-container">
            <img id="printLogoImg" src="${window.location.origin}/images/logo-landeuh.webp" class="logo" alt="Logo">
            <div class="header-text">
                <h2>LAPORAN DATA PESANAN</h2>
                <h3>Landeuh Riverside Camp</h3>
                <p>Periode : ${periodeString || 'Semua Periode'}</p>
                <p>Dicetak : ${typeof dicetak !== 'undefined' ? dicetak : ''}</p>
            </div>
        </div>
        <table><thead><tr><th>No</th><th>No. Pesanan</th><th>Pemesan</th><th>Tamu</th><th>Akomodasi</th><th>Malam</th><th>Tanggal Check-in — Check-out</th><th>Tanggal Booking</th><th>Total</th><th>Metode</th><th>Status</th></tr></thead>
        <tbody>${rows}</tbody></table>
        <div class="omset-box">
            <span class="omset-label">Total Omset (${periodeString || 'Semua Periode'}):</span>
            <span class="omset-value">Rp ${fmt(totalOmset)}</span>
        </div>
        </body></html>`);
        w.document.close();
        const printStyle = w.document.createElement('style');
        const activeNonce = @json($cspNonce ?? '');
        if (activeNonce) printStyle.setAttribute('nonce', activeNonce);
        printStyle.textContent = `*{margin:0;padding:0;box-sizing:border-box}body{font-family:Arial,sans-serif;padding:1.5rem}
        .header-container{display:flex;align-items:center;margin-bottom:1.5rem;border-bottom:2px solid #3a523a;padding-bottom:1rem}
        .logo{width:80px;height:auto;margin-right:1.5rem}
        .header-text h2{font-size:1.3rem;color:#1a1a1a;margin-bottom:0.25rem;text-transform:uppercase;letter-spacing:0.5px}
        .header-text h3{font-size:1.1rem;color:#3a523a;margin-bottom:0.75rem;font-weight:600}
        .header-text p{font-size:0.85rem;color:#444;margin-bottom:0.15rem}
        table{width:100%;border-collapse:collapse;font-size:0.7rem}
        th,td{border:1px solid #ccc;padding:4px 6px;text-align:left}
        td.num-col{text-align:right}
        th{background:#3a523a;color:#fff}tr:nth-child(even){background:#f9f3e8}
        .omset-box{margin-top:1rem;padding:10px 14px;border:2px solid #3a523a;border-radius:8px;display:flex;justify-content:space-between;align-items:center;font-size:0.85rem}
        .omset-label{font-weight:bold;color:#3a523a}
        .omset-value{font-weight:bold;font-size:1rem;color:#1a1a1a}
        @media print{body{padding:0.5rem}}`;
        w.document.head.appendChild(printStyle);
        const logoImg = w.document.getElementById('printLogoImg');
        if (logoImg && !logoImg.complete) {
            logoImg.addEventListener('load', () => w.print(), { once: true });
            logoImg.addEventListener('error', () => w.print(), { once: true });
        } else {
            w.print();
        }
        
        // Log activity cetak PDF
        fetch('/admin/pesanan/log-cetak', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                bulan: bulan !== 'semua' ? monthNames[parseInt(bulan)] : 'Semua Bulan',
                tahun: tahun !== 'semua' ? tahun : 'Semua Tahun'
            })
        }).catch(e => console.error(e));

        closeModalCetakPdfPesanan();
    };

    // ── Hapus Pesanan ──────────────────────────────────────────
    window.hapusPesanan = async function(id, noPesanan) {
        const confirmed = await window.showAdminConfirmModal?.({
            type: 'danger',
            title: `Hapus Pesanan #${noPesanan}?`,
            message: 'Pesanan ini akan dihapus permanen dan tindakan ini tercatat dalam log aktivitas admin.',
            confirmText: 'Ya, Hapus Pesanan',
            cancelText: 'Batal'
        });
        if (!confirmed) {
            return;
        }

        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch(`/admin/pesanan/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (res.ok && data.success) {
                const idxA = PESANAN_DATA.findIndex(p => p.id === id);
                if (idxA !== -1) PESANAN_DATA.splice(idxA, 1);
                const idxB = filteredData.findIndex(p => p.id === id);
                if (idxB !== -1) filteredData.splice(idxB, 1);
                render();
                window.showAdminAlertModal?.({
                    type: 'success',
                    title: 'Pesanan Dihapus',
                    message: data.message || `Pesanan #${noPesanan} berhasil dihapus.`
                });
            } else {
                window.showAdminAlertModal?.({
                    type: 'error',
                    title: 'Gagal Menghapus Pesanan',
                    message: data.message || 'Gagal menghapus pesanan.'
                });
            }
        } catch (e) {
            console.error(e);
            window.showAdminAlertModal?.({
                type: 'error',
                title: 'Kesalahan Jaringan',
                message: 'Terjadi kesalahan jaringan saat menghapus pesanan.'
            });
        }
    };

    document.getElementById('btnOpenCetakPdfPesanan')?.addEventListener('click', openModalCetakPdfPesanan);
    document.getElementById('btnShowInfoTambahan')?.addEventListener('click', showModalInfoTambahan);
    document.getElementById('btnCloseInfoTambahan')?.addEventListener('click', closeModalInfoTambahan);
    document.getElementById('modalCetakPdfPesanan')?.addEventListener('click', function(e) {
        if (e.target === this) closeModalCetakPdfPesanan();
    });
    document.getElementById('btnCloseCetakPdfPesananTop')?.addEventListener('click', closeModalCetakPdfPesanan);
    document.getElementById('btnCancelCetakPdfPesanan')?.addEventListener('click', closeModalCetakPdfPesanan);
    document.getElementById('btnSubmitCetakPdfPesanan')?.addEventListener('click', prosesCetakPdfPesanan);

    document.getElementById('pesananBody')?.addEventListener('click', function(e) {
        const delBtn = e.target.closest('[data-psn-delete]');
        if (delBtn) {
            hapusPesanan(
                Number(delBtn.getAttribute('data-psn-delete')),
                delBtn.getAttribute('data-psn-no') || ''
            );
        }
    });

    ['btnKembaliPsn', 'pesananPagination', 'btnNextPsn'].forEach(containerId => {
        document.getElementById(containerId)?.addEventListener('click', function(e) {
            const navBtn = e.target.closest('[data-psn-nav]');
            if (navBtn && !navBtn.disabled) {
                psnNav(Number(navBtn.getAttribute('data-psn-nav')));
            }
        });
    });

    render();
})();
</script>
@endpush
@endsection
