@extends('layouts.admin')
@section('content')

{{-- ============================================================
     DATA PELANGGAN — Tabel + Search + Sort + PDF
     ============================================================ --}}

@include('admin.pelanggan._modal-edit')

{{-- ── STAT CARD ──────────────────────────────────────────────── --}}
<div class="bg-[#fdf6e3]/80 backdrop-blur-sm rounded-2xl border border-amber-200/60 shadow-sm p-5 flex items-center justify-between mb-6">
    <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-[#3a523a]/10 flex items-center justify-center shrink-0">
            <iconify-icon icon="lucide:users" class="text-2xl text-[#3a523a]"></iconify-icon>
        </div>
        <div>
            <p class="text-xs font-semibold text-stone-500 tracking-wider uppercase">Jumlah Data Pelanggan</p>
        </div>
    </div>
    <p class="text-3xl font-extrabold text-stone-800" id="statPelanggan">—</p>
</div>

{{-- ── TOOLBAR ────────────────────────────────────────────────── --}}
<div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 mb-5">
    <div class="relative w-full sm:flex-1 sm:max-w-xs">
        <span class="absolute inset-y-0 left-3.5 flex items-center text-stone-400 pointer-events-none">
            <iconify-icon icon="lucide:search" class="text-base"></iconify-icon>
        </span>
        <input type="text" id="searchPelanggan" placeholder="Cari pelanggan…"
            class="w-full pl-9 pr-4 py-2.5 min-h-[42px] rounded-xl border border-stone-200 bg-white/90 text-stone-800 text-sm
                   placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition"/>
    </div>
    <div class="grid grid-cols-2 gap-2.5 w-full sm:w-auto sm:flex sm:items-center sm:flex-1 sm:justify-between">
        <button id="btnSortNama"
            class="w-full sm:w-auto flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 min-h-[42px] rounded-xl font-bold text-xs sm:text-sm text-[#fdf6e3]
                   bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a]
                   shadow-md transition-all active:scale-[0.98] cursor-pointer">
            <span>Nama</span> <iconify-icon icon="lucide:arrow-up-down" class="text-sm"></iconify-icon>
        </button>
        <button type="button" id="btnOpenCetakPdfPelanggan"
            class="w-full sm:w-auto flex items-center justify-center gap-2 px-3 sm:px-5 py-2.5 min-h-[42px] rounded-xl font-bold text-xs sm:text-sm text-[#fdf6e3]
                   bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a]
                   shadow-lg shadow-green-900/20 transition-all active:scale-[0.98] whitespace-nowrap cursor-pointer">
            <iconify-icon icon="lucide:printer" class="text-sm sm:text-base shrink-0"></iconify-icon>
            <span>Cetak Laporan PDF</span>
        </button>
    </div>
</div>

{{-- ── TABLE ──────────────────────────────────────────────────── --}}
<div class="bg-[#fdf6e3]/80 backdrop-blur-sm rounded-2xl border border-amber-200/60 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b-2 border-amber-300/60">
                    <th class="px-4 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider w-[50px]">No.</th>
                    <th class="px-4 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider">Nama Lengkap</th>
                    <th class="px-4 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider">Email</th>
                    <th class="px-4 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider">No. Telepon</th>
                    <th class="px-4 py-3.5 text-left font-bold text-stone-700 text-xs uppercase tracking-wider">Tanggal Daftar</th>
                    <th class="px-4 py-3.5 text-center font-bold text-stone-700 text-xs uppercase tracking-wider w-[140px]">Tindakan</th>
                </tr>
            </thead>
            <tbody id="pelangganBody"></tbody>
        </table>
    </div>

    {{-- Pagination footer --}}
    <div class="flex items-center justify-between px-5 py-4 border-t border-amber-200/40">
        <div class="text-xs text-stone-500" id="pelangganInfo"></div>
        <div class="flex items-center gap-1" id="pelangganPagination"></div>
    </div>
</div>

{{-- ── TOAST ──────────────────────────────────────────────────── --}}
<div id="adminToast"
    class="fixed bottom-6 right-6 z-[200] flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-xl
           bg-[#1e2d1e] text-white text-sm font-medium opacity-0 pointer-events-none transition-all duration-300">
    <iconify-icon icon="lucide:check-circle" class="text-green-400 text-lg shrink-0"></iconify-icon>
    <span id="adminToastMsg">Berhasil!</span>
</div>

{{-- ── MODAL CETAK PDF ────────────────────────────────────────── --}}
<div id="modalCetakPdfPelanggan" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm hidden">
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
                <button type="button" id="btnCloseCetakPdfPelangganTop" aria-label="Tutup modal cetak PDF"
                    class="p-1.5 rounded-xl text-stone-500 hover:bg-stone-200/60 hover:text-stone-800 transition cursor-pointer">
                    <iconify-icon icon="lucide:x" class="text-lg"></iconify-icon>
                </button>
            </div>
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">Bulan</label>
                    <div class="landeuh-select relative select-none w-full" data-modern-select data-select-id="filterBulanPelanggan" data-menu-min-width="200">
                        <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false">
                            <span class="flex items-center gap-2 min-w-0 flex-1">
                                <iconify-icon icon="lucide:calendar" class="text-sm text-stone-400 shrink-0"></iconify-icon>
                                <span class="landeuh-select-label truncate">Semua Bulan</span>
                            </span>
                            <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
                        </button>
                        <input type="hidden" id="filterBulanPelanggan" value="semua">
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
                    <div class="landeuh-select relative select-none w-full" data-modern-select data-select-id="filterTahunPelanggan" data-menu-min-width="200">
                        <button type="button" class="landeuh-select-trigger" aria-haspopup="listbox" aria-expanded="false">
                            <span class="flex items-center gap-2 min-w-0 flex-1">
                                <iconify-icon icon="lucide:calendar-range" class="text-sm text-stone-400 shrink-0"></iconify-icon>
                                <span class="landeuh-select-label truncate">Semua Tahun</span>
                            </span>
                            <iconify-icon icon="lucide:chevron-down" class="landeuh-select-chevron text-sm text-stone-400 shrink-0 transition-transform duration-150"></iconify-icon>
                        </button>
                        <input type="hidden" id="filterTahunPelanggan" value="semua">
                        <div class="landeuh-select-menu hidden" role="listbox">
                            <button type="button" class="landeuh-select-option" data-value="semua">Semua Tahun</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-end gap-2.5 pt-3 border-t border-amber-200/50">
                <button type="button" id="btnCancelCetakPdfPelanggan" class="min-h-[42px] px-5 py-2 rounded-xl text-sm font-semibold text-stone-700 bg-stone-200/80 hover:bg-stone-300/80 transition cursor-pointer">Batal</button>
                <button type="button" id="btnSubmitCetakPdfPelanggan" class="min-h-[42px] px-5 py-2 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-[#2d4a2d] to-[#3d6b3d] hover:from-[#3d6b3d] hover:to-[#4a824a] shadow transition flex items-center gap-2 cursor-pointer">
                    <iconify-icon icon="lucide:printer" class="text-sm"></iconify-icon> Cetak
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
(function(){
    // ── Real Data Pelanggan ─────────────────────────────────────
    const PELANGGAN_DATA = @json($pelanggans);

    const PER_PAGE = 18;
    let currentPage = 1;
    let filteredData = [...PELANGGAN_DATA];
    let sortAsc = true;

    // ── Render Daftar ──────────────────────────────────────────
    function render() {
        const start = (currentPage - 1) * PER_PAGE;
        const page  = filteredData.slice(start, start + PER_PAGE);
        const tbody = document.getElementById('pelangganBody');

        tbody.innerHTML = page.map((p, i) => `
            <tr class="border-b border-stone-100 hover:bg-amber-50/40 transition">
                <td class="px-4 py-3 text-stone-600 font-semibold">${start + i + 1}</td>
                <td class="px-4 py-3 text-stone-800 font-medium">${p.nama}</td>
                <td class="px-4 py-3 text-stone-600">${p.email}</td>
                <td class="px-4 py-3 text-stone-600">${p.telp}</td>
                <td class="px-4 py-3 text-stone-600 whitespace-nowrap">${p.tanggal_daftar}</td>
                <td class="px-4 py-3 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <button type="button" data-plg-edit="${p.id}"
                            class="w-9 h-9 rounded-lg bg-amber-400 hover:bg-amber-500 text-white flex items-center justify-center transition shadow-sm active:scale-95">
                            <iconify-icon icon="lucide:pencil" class="text-base"></iconify-icon>
                        </button>
                        <button type="button" data-plg-delete="${p.id}"
                            class="w-9 h-9 rounded-lg bg-red-500 hover:bg-red-600 text-white flex items-center justify-center transition shadow-sm active:scale-95">
                            <iconify-icon icon="lucide:trash-2" class="text-base"></iconify-icon>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');

        document.getElementById('statPelanggan').textContent = PELANGGAN_DATA.length;
        document.getElementById('pelangganInfo').textContent = `Terdiri dari ${filteredData.length} pelanggan`;
        renderPagination();
    }

    // ── Pagination ─────────────────────────────────────────────
    function renderPagination() {
        const total      = filteredData.length;
        const totalPages = Math.ceil(total / PER_PAGE);
        const el         = document.getElementById('pelangganPagination');
        if (totalPages <= 1) { el.innerHTML = ''; return; }

        let html = `<button type="button" data-plg-nav="${currentPage - 1}" class="px-2 py-1 text-stone-500 hover:text-stone-800 transition text-lg ${currentPage===1?'opacity-30':''}" ${currentPage===1?'disabled':''}>‹</button>`;
        for (let i = 1; i <= totalPages; i++) {
            html += `<button type="button" data-plg-nav="${i}" class="w-8 h-8 rounded-lg text-sm font-bold transition ${i===currentPage?'bg-[#3a523a] text-white shadow':'text-stone-700 hover:bg-amber-100'}">${i}</button>`;
        }
        html += `<button type="button" data-plg-nav="${currentPage + 1}" class="px-2 py-1 text-stone-500 hover:text-stone-800 transition text-lg ${currentPage===totalPages?'opacity-30':''}" ${currentPage===totalPages?'disabled':''}>›</button>`;
        el.innerHTML = html;
    }

    window.plgNav = function(page) {
        const totalPages = Math.ceil(filteredData.length / PER_PAGE);
        if (page < 1 || page > totalPages) return;
        currentPage = page;
        render();
    };

    // ── Search ─────────────────────────────────────────────────
    document.getElementById('searchPelanggan').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        filteredData = PELANGGAN_DATA.filter(p =>
            p.nama.toLowerCase().includes(q) || p.email.toLowerCase().includes(q) || p.telp.includes(q)
        );
        currentPage = 1;
        render();
    });

    // ── Sort ───────────────────────────────────────────────────
    document.getElementById('btnSortNama').addEventListener('click', function() {
        sortAsc = !sortAsc;
        filteredData.sort((a, b) => sortAsc ? a.nama.localeCompare(b.nama) : b.nama.localeCompare(a.nama));
        render();
    });

    // ── Hapus (AJAX Backend) ───────────────────────────────────
    window.hapusPelanggan = async function(id) {
        const confirmed = await window.showAdminConfirmModal?.({
            type: 'danger',
            title: 'Hapus Data Pelanggan?',
            message: 'Yakin ingin menghapus pelanggan ini dari sistem? Tindakan ini tidak dapat dibatalkan.',
            confirmText: 'Ya, Hapus',
            cancelText: 'Batal'
        });
        if (!confirmed) return;
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        
        fetch(`/admin/pelanggan/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const idx = PELANGGAN_DATA.findIndex(p => p.id === id);
                if (idx !== -1) PELANGGAN_DATA.splice(idx, 1);
                filteredData = filteredData.filter(p => p.id !== id);
                render();
                showToast('Pelanggan berhasil dihapus.', 'lucide:trash-2', 'text-red-400');
            } else {
                window.showAdminAlertModal?.({
                    type: 'error',
                    title: 'Gagal Menghapus Pelanggan',
                    message: data.message || 'Terjadi kesalahan saat menghapus pelanggan.'
                });
            }
        })
        .catch(err => {
            console.error('Error:', err);
            window.showAdminAlertModal?.({
                type: 'error',
                title: 'Kesalahan Koneksi',
                message: 'Terjadi kesalahan koneksi saat menghapus pelanggan.'
            });
        });
    };

    // ── Toast ──────────────────────────────────────────────────
    window.showToast = function(msg, icon = 'lucide:check-circle', color = 'text-green-400') {
        const t = document.getElementById('adminToast');
        const m = document.getElementById('adminToastMsg');
        m.textContent = msg;
        t.style.opacity = '1';
        setTimeout(() => { t.style.opacity = '0'; }, 2500);
    };

    // ── Expose data for modal ──────────────────────────────────
    window.PELANGGAN_DATA = PELANGGAN_DATA;
    window.renderPelangganTable = render;

    // ── PDF ────────────────────────────────────────────────────
    window.openModalCetakPdfPelanggan = function() {
        const modal = document.getElementById('modalCetakPdfPelanggan');
        window.LandeuhSelect?.initAll(modal);

        // Populate years dynamically based on data
        let years = new Set();
        PELANGGAN_DATA.forEach(p => {
            if (p.raw_date) {
                years.add(p.raw_date.substring(0, 4));
            }
        });
        years = Array.from(years).sort((a,b) => b - a);

        if (window.LandeuhSelect) {
            const yearOpts = [
                { value: 'semua', label: 'Semua Tahun' },
                ...years.map(y => ({ value: y, label: y }))
            ];
            window.LandeuhSelect.setOptions('filterTahunPelanggan', yearOpts, 'semua');
        }

        modal.classList.remove('hidden');
    };

    window.closeModalCetakPdfPelanggan = function() {
        document.getElementById('modalCetakPdfPelanggan').classList.add('hidden');
    };

    window.prosesCetakPdfPelanggan = function() {
        const bulan = document.getElementById('filterBulanPelanggan').value;
        const tahun = document.getElementById('filterTahunPelanggan').value;
        
        let dataToPrint = PELANGGAN_DATA;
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
            dataToPrint = PELANGGAN_DATA.filter(p => {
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
                message: 'Tidak ada data pelanggan pada periode bulan dan tahun yang dipilih.'
            });
            return;
        }

        const rows = dataToPrint.map((p,i) =>
            `<tr><td>${i+1}</td><td>${p.nama}</td><td>${p.email}</td><td>${p.telp}</td><td>${p.tanggal_daftar}</td></tr>`
        ).join('');
        const w = window.open('','_blank');
        w.document.write(`<!DOCTYPE html><html><head><title>Laporan Pelanggan</title></head>
        <body>
        <div class="header-container">
            <img id="printLogoImg" src="${window.location.origin}/images/logo-landeuh.webp" class="logo" alt="Logo">
            <div class="header-text">
                <h2>LAPORAN DATA PELANGGAN</h2>
                <h3>Landeuh Riverside Camp</h3>
                <p>Periode : ${periodeString || 'Semua Periode'}</p>
                <p>Dicetak : ${typeof dicetak !== 'undefined' ? dicetak : ''}</p>
            </div>
        </div>
        <table><thead><tr><th>No</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Tanggal Daftar</th></tr></thead>
        <tbody>${rows}</tbody></table></body></html>`);
        w.document.close();
        const printStyle = w.document.createElement('style');
        const activeNonce = @json($cspNonce ?? '');
        if (activeNonce) printStyle.setAttribute('nonce', activeNonce);
        printStyle.textContent = `*{margin:0;padding:0;box-sizing:border-box}body{font-family:Arial,sans-serif;padding:2rem}
        .header-container{display:flex;align-items:center;margin-bottom:1.5rem;border-bottom:2px solid #3a523a;padding-bottom:1rem}
        .logo{width:80px;height:auto;margin-right:1.5rem}
        .header-text h2{font-size:1.3rem;color:#1a1a1a;margin-bottom:0.25rem;text-transform:uppercase;letter-spacing:0.5px}
        .header-text h3{font-size:1.1rem;color:#3a523a;margin-bottom:0.75rem;font-weight:600}
        .header-text p{font-size:0.85rem;color:#444;margin-bottom:0.15rem}
        table{width:100%;border-collapse:collapse;font-size:0.85rem}
        th,td{border:1px solid #ccc;padding:6px 10px;text-align:left}
        th{background:#3a523a;color:#fff}tr:nth-child(even){background:#f9f3e8}
        @media print{body{padding:0.5rem}}`;
        w.document.head.appendChild(printStyle);
        const logoImg = w.document.getElementById('printLogoImg');
        if (logoImg && !logoImg.complete) {
            logoImg.addEventListener('load', () => w.print(), { once: true });
            logoImg.addEventListener('error', () => w.print(), { once: true });
        } else {
            w.print();
        }
        
        closeModalCetakPdfPelanggan();
    };

    document.getElementById('btnOpenCetakPdfPelanggan')?.addEventListener('click', openModalCetakPdfPelanggan);
    document.getElementById('modalCetakPdfPelanggan')?.addEventListener('click', function(e) {
        if (e.target === this) closeModalCetakPdfPelanggan();
    });
    document.getElementById('btnCloseCetakPdfPelangganTop')?.addEventListener('click', closeModalCetakPdfPelanggan);
    document.getElementById('btnCancelCetakPdfPelanggan')?.addEventListener('click', closeModalCetakPdfPelanggan);
    document.getElementById('btnSubmitCetakPdfPelanggan')?.addEventListener('click', prosesCetakPdfPelanggan);

    document.getElementById('pelangganBody')?.addEventListener('click', function(e) {
        const editBtn = e.target.closest('[data-plg-edit]');
        if (editBtn) {
            openModalEditPelanggan(Number(editBtn.getAttribute('data-plg-edit')));
            return;
        }
        const delBtn = e.target.closest('[data-plg-delete]');
        if (delBtn) {
            hapusPelanggan(Number(delBtn.getAttribute('data-plg-delete')));
        }
    });

    document.getElementById('pelangganPagination')?.addEventListener('click', function(e) {
        const navBtn = e.target.closest('[data-plg-nav]');
        if (navBtn && !navBtn.disabled) {
            plgNav(Number(navBtn.getAttribute('data-plg-nav')));
        }
    });

    render();
})();
</script>
@endpush
@endsection
