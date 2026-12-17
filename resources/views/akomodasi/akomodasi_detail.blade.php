@extends('layouts.app')
@section('title', 'Pilihan Akomodasi & Glamping Tepi Sungai Bogor - Landeuh Village')
@section('meta_description', 'Pilihan lengkap glamping, kabin kayu, dan rumah industrial tepi sungai di Landeuh Village Bogor. Dilengkapi fasilitas nyaman, api unggun, & akses langsung ke sungai.')
@section('meta_keywords', 'glamping bogor, kabin kayu bogor, rumah industrial bogor, penginapan tepi sungai bogor, sewa villa bogor, akomodasi landeuh village')
@section('canonical_url', url('/akomodasi'))

{{-- Hide footer on this page --}}
@section('hide_footer', true)

@section('content')
{{-- Search Bar Fixed --}}
<div id="searchBarFixed" class="sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-2 sm:px-4">
        <div class="flex flex-row items-stretch gap-1.5 sm:gap-2 md:gap-3 backdrop-blur-md bg-white/40 rounded-b-2xl px-2.5 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 border-x border-b border-gray-200 shadow-sm transition-all duration-300">
            <div class="flex-1 min-w-0 bg-white rounded-xl px-2.5 sm:px-4 py-2 sm:py-2.5 border border-gray-200 relative cursor-pointer" id="akomodasiPickerContainer">
                <div class="flex items-center gap-1.5 sm:gap-2 h-full min-w-0" id="akomodasiPickerTrigger">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                    <div class="flex-1 text-sm sm:text-base text-gray-900 select-none truncate" id="akomodasiPickerLabel">Semua Akomodasi</div>
                    <div class="flex items-center text-gray-400 transition-transform duration-300 shrink-0" id="akomodasiPickerChevron">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 sm:w-4 sm:h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </div>
                </div>
                <div class="absolute top-[calc(100%+0.5rem)] left-0 w-full min-w-[200px] bg-white rounded-2xl shadow-[0_15px_40px_-10px_rgba(0,0,0,0.2)] border border-gray-100 py-2 hidden z-50" id="akomodasiPickerDropdown">
                    <div class="flex flex-col">
                        <button class="akomodasi-opt w-full text-left px-5 py-3 hover:bg-blue-600 hover:text-white transition-colors text-gray-700 text-sm font-medium" data-jenis-key="all">Semua Akomodasi</button>
                        <button class="akomodasi-opt w-full text-left px-5 py-3 hover:bg-blue-600 hover:text-white transition-colors text-gray-700 text-sm font-medium" data-jenis-key="opt-cabin">Cabin</button>
                        <button class="akomodasi-opt w-full text-left px-5 py-3 hover:bg-blue-600 hover:text-white transition-colors text-gray-700 text-sm font-medium" data-jenis-key="opt-industrial">Rumah Industrial</button>
                        <button class="akomodasi-opt w-full text-left px-5 py-3 hover:bg-blue-600 hover:text-white transition-colors text-gray-700 text-sm font-medium" data-jenis-key="opt-glamping">Glamping</button>
                    </div>
                </div>
                <input type="hidden" id="filterJenis" value="Semua Akomodasi">
            </div>
            
            <div class="shrink-0 bg-white rounded-xl px-2.5 sm:px-4 py-2 sm:py-2.5 border border-gray-200 relative cursor-pointer" id="guestPickerContainer">
                <div class="flex items-center gap-1.5 sm:gap-2 h-full min-w-0" id="guestPickerTrigger">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                    <span class="text-sm sm:text-base text-gray-900 select-none whitespace-nowrap" id="guestPickerLabel">2 Tamu</span>
                    <div class="flex items-center text-gray-400 transition-transform duration-300 shrink-0" id="guestPickerChevron">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 sm:w-4 sm:h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </div>
                </div>
                <!-- Custom Dropdown Menu (Traveloka Style) -->
                <div class="absolute top-[calc(100%+0.5rem)] right-0 w-[220px] sm:w-[240px] bg-white rounded-2xl shadow-[0_15px_40px_-10px_rgba(0,0,0,0.2)] border border-gray-100 py-4 px-4 hidden z-50 cursor-default" id="guestPickerDropdown">
                    <div class="flex flex-col gap-4">
                        <!-- Tamu -->
                        <div class="flex items-center justify-between">
                            <div class="flex flex-col">
                                <span class="text-sm font-semibold text-gray-800">Tamu</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <button type="button" id="ako-btn-min-dewasa" class="w-8 h-8 flex items-center justify-center rounded-full border border-red-300 text-red-500 hover:bg-red-50 transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" /></svg>
                                </button>
                                <span class="text-sm font-semibold w-4 text-center" id="ako-val-dewasa">2</span>
                                <button type="button" id="ako-btn-plus-dewasa" class="w-8 h-8 flex items-center justify-center rounded-full border border-emerald-400 text-emerald-600 hover:bg-emerald-50 transition cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mt-2 text-right border-t border-gray-100 pt-3">
                            <button type="button" id="ako-btn-done-dewasa" class="text-sm font-bold text-[#3a523a] hover:text-[#2c402c] transition">Selesai</button>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="filterGuestsDewasa" value="2">
            </div>
        </div>
    </div>
</div>

{{-- Akomodasi List --}}
<div class="relative w-full overflow-x-clip">
    <x-batik-ornaments top-class="top-6" />
    <div class="relative z-10 max-w-7xl mx-auto px-4 py-6 min-h-screen">

    {{-- Filter Banner (shown when ?jenis= is in URL) --}}
    <!-- <div id="filterBannerWrap" class="relative z-10 mb-4 hidden">
        <div class="flex items-center gap-3 bg-[#3a523a]/10 border border-[#3a523a]/30 rounded-xl px-4 py-3">
            <iconify-icon icon="lucide:filter" class="text-[#3a523a] text-lg shrink-0"></iconify-icon>
            <div class="flex-1">
                <span class="text-sm font-semibold text-[#3a523a]">Menampilkan unit: </span>
                <span id="filterBannerLabel" class="text-sm font-bold text-[#1e3a1e]"></span>
            </div>
            <a href="/akomodasi" class="flex items-center gap-1 text-xs font-semibold text-gray-500 hover:text-red-500 transition">
                <iconify-icon icon="lucide:x-circle"></iconify-icon> Hapus Filter
            </a>
        </div>
    </div> -->

    <div id="akomodasiList" class="relative z-10 flex flex-col gap-5"></div>

    {{-- Pagination --}}
    <div id="paginationWrapper" class="relative z-10 flex items-center justify-between mt-8 mb-4">
        <div id="btnKembaliWrap"></div>
        <div id="paginationControls" class="flex items-center gap-1 flex-1 justify-center"></div>
        <div id="btnNextWrap" class="min-w-[100px] text-right"></div>
    </div>
    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox" class="fixed inset-0 z-[200] bg-black/80 hidden items-center justify-center">
    <button type="button" id="lbCloseBtn" class="absolute top-4 right-4 text-white text-3xl font-bold z-10 hover:text-gray-300 transition">&times;</button>
    <button type="button" id="lbBtnPrev" class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-4xl font-bold z-10 hover:text-gray-300 transition">‹</button>
    <button type="button" id="lbBtnNext" class="absolute right-4 top-1/2 -translate-y-1/2 text-white text-4xl font-bold z-10 hover:text-gray-300 transition">›</button>
    <img id="lbImg" src="" class="max-w-[90vw] max-h-[85vh] object-contain rounded-xl shadow-2xl transition-opacity duration-300" alt="">
</div>

<style nonce="{{ $cspNonce ?? '' }}">
.ako-card{background:rgba(253,246,227,0.55);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.4);border-radius:1rem;box-shadow:0 2px 12px rgba(0,0,0,0.06);transition:transform 0.2s,box-shadow 0.2s;min-height:250px;position:relative}
.ako-card:hover{transform:translateY(-2px);box-shadow:0 6px 24px rgba(0,0,0,0.1)}
.img-grid{display:grid;grid-template-columns:repeat(3,1fr);grid-template-rows:5fr 3fr;gap:2px;width:300px;min-width:300px;align-self:stretch;overflow:hidden;border-radius:0.75rem 0 0 0.75rem;cursor:pointer}
.img-grid .img-main{grid-column:span 3;overflow:hidden;position:relative}
.img-grid .img-thumb{overflow:hidden;position:relative}
.img-grid img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 0.3s}
.img-grid img:hover{transform:scale(1.05)}
.img-grid .overlay-label{position:absolute;inset:0;background:rgba(0,0,0,0.4);display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.75rem;font-weight:600}
@media(max-width:768px){.img-grid{width:100%;height:220px;border-radius:0.75rem 0.75rem 0 0}}
/* Price Info Modal */
.price-info-modal-overlay{position:fixed;inset:0;z-index:300;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity 0.25s ease}
.price-info-modal-overlay.active{opacity:1;pointer-events:auto}
.price-info-modal{background:#fff;border-radius:1.25rem;padding:1.5rem;box-shadow:0 20px 60px rgba(0,0,0,0.2);max-width:380px;width:90%;transform:scale(0.92);transition:transform 0.25s ease}
.price-info-modal-overlay.active .price-info-modal{transform:scale(1)}
.price-info-row{display:flex;align-items:center;gap:0.75rem;padding:0.65rem 0;border-bottom:1px solid #f3f0e8}
.price-info-row:last-child{border-bottom:none}
.price-info-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0}
.price-info-label{font-weight:600;font-size:0.85rem;min-width:90px}
.price-info-price{font-weight:700;font-size:0.9rem;flex:1;text-align:right}
.price-info-breakfast{font-size:0.75rem;color:#888;margin-top:2px}
.price-dot-weekday{background:#16a34a}
.price-dot-weekend{background:#ea580c}
.price-dot-highseason{background:#dc2626}
.price-label-weekday{color:#15803d}
.price-label-weekend{color:#c2410c}
.price-label-highseason{color:#dc2626}
.rate-badge-weekday{background-color:#15803d}
.rate-badge-weekend{background-color:#c2410c}
.rate-badge-highseason{background-color:#dc2626}
.fp-custom-footer{padding:8px 10px;background:#f8fafc;border-top:1px solid #e2e8f0;font-size:clamp(9px, 2.7vw, 11px);color:#334155;font-weight:600;display:flex;align-items:center;justify-content:space-between;gap:4px;border-bottom-left-radius:1.2rem;border-bottom-right-radius:1.2rem;box-sizing:border-box;white-space:nowrap;flex-wrap:nowrap;overflow:hidden}
.fp-footer-item{display:inline-flex;align-items:center;gap:3px;white-space:nowrap;min-width:0;flex-shrink:1}
.fp-footer-item--end{justify-content:flex-end}
.fp-in-label{color:#059669;font-weight:700;flex-shrink:0;white-space:nowrap}
.fp-out-label{color:#d97706;font-weight:700;flex-shrink:0;white-space:nowrap}
.fp-in-val,.fp-out-val{color:#0f172a;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.fp-footer-divider{width:1px;height:12px;background:#cbd5e1;flex-shrink:0;margin:0 2px}
</style>

{{-- Price Info Modal --}}
<div id="priceInfoModalOverlay" class="price-info-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="priceInfoModalTitle">
    <div id="priceInfoModalCard" class="price-info-modal">
        <div class="flex items-center justify-between mb-4">
            <h3 id="priceInfoModalTitle" class="text-base font-bold text-gray-900">Detail Harga</h3>
            <button type="button" id="priceInfoCloseBtn" aria-label="Tutup detail harga" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-600 hover:text-gray-900 transition cursor-pointer">&times;</button>
        </div>
        <div id="priceInfoModalContent"></div>
        <div class="text-[11px] text-gray-600 mt-3 text-right italic">/kamar/malam</div>
    </div>
</div>

{{-- Realtime Slot Unavailable Modal --}}
<div id="realtimeSlotModalOverlay" class="price-info-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="realtimeSlotModalTitle">
    <div id="realtimeSlotModalCard" class="price-info-modal">
        <div class="flex items-center justify-between mb-3">
            <h3 id="realtimeSlotModalTitle" class="text-base font-bold text-gray-900">Kamar Baru Saja Terpesan</h3>
            <button type="button" id="realtimeSlotCloseBtn" class="w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-700 transition cursor-pointer" aria-label="Tutup">&times;</button>
        </div>
        <p id="realtimeSlotModalMsg" class="text-sm text-gray-700 leading-relaxed mb-4"></p>
        <button type="button" id="realtimeSlotOkBtn" class="w-full min-h-[44px] bg-[#3a523a] hover:bg-[#2c402c] text-white text-sm font-bold rounded-xl transition cursor-pointer">Mengerti</button>
    </div>
</div>
<style nonce="{{ $cspNonce ?? '' }}">
    .flatpickr-day.selected,
    .flatpickr-day.startRange,
    .flatpickr-day.endRange,
    .flatpickr-day.selected.startRange,
    .flatpickr-day.selected.endRange {
        background: #2563eb !important;
        background-color: #2563eb !important;
        color: #ffffff !important;
        border-color: #2563eb !important;
        border-radius: 50% !important;
        font-weight: 700 !important;
    }

    .flatpickr-day.inRange {
        background: #dbeafe !important;
        box-shadow: -5px 0 0 #dbeafe, 5px 0 0 #dbeafe !important;
        color: #1e40af !important;
    }

    .flatpickr-day.flatpickr-disabled.booked-date {
        background-color: #e5e7eb !important; /* bg-gray-200 */
        border-color: transparent !important;
        color: #9ca3af !important; /* text-gray-400 */
        border-radius: 50% !important;
        text-decoration: line-through; /* Optional styling to emphasize disabled state */
    }
</style>
@endsection

@push('scripts')
<script src="{{ asset('vendor/iconify/iconify-icon.min.js') }}"></script>
<script nonce="{{ $cspNonce ?? '' }}">
    const AKOMODASI_DATA = @json($accommodations);
    let DATE_SETTINGS = @json($dateSettings);
</script>
<script nonce="{{ $cspNonce ?? '' }}">
(function(){
    const PER_PAGE = 15;
    let currentPage = 1;
    let filteredData = [...AKOMODASI_DATA];
    const basePath = "{{ asset('images/akomodasi') }}";
    let lbImages=[], lbIdx=0;

    function resolveImgUrl(url) {
        if (!url) return '/images/placeholder.jpg';
        if (typeof url !== 'string') {
            try {
                if (Array.isArray(url) && url.length > 0) return resolveImgUrl(url[0]);
                url = String(url);
            } catch(e) {
                return '/images/placeholder.jpg';
            }
        }
        
        // Bersihkan escape characters jika ada (misal \/ atau \")
        url = url.replace(/\\/g, '');
        url = url.replace(/"/g, '');
        url = url.replace(/'/g, '');
        url = url.replace(/\[/g, '');
        url = url.replace(/\]/g, '');

        // Jika url berisi multiple url karena dipisahkan koma
        if (url.includes(',')) {
            url = url.split(',')[0].trim();
        }

        if (url.startsWith('http://') || url.startsWith('https://') || url.startsWith('data:')) {
            return url;
        }
        return url.startsWith('/') ? url : '/' + url;
    }

    // Lightbox
    window.openLightbox=function(id){
        const item = AKOMODASI_DATA.find(d => d.id === id);
        const images = Array.isArray(item.gambar) ? item.gambar : (item.gambar ? [item.gambar] : []);
        lbImages = images.map(g => resolveImgUrl(g));
        if(lbImages.length===0) lbImages=['/images/akomodasi/cabin1/a.webp'];
        lbIdx=0;
        showLbImg();
        document.getElementById('lightbox').classList.remove('hidden');
        document.getElementById('lightbox').classList.add('flex');
    };
    window.closeLightbox=function(e){
        if(e&&e.target!==document.getElementById('lightbox'))return;
        document.getElementById('lightbox').classList.add('hidden');
        document.getElementById('lightbox').classList.remove('flex');
    };
    window.lbPrev=function(){if(lbIdx>0){lbIdx--;showLbImg();}};
    window.lbNext=function(){if(lbIdx<lbImages.length-1){lbIdx++;showLbImg();}};
    function showLbImg(){
        document.getElementById('lbImg').src=lbImages[lbIdx];
        document.getElementById('lbBtnPrev').style.display=lbIdx===0?'none':'';
        document.getElementById('lbBtnNext').style.display=lbIdx>=lbImages.length-1?'none':'';
    }

    function fmt(n){
        return 'IDR\u00A0' + Number(n).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
    }
    
    // Helper to get date type
    function getDateType(dateObj) {
        const year = dateObj.getFullYear();
        const month = String(dateObj.getMonth() + 1).padStart(2, '0');
        const day = String(dateObj.getDate()).padStart(2, '0');
        const dateString = `${year}-${month}-${day}`;
        
        const daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
        const dayName = daysIndo[dateObj.getDay()];

        // 1. Check Highseason
        const hsSettings = DATE_SETTINGS.filter(d => d.type === 'highseason');
        for (let hs of hsSettings) {
            if (hs.dates && hs.dates.includes(dateString)) return 'highseason';
        }

        // 2. Check Weekend
        const weSetting = DATE_SETTINGS.find(d => d.type === 'weekend');
        if (weSetting && weSetting.dates) {
            if (weSetting.dates.includes(dateString) || weSetting.dates.includes(dayName)) return 'weekend';
        }

        return 'weekday';
    }

    function calculateDynamicTotal(item, nights) {
        let startDate = new Date();
        const cardDates = window.akoDateState[item.id];
        if (cardDates && cardDates.length > 0) {
            startDate = new Date(cardDates[0]);
        }
        
        let total = 0;
        let currentDate = new Date(startDate);
        for (let i = 0; i < nights; i++) {
            const type = getDateType(currentDate);
            if (type === 'highseason') total += Number(item.hargaHighseason);
            else if (type === 'weekend') total += Number(item.hargaWeekend);
            else total += Number(item.hargaWeekday);
            
            currentDate.setDate(currentDate.getDate() + 1);
        }
        return total;
    }

    // Get the active rate for check-in date (for display purposes)
    function getActiveRate(item) {
        let startDate = new Date();
        const cardDates = window.akoDateState[item.id];
        if (cardDates && cardDates.length > 0) {
            startDate = new Date(cardDates[0]);
        }
        const type = getDateType(startDate);
        if (type === 'highseason') return { price: Number(item.hargaHighseason), label: 'Highseason', color: '#dc2626', cls: 'rate-badge-highseason' };
        if (type === 'weekend') return { price: Number(item.hargaWeekend), label: 'Weekend', color: '#c2410c', cls: 'rate-badge-weekend' };
        return { price: Number(item.hargaWeekday), label: 'Weekday', color: '#15803d', cls: 'rate-badge-weekday' };
    }

    function parseLocalNoon(val) {
        if (val instanceof Date) {
            const cloned = new Date(val.getTime());
            cloned.setHours(12, 0, 0, 0);
            return cloned;
        }
        const raw = String(val || '').trim().slice(0, 10);
        const parts = raw.split('-');
        if (parts.length === 3) {
            const y = parseInt(parts[0], 10);
            const m = parseInt(parts[1], 10);
            const d = parseInt(parts[2], 10);
            if (!isNaN(y) && !isNaN(m) && !isNaN(d)) {
                return new Date(y, m - 1, d, 12, 0, 0, 0);
            }
        }
        const fallback = new Date(val);
        if (!isNaN(fallback.getTime())) fallback.setHours(12, 0, 0, 0);
        return fallback;
    }

    function syncCardAvailability(item) {
        const selectedDates = window.akoDateState[item.id] || [];
        const available = window.getAvailableSlots ? window.getAvailableSlots(item, selectedDates) : item.slot;
        const slotBadge = document.getElementById(`slot-badge-${item.id}`);
        if (slotBadge) {
            slotBadge.innerHTML = `<iconify-icon icon="lucide:tent" class="text-sm"></iconify-icon> Sisa ${available} Unit`;
        }

        const hasSelectedRange = selectedDates.length === 2;
        const rangeUnavailable = hasSelectedRange ? isBooked(item, selectedDates) : false;
        item._isBooked = rangeUnavailable || (hasSelectedRange && available === 0);

        const btnPilihWrap = document.getElementById(`btn-pilih-wrap-${item.id}`);
        if (btnPilihWrap) {
            if (item._isBooked) {
                btnPilihWrap.innerHTML = `<button type="button" id="btn-pilih-${item.id}" disabled class="bg-gray-600 text-white text-sm font-bold w-full md:w-auto px-6 py-2.5 rounded-lg shadow cursor-not-allowed">Sudah Dibooking</button>`;
            } else {
                btnPilihWrap.innerHTML = `<button type="button" data-ako-choose="${item.id}" id="btn-pilih-${item.id}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-sm font-bold w-full md:w-auto px-6 py-2.5 rounded-lg transition shadow cursor-pointer">Pilih Kamar</button>`;
            }
        }
    }

    // Sync visible price & availability elements without full re-render
    function updateAllPrices() {
        filteredData.forEach(item => {
            const nights = window.akoMalamState[item.id] || 1;
            const priceEl = document.getElementById(`price-val-${item.id}`);
            const rateLabel = document.getElementById(`rate-label-${item.id}`);
            const rateBadge = document.getElementById(`rate-badge-${item.id}`);

            syncCardAvailability(item);

            if (priceEl) {
                const total = calculateDynamicTotal(item, nights);
                priceEl.innerHTML = fmt(total);
            }
            if (rateLabel) {
                const rate = getActiveRate(item);
                rateLabel.innerHTML = `${fmt(rate.price)} <span class="text-[9px] font-normal text-gray-400">/malam</span>`;
            }
            if (rateBadge) {
                const rate = getActiveRate(item);
                rateBadge.textContent = rate.label;
                rateBadge.classList.remove('rate-badge-weekday', 'rate-badge-weekend', 'rate-badge-highseason');
                rateBadge.classList.add(rate.cls);
            }
            // Toggle breakfast badge visibility
            const rate = getActiveRate(item);
            const breakfastContainer = document.getElementById(`breakfast-badge-${item.id}`);
            const makananSarapanItems = document.querySelectorAll(`#makanan-list-${item.id} .makanan-sarapan`);
            
            if (rate.label === 'Weekday') {
                if (breakfastContainer) {
                    breakfastContainer.classList.add('hidden');
                    breakfastContainer.classList.remove('inline-flex');
                }
                // Hide sarapan in makanan & minuman list
                makananSarapanItems.forEach(el => el.style.display = 'none');
            } else {
                if (breakfastContainer) {
                    breakfastContainer.classList.remove('hidden');
                    breakfastContainer.classList.add('inline-flex');
                }
                // Show sarapan in makanan & minuman list
                makananSarapanItems.forEach(el => el.style.display = 'block');
            }
        });
    }

    // Price Info Modal
    window.openPriceInfoModal = function(id) {
        const item = AKOMODASI_DATA.find(d => d.id === id);
        if (!item) return;
        const pax = item.maxOrang || item.max_orang || 4;
        const content = document.getElementById('priceInfoModalContent');
        content.innerHTML = `
            <div class="price-info-row">
                <div class="price-info-dot price-dot-weekday"></div>
                <div>
                    <div class="price-info-label price-label-weekday">Weekday</div>
                    <div class="price-info-breakfast text-gray-600">Tanpa Breakfast</div>
                </div>
                <div class="price-info-price text-gray-700">${fmt(item.hargaWeekday)}</div>
            </div>
            <div class="price-info-row">
                <div class="price-info-dot price-dot-weekend"></div>
                <div>
                    <div class="price-info-label price-label-weekend">Weekend</div>
                    <div class="price-info-breakfast text-gray-600">Free Breakfast ${pax} pax</div>
                </div>
                <div class="price-info-price text-gray-900">${fmt(item.hargaWeekend)}</div>
            </div>
            <div class="price-info-row">
                <div class="price-info-dot price-dot-highseason"></div>
                <div>
                    <div class="price-info-label price-label-highseason">Highseason</div>
                    <div class="price-info-breakfast text-gray-600">Free Breakfast ${pax} pax</div>
                </div>
                <div class="price-info-price text-gray-900">${fmt(item.hargaHighseason)}</div>
            </div>
        `;
        document.getElementById('priceInfoModalOverlay').classList.add('active');
    };
    window.closePriceInfoModal = function(e) {
        if (e && e.target !== document.getElementById('priceInfoModalOverlay')) return;
        document.getElementById('priceInfoModalOverlay').classList.remove('active');
    };

    // Global state for nights and dates
    window.akoMalamState = window.akoMalamState || {};
    window.akoDateState = window.akoDateState || {};
    window.akoFpInstances = window.akoFpInstances || {};

    window.showRealtimeSlotModal = function(msg) {
        const overlay = document.getElementById('realtimeSlotModalOverlay');
        const msgEl = document.getElementById('realtimeSlotModalMsg');
        if (msgEl) msgEl.textContent = msg;
        if (overlay) overlay.classList.add('active');
    };
    window.closeRealtimeSlotModal = function(e) {
        const overlay = document.getElementById('realtimeSlotModalOverlay');
        if (!overlay) return;
        if (e && e.target !== overlay) return;
        overlay.classList.remove('active');
    };

    window.updateFpPopupFooter = function(instance, selectedDates) {
        if (!instance || !instance.calendarContainer) return;
        let footer = instance.calendarContainer.querySelector('.fp-custom-footer');
        if (!footer) {
            footer = document.createElement('div');
            footer.className = 'fp-custom-footer';
            footer.innerHTML = `
                <div class="fp-footer-item">
                    <span class="fp-in-label">Check-in:</span>
                    <span class="fp-in-val">Belum dipilih</span>
                </div>
                <div class="fp-footer-divider"></div>
                <div class="fp-footer-item fp-footer-item--end">
                    <span class="fp-out-label">Check-out:</span>
                    <span class="fp-out-val">Belum dipilih</span>
                </div>
            `;
            instance.calendarContainer.appendChild(footer);
        }
        const inVal = footer.querySelector('.fp-in-val');
        const outVal = footer.querySelector('.fp-out-val');

        function formatFpDate(d) {
            if (!d) return 'Belum dipilih';
            if (window.innerWidth < 400) {
                return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            }
            return d.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
        }

        if (!selectedDates || selectedDates.length === 0) {
            if (inVal) inVal.innerText = 'Belum dipilih';
            if (outVal) outVal.innerText = 'Belum dipilih';
        } else if (selectedDates.length === 1) {
            if (inVal) inVal.innerText = formatFpDate(selectedDates[0]);
            if (outVal) outVal.innerText = 'Pilih Check-out';

            // Actively highlight selected check-in date as blue circle
            setTimeout(() => {
                if (!instance.selectedDates || instance.selectedDates.length !== 1) return;
                const days = instance.calendarContainer.querySelectorAll('.flatpickr-day');
                days.forEach(day => {
                    if (day.dateObj) {
                        const dObj = new Date(day.dateObj);
                        dObj.setHours(0,0,0,0);
                        const sObj = new Date(selectedDates[0]);
                        sObj.setHours(0,0,0,0);
                        if (dObj.getTime() === sObj.getTime()) {
                            day.classList.add('selected', 'startRange');
                            day.style.setProperty('background-color', '#2563eb', 'important');
                            day.style.setProperty('color', '#ffffff', 'important');
                            day.style.setProperty('border-radius', '50%', 'important');
                        }
                    }
                });
            }, 0);
        } else if (selectedDates.length === 2) {
            if (inVal) inVal.innerText = formatFpDate(selectedDates[0]);
            if (outVal) outVal.innerText = formatFpDate(selectedDates[1]);
        }
    };

    window.toggleCollapse = function(id) {
        const content = document.getElementById('collapse-content-' + id);
        const fade = document.getElementById('collapse-fade-' + id);
        const btn = document.getElementById('btn-collapse-' + id);
        
        if (content.style.maxHeight === '2000px') {
            content.style.maxHeight = ''; // reset to class default (140px)
            fade.style.opacity = '1';
            btn.innerHTML = 'Lihat selengkapnya <iconify-icon icon="lucide:chevron-down"></iconify-icon>';
        } else {
            content.style.maxHeight = '2000px';
            fade.style.opacity = '0';
            btn.innerHTML = 'Sembunyikan <iconify-icon icon="lucide:chevron-up"></iconify-icon>';
        }
    };

    window.changeMalam = function(id, delta) {
        if (!window.akoMalamState[id]) window.akoMalamState[id] = 1;
        let n = window.akoMalamState[id] + delta;
        if (n < 1) n = 1;
        window.akoMalamState[id] = n;
        
        const lbl = document.getElementById(`lbl-malam-${id}`);
        if(lbl) lbl.innerText = `${n} Malam`;

        const priceEl = document.getElementById(`price-val-${id}`);
        if(priceEl) {
            const item = AKOMODASI_DATA.find(d => d.id == id);
            if(item) {
                const total = calculateDynamicTotal(item, n);
                priceEl.innerHTML = fmt(total);
            }
        }
    };

    function renderCard(item){
        const safeFasilitas = Array.isArray(item.fasilitas) ? item.fasilitas : [];
        const safeMakanan = Array.isArray(item.makanan) ? item.makanan : [];
        const safeCatatan = Array.isArray(item.catatan) ? item.catatan : [];

        const selectedDates = window.akoDateState[item.id] || [];
        const availableSlots = window.getAvailableSlots ? window.getAvailableSlots(item, selectedDates) : item.slot;

        const slotHtml = item.slot > 1 ? `<span id="slot-badge-${item.id}" class="flex items-center gap-1 font-medium whitespace-nowrap text-[10px] sm:text-[11px]"><iconify-icon icon="lucide:tent" class="text-sm"></iconify-icon> Sisa ${availableSlots} Unit</span>` : '';

        let fasHtml='<div class="columns-1 xl:columns-2 gap-x-6 space-y-1.5 text-xs text-gray-700">';
        safeFasilitas.forEach(f=>fasHtml+=`<div class="flex items-start gap-1.5 break-words leading-relaxed break-inside-avoid"><span class="flex-shrink-0 mr-1">•</span><span class="flex-1">${f}</span></div>`);fasHtml+='</div>';

        let makHtml=`<div class="flex flex-col gap-1 text-xs text-gray-700" id="makanan-list-${item.id}">`;
        safeMakanan.forEach(m=>{
            const isSarapan = m.toLowerCase().includes('sarapan') || m.toLowerCase().includes('breakfast');
            makHtml+=`<div class="flex items-start gap-1.5 break-words leading-relaxed ${isSarapan ? 'makanan-sarapan' : ''}"><span class="flex-shrink-0 mr-1">•</span><span class="flex-1">${m}</span></div>`;
        });
        makHtml+='</div>';

        let catHtml = safeCatatan.length > 0 ? safeCatatan.map(c => `<div class="flex items-start gap-2 text-[11.5px] text-gray-800 font-medium"><span class="mt-[1px]"><iconify-icon icon="ph:hand-pointing-bold" class="text-sm"></iconify-icon></span><span class="leading-snug">${c}</span></div>`).join('') : '<div class="text-xs text-gray-500 italic">Tidak ada catatan khusus</div>';

        return `
        <div class="ako-card flex flex-col md:flex-row" data-id="${item.id}">
            <div class="img-grid" data-ako-lightbox="${item.id}">
                <div class="img-main"><img src="${resolveImgUrl(Array.isArray(item.gambar) && item.gambar.length > 0 ? item.gambar[0] : item.gambar)}" alt="${item.judul}" loading="lazy"></div>
                <div class="img-thumb"><img src="${resolveImgUrl(Array.isArray(item.gambar) && item.gambar.length > 1 ? item.gambar[1] : (Array.isArray(item.gambar) && item.gambar.length > 0 ? item.gambar[0] : item.gambar))}" alt="" loading="lazy"></div>
                <div class="img-thumb"><img src="${resolveImgUrl(Array.isArray(item.gambar) && item.gambar.length > 2 ? item.gambar[2] : (Array.isArray(item.gambar) && item.gambar.length > 0 ? item.gambar[0] : item.gambar))}" alt="" loading="lazy"></div>
                <div class="img-thumb">
                    <img src="${resolveImgUrl(Array.isArray(item.gambar) && item.gambar.length > 3 ? item.gambar[3] : (Array.isArray(item.gambar) && item.gambar.length > 0 ? item.gambar[0] : item.gambar))}" alt="" loading="lazy">
                    <div class="overlay-label"><span>Lihat foto</span></div>
                </div>
            </div>
            <div class="flex-1 p-4 md:p-5 flex flex-col justify-between gap-2">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">${item.judul}</h3>
                    <div class="flex items-center mt-2 pb-3 border-b border-gray-200 min-w-0">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 font-medium text-[11px] sm:text-xs leading-relaxed"><iconify-icon icon="${(item.jenis && item.jenis.toLowerCase().includes('glamping')) || (item.kasur && item.kasur.toLowerCase().includes('tenda')) ? 'lucide:tent' : 'lucide:bed-double'}" class="text-sm shrink-0"></iconify-icon><span>${item.kasur}</span></span>
                    </div>
                    <div class="relative overflow-hidden transition-[max-height] duration-500 ease-in-out max-h-[140px] md:max-h-none" id="collapse-content-${item.id}">
                        <div class="flex flex-col md:flex-row gap-6 mt-3">
                            <div class="w-full md:w-[60%] xl:w-[65%]"><p class="text-xs font-bold text-gray-800 mb-1.5">Fasilitas Kamar:</p>${fasHtml}</div>
                            <div class="w-full md:w-[40%] xl:w-[35%]"><p class="text-xs font-bold text-gray-800 mb-1.5">Makanan & Minuman:</p>${makHtml}</div>
                        </div>
                        <div class="mt-3 p-3 bg-gradient-to-r from-[#e3d1b3]/60 to-transparent rounded-lg">
                            <p class="text-xs font-bold text-gray-800 mb-2">Catatan:</p>
                            <div class="flex flex-col gap-1.5">${catHtml}</div>
                        </div>
                        <div class="absolute bottom-0 left-0 w-full h-20 bg-gradient-to-t from-[#fdf6e3]/95 via-[#fdf6e3]/80 to-transparent md:hidden pointer-events-none transition-opacity duration-300" id="collapse-fade-${item.id}"></div>
                    </div>
                    <button type="button" class="md:hidden flex items-center justify-center w-full gap-1 text-xs font-bold text-[#3a523a] mt-2 py-2 hover:bg-gray-50 rounded-lg transition-colors border border-gray-200" id="btn-collapse-${item.id}" data-ako-collapse="${item.id}">Lihat selengkapnya <iconify-icon icon="lucide:chevron-down"></iconify-icon></button>
                </div>
                <div class="flex flex-col pt-3 mt-1 border-t border-gray-100">
                    <!-- Top Row: Info Unit & Malam -->
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 text-[10.5px] sm:text-xs text-gray-700 font-medium">
                        <span class="flex items-center gap-1 whitespace-nowrap"><iconify-icon icon="lucide:user-check" class="text-sm text-gray-500"></iconify-icon> Maks ${item.maxOrang} Dewasa</span>
                        ${slotHtml}
                        <span class="flex items-center gap-1 whitespace-nowrap text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded font-bold text-[10px] sm:text-[11px]" id="date-display-${item.id}">
                            <iconify-icon icon="lucide:moon" class="text-xs"></iconify-icon> 
                            <span id="date-text-${item.id}">Belum pilih tanggal</span>
                        </span>
                        <span id="breakfast-badge-${item.id}" class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-amber-50 border border-amber-200/60 whitespace-nowrap text-[9.5px] sm:text-[10px] ${getActiveRate(item).label === 'Weekday' ? 'hidden' : ''}">
                            <span class="text-[9px]">🍳</span>
                            <span class="font-semibold text-amber-700">Free Breakfast</span>
                        </span>
                    </div>

                    <!-- Middle Row: Sesuaikan Tanggal (Left) & Harga (Right) -->
                    <div class="flex items-center justify-between w-full mt-3 gap-2">
                        <!-- Kiri: Sesuaikan Tanggal -->
                        <div class="shrink min-w-0">
                            <div class="hidden"><input type="hidden" id="fp-input-${item.id}"></div>
                            <button type="button" id="btn-dates-${item.id}" class="bg-white hover:bg-gray-50 border border-gray-300 text-gray-700 text-[10px] sm:text-[11px] font-bold px-2 sm:px-2.5 py-1.5 rounded-lg transition shadow-sm flex items-center gap-1 sm:gap-1.5 whitespace-nowrap">
                                <iconify-icon icon="lucide:calendar-days" class="text-xs shrink-0"></iconify-icon>
                                <span id="btn-dates-text-${item.id}" class="truncate text-[10px] sm:text-[11px]">Sesuaikan Tanggal</span>
                            </button>
                        </div>

                        <!-- Kanan: Harga -->
                        <div class="flex flex-col items-end text-right shrink-0">
                            <div class="mb-0.5 flex items-center justify-end">
                                <span id="rate-badge-${item.id}" class="text-[9px] font-bold text-white px-1.5 py-0.5 rounded shadow-xs whitespace-nowrap ${getActiveRate(item).cls}">${getActiveRate(item).label}</span>
                            </div>
                            <div class="flex items-center gap-1 sm:gap-1.5 mt-0.5 whitespace-nowrap">
                                <button type="button" data-ako-price-info="${item.id}" aria-label="Lihat detail harga ${item.judul}" class="p-1 -m-1 rounded-full text-gray-500 hover:text-[#B5793A] transition shrink-0 cursor-pointer inline-flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                                </button>
                                <div id="price-val-${item.id}" class="text-lg sm:text-xl md:text-2xl lg:text-3xl font-extrabold text-[#e53e3e] leading-tight whitespace-nowrap">${fmt(calculateDynamicTotal(item, window.akoMalamState[item.id] || 1))}</div>
                            </div>
                            <div class="text-[9px] text-gray-400 italic mt-0.5">Total Harga</div>
                        </div>
                    </div>

                    <!-- Bottom Row: Pilih Kamar -->
                    <div class="w-full mt-3 flex justify-end" id="btn-pilih-wrap-${item.id}">
                        ${item._isBooked 
                            ? `<button type="button" id="btn-pilih-${item.id}" disabled class="bg-gray-600 text-white text-sm font-bold w-full md:w-auto px-6 py-2.5 rounded-lg shadow cursor-not-allowed">Sudah Dibooking</button>`
                            : `<button type="button" data-ako-choose="${item.id}" id="btn-pilih-${item.id}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-sm font-bold w-full md:w-auto px-6 py-2.5 rounded-lg transition shadow cursor-pointer">Pilih Kamar</button>`
                        }
                    </div>
                </div>
            </div>
        </div>`;
    }

    function render(){
        const start=(currentPage-1)*PER_PAGE;
        const pageData=filteredData.slice(start,start+PER_PAGE);
        window.akoFpInstances = {};
        document.getElementById('akomodasiList').innerHTML=pageData.map(renderCard).join('');
        renderPagination();
        updateAllPrices(); // Ensure dynamic logic runs on newly rendered cards
        window.scrollTo({top:0,behavior:'smooth'});

        // Initialize Flatpickr per card
        pageData.forEach(item => {
            const btn = document.getElementById(`btn-dates-${item.id}`);
            const input = document.getElementById(`fp-input-${item.id}`);
            if(!btn || !input) return;

            let preselected = window.akoDateState[item.id] || [];

            let fp;
            fp = flatpickr(input, {
                mode: "range",
                minDate: "today",
                closeOnSelect: false,
                showMonths: window.innerWidth > 768 ? 2 : 1,
                defaultDate: preselected,
                positionElement: btn,
                position: window.innerWidth > 768 ? "top left" : "auto",
                disable: [
                    function(date) {
                        const selected = (fp && fp.selectedDates) ? fp.selectedDates : (this && this.selectedDates ? this.selectedDates : []);
                        if (selected && selected.length === 1) {
                            const start = new Date(selected[0]);
                            start.setHours(0, 0, 0, 0);

                            const cur = new Date(date);
                            cur.setHours(0, 0, 0, 0);

                            if (cur < start) {
                                return true;
                            }
                            if (cur.getTime() === start.getTime()) {
                                return window.isDateFullyBooked(item, date);
                            }

                            for (let d = new Date(start); d < cur; d.setDate(d.getDate() + 1)) {
                                if (window.isDateFullyBooked(item, d)) {
                                    return true;
                                }
                            }
                            return false;
                        }

                        return window.isDateFullyBooked(item, date);
                    }
                ],
                onDayCreate: function(dObj, dStr, fp, dayElem) {
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    if (dayElem.dateObj >= today && window.isDateFullyBooked(item, dayElem.dateObj)) {
                        dayElem.classList.add('booked-date');
                    }
                },
                onReady: function(selectedDates, dateStr, instance) {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        instance.toggle();
                    });
                    if (window.updateFpPopupFooter) {
                        window.updateFpPopupFooter(instance, selectedDates);
                    }
                    if (selectedDates && selectedDates.length === 2) {
                        const fmtFull = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' };
                        const badge = document.getElementById(`date-info-badge-${item.id}`);
                        const inTxt = document.getElementById(`checkin-txt-${item.id}`);
                        const outTxt = document.getElementById(`checkout-txt-${item.id}`);
                        if (badge) {
                            badge.classList.remove('hidden');
                            badge.classList.add('flex');
                        }
                        if (inTxt) inTxt.innerText = selectedDates[0].toLocaleDateString('id-ID', fmtFull);
                        if (outTxt) outTxt.innerText = selectedDates[1].toLocaleDateString('id-ID', fmtFull);
                    }
                },
                onOpen: function(selectedDates, dateStr, instance) {
                    if (window.updateFpPopupFooter) {
                        window.updateFpPopupFooter(instance, selectedDates);
                    }
                    syncRealtimeAkomodasi(false);
                },
                onChange: function(selectedDates, dateStr, instance) {
                    if (selectedDates.length === 2
                        && selectedDates[0].getFullYear() === selectedDates[1].getFullYear()
                        && selectedDates[0].getMonth() === selectedDates[1].getMonth()
                        && selectedDates[0].getDate() === selectedDates[1].getDate()) {
                        instance.clear(true, false);
                        return;
                    }

                    if (window.updateFpPopupFooter) {
                        window.updateFpPopupFooter(instance, selectedDates);
                    }
                    const fmtFull = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' };
                    const badge = document.getElementById(`date-info-badge-${item.id}`);
                    const inTxt = document.getElementById(`checkin-txt-${item.id}`);
                    const outTxt = document.getElementById(`checkout-txt-${item.id}`);

                    if (selectedDates.length === 0) {
                        delete window.akoDateState[item.id];
                        window.akoMalamState[item.id] = 1;
                        if (badge) {
                            badge.classList.add('hidden');
                            badge.classList.remove('flex');
                        }
                        if (inTxt) inTxt.innerText = '-';
                        if (outTxt) outTxt.innerText = '-';
                        const disp = document.getElementById(`date-text-${item.id}`);
                        if (disp) disp.innerText = 'Belum pilih tanggal';
                        const btnTxt = document.getElementById(`btn-dates-text-${item.id}`);
                        if (btnTxt) btnTxt.innerText = 'Sesuaikan Tanggal';
                        item._isBooked = false;
                        updateAllPrices();
                    } else if (selectedDates.length === 1) {
                        if (badge) {
                            badge.classList.remove('hidden');
                            badge.classList.add('flex');
                        }
                        if (inTxt) inTxt.innerText = selectedDates[0].toLocaleDateString('id-ID', fmtFull);
                        if (outTxt) outTxt.innerText = 'Pilih Tanggal Check-out';

                        const btnTxt = document.getElementById(`btn-dates-text-${item.id}`);
                        if (btnTxt) btnTxt.innerText = `In: ${selectedDates[0].toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })}`;
                    } else if (selectedDates.length === 2) {
                        window.akoDateState[item.id] = selectedDates;
                        const diffTime = Math.abs(selectedDates[1] - selectedDates[0]);
                        const diffNights = Math.max(1, Math.ceil(diffTime / (1000 * 60 * 60 * 24)));
                        
                        window.akoMalamState[item.id] = diffNights;

                        if (badge) {
                            badge.classList.remove('hidden');
                            badge.classList.add('flex');
                        }
                        if (inTxt) inTxt.innerText = selectedDates[0].toLocaleDateString('id-ID', fmtFull);
                        if (outTxt) outTxt.innerText = selectedDates[1].toLocaleDateString('id-ID', fmtFull);

                        const fmtOptions = { day: 'numeric', month: 'short', year: '2-digit' };
                        const inStr = selectedDates[0].toLocaleDateString('id-ID', fmtOptions);
                        const outStr = selectedDates[1].toLocaleDateString('id-ID', fmtOptions);
                        
                        const disp = document.getElementById(`date-text-${item.id}`);
                        if(disp) disp.innerText = `${diffNights} Malam`;

                        const btnTxt = document.getElementById(`btn-dates-text-${item.id}`);
                        if(btnTxt) btnTxt.innerText = `${inStr} - ${outStr}`;

                        item._isBooked = false;
                        const btnPilihWrap = document.getElementById(`btn-pilih-wrap-${item.id}`);
                        if (btnPilihWrap) {
                            btnPilihWrap.innerHTML = `<button type="button" data-ako-choose="${item.id}" id="btn-pilih-${item.id}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-sm font-bold w-full md:w-auto px-6 py-2.5 rounded-lg transition shadow cursor-pointer">Pilih Kamar</button>`;
                        }

                        updateAllPrices();

                        setTimeout(() => {
                            if (instance.selectedDates.length === 2 && instance.isOpen) {
                                instance.close();
                            }
                        }, 300);
                    }
                },
            });

            // Initial label setup
            window.akoFpInstances[item.id] = fp;
            if (preselected.length === 2) {
                const diffTime = Math.abs(preselected[1] - preselected[0]);
                const diffNights = Math.max(1, Math.ceil(diffTime / (1000 * 60 * 60 * 24)));
                const fmtOptions = { day: 'numeric', month: 'short', year: '2-digit' };
                const inStr = preselected[0].toLocaleDateString('id-ID', fmtOptions);
                const outStr = preselected[1].toLocaleDateString('id-ID', fmtOptions);
                
                const disp = document.getElementById(`date-text-${item.id}`);
                if(disp) disp.innerText = `${diffNights} Malam`;

                const btnTxt = document.getElementById(`btn-dates-text-${item.id}`);
                if(btnTxt) btnTxt.innerText = `${inStr} - ${outStr}`;
            }
        });
    }

    function renderPagination(){
        const total=filteredData.length;
        const totalPages=Math.ceil(total/PER_PAGE);
        const wrap=document.getElementById('paginationWrapper');
        const el=document.getElementById('paginationControls');
        const kembaliWrap=document.getElementById('btnKembaliWrap');
        const nextWrap=document.getElementById('btnNextWrap');

        // Hide entire pagination if total <= PER_PAGE
        if(total<=PER_PAGE){wrap.style.display='none';return;}
        wrap.style.display='flex';

        // Kembali button: hidden on page 1
        kembaliWrap.innerHTML = currentPage===1 ? '<div class="w-[90px]"></div>' :
            `<button type="button" data-ako-nav="${currentPage - 1}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition shadow">Kembali</button>`;

        // Page numbers (centered)
        let nums=`<button type="button" data-ako-nav="${currentPage - 1}" class="px-2 py-1 text-gray-500 hover:text-gray-800 transition text-lg ${currentPage===1?'opacity-30':''}" ${currentPage===1?'disabled':''}>‹</button>`;
        for(let i=1;i<=totalPages;i++){
            nums+=`<button type="button" data-ako-nav="${i}" class="w-8 h-8 rounded-lg text-sm font-bold transition ${i===currentPage?'bg-[#3a523a] text-white shadow':'text-gray-700 hover:bg-gray-200'}">${i}</button>`;
        }
        nums+=`<button type="button" data-ako-nav="${currentPage + 1}" class="px-2 py-1 text-gray-500 hover:text-gray-800 transition text-lg ${currentPage===totalPages?'opacity-30':''}" ${currentPage===totalPages?'disabled':''}>›</button>`;
        el.innerHTML=nums;

        // Selanjutnya button
        nextWrap.innerHTML = currentPage===totalPages ?
            '<div class="w-[100px]"></div>' :
            `<button type="button" data-ako-nav="${currentPage + 1}" class="bg-[#3a523a] hover:bg-[#2c402c] text-white text-sm font-semibold px-5 py-2.5 rounded-full transition shadow">Selanjutnya</button>`;
    }

    window.akomodasiNav=function(page){
        const totalPages=Math.ceil(filteredData.length/PER_PAGE);
        if(page<1||page>totalPages)return;
        currentPage=page;render();
    };



    window.getAvailableSlots = function(akomodasi, flatpickrDates) {
        let maxBooked = 0;
        let start = new Date();
        start.setHours(12, 0, 0, 0);
        let end = new Date(start);
        end.setDate(end.getDate() + 1);

        if (flatpickrDates && flatpickrDates.length > 0) {
            start = new Date(flatpickrDates[0]);
            start.setHours(12, 0, 0, 0);

            if (flatpickrDates.length > 1) {
                end = new Date(flatpickrDates[1]);
                end.setHours(12, 0, 0, 0);
            } else {
                end = new Date(start);
                end.setDate(end.getDate() + 1);
            }

            if (start.getTime() === end.getTime()) {
                end.setDate(end.getDate() + 1);
            }
        }

        for (let dt = new Date(start); dt < end; dt.setDate(dt.getDate() + 1)) {
            const checkTime = dt.getTime();
            let activeBookingsCount = 0;
            if (akomodasi.bookings && akomodasi.bookings.length > 0) {
                akomodasi.bookings.forEach(b => {
                    if (b.status !== 'failed' && b.status !== 'refunded') {
                        const bIn = parseLocalNoon(b.check_in_date);
                        const bOut = parseLocalNoon(b.check_out_date);

                        if (checkTime >= bIn.getTime() && checkTime < bOut.getTime()) {
                            activeBookingsCount++;
                        }
                    }
                });
            }
            if (activeBookingsCount > maxBooked) {
                maxBooked = activeBookingsCount;
            }
        }

        let available = akomodasi.slot - maxBooked;
        return available < 0 ? 0 : available;
    };

    window.isDateFullyBooked = function(akomodasi, dateObj) {
        return isBooked(akomodasi, [dateObj]);
    };

    function hasDateInBlockedEntries(entries, dateStr) {
        if (!Array.isArray(entries) || !dateStr) return false;
        for (const entry of entries) {
            const raw = entry && entry.dates;
            if (!raw) continue;
            const tokens = Array.isArray(raw) ? raw : String(raw).split(',');
            for (const token of tokens) {
                if (String(token).trim() === dateStr) {
                    return true;
                }
            }
        }
        return false;
    }

    function isBooked(akomodasi, flatpickrDates, targetKamar = 1) {
        if (!flatpickrDates || flatpickrDates.length === 0) return false;

        let start = new Date(flatpickrDates[0]);
        // Set hours to 12:00 to avoid timezone shifts
        start.setHours(12, 0, 0, 0);

        let end;
        if (flatpickrDates.length > 1) {
            end = new Date(flatpickrDates[1]);
            end.setHours(12, 0, 0, 0);
        } else {
            end = new Date(start);
            end.setDate(end.getDate() + 1);
        }

        // If start equals end (same day), assume at least 1 night
        if (start.getTime() === end.getTime()) {
            end.setDate(end.getDate() + 1);
        }

        for (let dt = new Date(start); dt < end; dt.setDate(dt.getDate() + 1)) {
            const checkTime = dt.getTime();

            // Check global and specific blocked/libur dates
            const y = dt.getFullYear();
            const m = String(dt.getMonth() + 1).padStart(2, '0');
            const r = String(dt.getDate()).padStart(2, '0');
            const dateStr = `${y}-${m}-${r}`;

            const globalLibur = (typeof DATE_SETTINGS !== 'undefined' ? DATE_SETTINGS : []).filter(s => s.type === 'libur_landeuh');
            if (hasDateInBlockedEntries(globalLibur, dateStr)) return true;

            if (hasDateInBlockedEntries(akomodasi.blocked_dates || [], dateStr)) return true;

            // Count active bookings on this specific night
            let activeBookingsCount = 0;
            if (akomodasi.bookings && akomodasi.bookings.length > 0) {
                akomodasi.bookings.forEach(b => {
                    if (b.status !== 'failed' && b.status !== 'refunded') {
                        const bIn = parseLocalNoon(b.check_in_date);
                        const bOut = parseLocalNoon(b.check_out_date);

                        // A booking occupies the night if: check_in <= night < check_out
                        if (checkTime >= bIn.getTime() && checkTime < bOut.getTime()) {
                            activeBookingsCount++;
                        }
                    }
                });
            }

            // If active bookings on this night + requested rooms exceeds total slot capacity
            if (activeBookingsCount + targetKamar > akomodasi.slot) {
                return true; // Fully booked for this date range
            }
        }

        return false; // Available
    }

    function doFilter() {
        const j = document.getElementById('filterJenis') ? document.getElementById('filterJenis').value : 'Semua Akomodasi';
        const guestDewasaInput = document.getElementById('filterGuestsDewasa');
        const targetDewasa = guestDewasaInput ? parseInt(guestDewasaInput.value) || 0 : 0;

        filteredData = AKOMODASI_DATA.filter(d => {
            // Jenis
            let matchJenis = true;
            if (j && j !== 'Semua Akomodasi' && j !== 'Cabin / Glamping') {
                matchJenis = (d.jenis === j);
            }
            // Tamu (Kapasitas Akomodasi >= Jumlah Tamu)
            let matchTamu = true;
            if (targetDewasa > 0) {
                matchTamu = (d.maxOrang >= targetDewasa);
            }

            return matchJenis && matchTamu;
        });

        currentPage = 1;
        render();
    }


    // Global Toggle Functions (Immediate Response)
    window.toggleAkoDropdown = function(e) {
        if(e) e.stopPropagation();
        const akoDropdown = document.getElementById('akomodasiPickerDropdown');
        const akoChevron  = document.getElementById('akomodasiPickerChevron');
        const guestDropdown = document.getElementById('guestPickerDropdown');
        const guestChevron  = document.getElementById('guestPickerChevron');
        
        if (guestDropdown) guestDropdown.classList.add('hidden');
        if (guestChevron) guestChevron.classList.remove('rotate-180');

        if (akoDropdown) {
            akoDropdown.classList.toggle('hidden');
            if (akoChevron) akoChevron.classList.toggle('rotate-180');
        }
    };

    window.toggleGuestDropdown = function(e) {
        if(e) e.stopPropagation();
        const guestDropdown = document.getElementById('guestPickerDropdown');
        const guestChevron  = document.getElementById('guestPickerChevron');
        const akoDropdown   = document.getElementById('akomodasiPickerDropdown');
        const akoChevron    = document.getElementById('akomodasiPickerChevron');
        
        if (akoDropdown) akoDropdown.classList.add('hidden');
        if (akoChevron) akoChevron.classList.remove('rotate-180');

        if (guestDropdown) {
            guestDropdown.classList.toggle('hidden');
            if (guestChevron) guestChevron.classList.toggle('rotate-180');
        }
    };

    const ALLOWED_JENIS_BY_KEY = {
        'all': 'Semua Akomodasi',
        'opt-cabin': 'Cabin',
        'opt-industrial': 'Rumah Industrial',
        'opt-glamping': 'Glamping',
    };
    const ALLOWED_JENIS_CANONICAL = {
        'semua akomodasi': 'Semua Akomodasi',
        'cabin': 'Cabin',
        'rumah industrial': 'Rumah Industrial',
        'glamping': 'Glamping',
    };

    document.querySelectorAll('.akomodasi-opt').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const key = btn.getAttribute('data-jenis-key') || 'all';
            const val = ALLOWED_JENIS_BY_KEY[key] || 'Semua Akomodasi';
            const akoLabel = document.getElementById('akomodasiPickerLabel');
            const akoInput = document.getElementById('filterJenis');
            const akoDropdown = document.getElementById('akomodasiPickerDropdown');
            const akoChevron = document.getElementById('akomodasiPickerChevron');

            if (akoLabel) akoLabel.innerText = val;
            if (akoInput) akoInput.value = val;
            if (akoDropdown) akoDropdown.classList.add('hidden');
            if (akoChevron) akoChevron.classList.remove('rotate-180');
            doFilter(); // Auto-filter on selection
        });
    });

    window.changeGuest = function(type, delta) {
        let valEl = document.getElementById(`ako-val-${type}`);
        let inputEl = document.getElementById('filterGuestsDewasa');
        let minBtn = document.getElementById(`ako-btn-min-${type}`);
        let plusBtn = document.getElementById(`ako-btn-plus-${type}`);
        
        let current = parseInt(inputEl.value) || 0;
        let next = current + delta;

        if(type === 'dewasa' && (next < 1 || next > 10)) return;

        inputEl.value = next;
        valEl.innerText = next;

        // Sync button states
        if(type === 'dewasa') {
            minBtn.disabled = next <= 1;
            plusBtn.disabled = next >= 10;
        }
        
        updateAkoGuestLabel();
    };

    function updateAkoGuestLabel() {
        const guestLabel = document.getElementById('guestPickerLabel');
        const dw = document.getElementById('filterGuestsDewasa').value;
        
        let lbl = `${dw} Tamu`;
        if(guestLabel) guestLabel.innerText = lbl;
    }

    window.closeGuestDropdownAndFilter = function(e) {
        if(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const guestDropdown = document.getElementById('guestPickerDropdown');
        const guestChevron = document.getElementById('guestPickerChevron');
        if (guestDropdown) guestDropdown.classList.add('hidden');
        if (guestChevron) guestChevron.classList.remove('rotate-180');
        
        // Sync URL params
        const dw = document.getElementById('filterGuestsDewasa').value;
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('dewasa', dw);
        window.history.replaceState({}, '', `${window.location.pathname}?${urlParams}`);
        
        doFilter();
    };

    document.addEventListener('click', (e) => {
        const akoContainer = document.getElementById('akomodasiPickerContainer');
        const guestContainer = document.getElementById('guestPickerContainer');
        
        if (akoContainer && !akoContainer.contains(e.target)) {
            const akoDropdown = document.getElementById('akomodasiPickerDropdown');
            const akoChevron = document.getElementById('akomodasiPickerChevron');
            if (akoDropdown) akoDropdown.classList.add('hidden');
            if (akoChevron) akoChevron.classList.remove('rotate-180');
        }

        if (guestContainer && !guestContainer.contains(e.target)) {
            const guestDropdown = document.getElementById('guestPickerDropdown');
            const guestChevron = document.getElementById('guestPickerChevron');
            if (guestDropdown && !guestDropdown.classList.contains('hidden')) {
                guestDropdown.classList.add('hidden');
                if (guestChevron) guestChevron.classList.remove('rotate-180');
                doFilter();
            }
        }
    });

    // Parse URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const paramJenis = urlParams.get('jenis');
    const paramDewasa = urlParams.get('dewasa');
    const paramTgl = urlParams.get('tgl');

    const normalizedJenis = paramJenis ? ALLOWED_JENIS_CANONICAL[paramJenis.trim().toLowerCase()] : null;
    if (normalizedJenis) {
        const akoInput = document.getElementById('filterJenis');
        const akoLabel = document.getElementById('akomodasiPickerLabel');
        if(akoInput) akoInput.value = normalizedJenis;
        if(akoLabel) akoLabel.innerText = normalizedJenis;
        // Show filter banner
        const bannerWrap = document.getElementById('filterBannerWrap');
        const bannerLabel = document.getElementById('filterBannerLabel');
        if (bannerWrap && bannerLabel) {
            bannerLabel.textContent = normalizedJenis;
            bannerWrap.classList.remove('hidden');
        }
    }
    
    // Initialize guests via URL params (clamped 1..10)
    const parsedDewasa = Number.parseInt(paramDewasa || '', 10);
    const dVal = Number.isInteger(parsedDewasa) ? Math.min(10, Math.max(1, parsedDewasa)) : 2;
    
    document.getElementById('filterGuestsDewasa').value = dVal;
    document.getElementById('ako-val-dewasa').innerText = dVal;
    
    updateAkoGuestLabel();
    
    // Initial button states
    document.getElementById('ako-btn-min-dewasa').disabled = dVal <= 1;
    document.getElementById('ako-btn-plus-dewasa').disabled = dVal >= 10;

    if (paramTgl) {
        const parts = paramTgl.split(' to ');
        if (parts.length === 2) {
            const inDate = parseLocalNoon(parts[0]);
            const outDate = parseLocalNoon(parts[1]);
            if (!isNaN(inDate) && !isNaN(outDate)) {
                AKOMODASI_DATA.forEach(d => {
                    const diffTime = Math.abs(outDate - inDate);
                    const diffNights = Math.max(1, Math.ceil(diffTime / (1000 * 60 * 60 * 24)));

                    window.akoDateState[d.id] = [new Date(inDate), new Date(outDate)];
                    window.akoMalamState[d.id] = diffNights;
                    d._isBooked = isBooked(d, window.akoDateState[d.id]);
                });
            }
        }
    }
    
    // Initial Filter
    // Allow flatpickr to initialize if it's deferred
    setTimeout(doFilter, 100);

    // ── Pilih Kamar — preflight realtime check + auth gate ─────
    window.handlePilihKamar = async function(itemId) {
        const malam = window.akoMalamState[itemId] || 1;
        const selectedDates = window.akoDateState[itemId];
        const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
        
        if (!selectedDates || selectedDates.length !== 2) {
            const fpInput = document.getElementById(`fp-input-${itemId}`);
            if (fpInput && fpInput._flatpickr) {
                fpInput._flatpickr.open();
            } else {
                window.showRealtimeSlotModal('Silakan pilih tanggal Check-in dan Check-out terlebih dahulu.');
            }
            return;
        }
        
        const d = selectedDates[0];
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        const checkinYmd = `${year}-${month}-${day}`;
        const tglParam = `&checkin=${checkinYmd}`;
        
        const targetUrl = '/reservasi/overview/' + itemId + '?malam=' + malam + tglParam;

        const btnEl = document.getElementById(`btn-pilih-${itemId}`);
        if (btnEl) {
            btnEl.disabled = true;
            btnEl.textContent = 'Memeriksa...';
        }

        try {
            const checkUrl = `/reservasi/realtime-availability?scope=check&id=${itemId}&is_corporate=0&checkin=${checkinYmd}&malam=${malam}`;
            const res = await fetch(checkUrl, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
            if (res.ok) {
                const check = await res.json();
                if (!check.available) {
                    await syncRealtimeAkomodasi(true);
                    window.showRealtimeSlotModal(check.message || 'Tanggal yang Anda pilih baru saja terpesan oleh tamu lain. Silakan pilih kamar atau tanggal lain.');
                    return;
                }
            }
        } catch (err) {
            // Transaksi server di showOverview tetap menjadi penjaga akhir
        } finally {
            const freshBtn = document.getElementById(`btn-pilih-${itemId}`);
            if (freshBtn && !freshBtn.disabled && freshBtn.textContent === 'Memeriksa...') {
                freshBtn.disabled = false;
                freshBtn.textContent = 'Pilih Kamar';
            }
        }

        if (!isLoggedIn) {
            if (typeof openLoginModal === 'function') {
                openLoginModal(targetUrl);
            } else {
                window.showRealtimeSlotModal('Silakan log in terlebih dahulu.');
            }
            return;
        }

        window.location.href = targetUrl;
    };

    let lastRealtimeVersion = null;
    let realtimeInFlight = false;

    async function syncRealtimeAkomodasi(force = false) {
        if (realtimeInFlight && !force) return;
        realtimeInFlight = true;
        try {
            const vQuery = (!force && lastRealtimeVersion) ? '&v=' + encodeURIComponent(lastRealtimeVersion) : '';
            const res = await fetch('/reservasi/realtime-availability?scope=akomodasi' + vQuery, {
                headers: { 'Accept': 'application/json' },
                cache: 'no-store'
            });
            if (!res.ok) return;
            const snap = await res.json();
            if (!force && (snap.unchanged || (snap.version && snap.version === lastRealtimeVersion))) return;
            lastRealtimeVersion = snap.version || null;

            if (Array.isArray(snap.libur_landeuh)) {
                DATE_SETTINGS = DATE_SETTINGS.filter(s => s.type !== 'libur_landeuh').concat(snap.libur_landeuh);
            }

            const accomSnap = snap.accommodations || {};
            AKOMODASI_DATA.forEach(item => {
                const entry = accomSnap[String(item.id)];
                if (!entry) return;
                item.bookings = Array.isArray(entry.bookings) ? entry.bookings : [];
                item.blocked_dates = Array.isArray(entry.blocked_dates) ? entry.blocked_dates : [];

                const fp = window.akoFpInstances[item.id];
                if (fp) {
                    if (fp.selectedDates && fp.selectedDates.length === 1 && window.isDateFullyBooked(item, fp.selectedDates[0])) {
                        fp.clear();
                        delete window.akoDateState[item.id];
                        const btnTxt = document.getElementById(`btn-dates-text-${item.id}`);
                        if (btnTxt) btnTxt.innerText = 'Sesuaikan Tanggal';
                    }
                    syncCardAvailability(item);
                    fp.redraw();
                } else {
                    syncCardAvailability(item);
                }
            });
        } catch (err) {
            // Abaikan error jaringan sesaat agar polling tetap berjalan halus
        } finally {
            realtimeInFlight = false;
        }
    }

    setInterval(function() {
        if (!document.hidden) {
            syncRealtimeAkomodasi(false);
        }
    }, 300);

    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            syncRealtimeAkomodasi(false);
        }
    });
    window.addEventListener('focus', function() {
        syncRealtimeAkomodasi(false);
    });
    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Escape') return;
        window.closePriceInfoModal();
        window.closeRealtimeSlotModal();
    });

    const akoPicker = document.getElementById('akomodasiPickerContainer');
    if (akoPicker) akoPicker.addEventListener('click', function(e) { window.toggleAkoDropdown(e); });
    const akoDropdown = document.getElementById('akomodasiPickerDropdown');
    if (akoDropdown) akoDropdown.addEventListener('click', function(e) { e.stopPropagation(); });
    const guestPicker = document.getElementById('guestPickerContainer');
    if (guestPicker) guestPicker.addEventListener('click', function(e) { window.toggleGuestDropdown(e); });
    const guestDropdown = document.getElementById('guestPickerDropdown');
    if (guestDropdown) guestDropdown.addEventListener('click', function(e) { e.stopPropagation(); });
    const btnMinDewasa = document.getElementById('ako-btn-min-dewasa');
    if (btnMinDewasa) btnMinDewasa.addEventListener('click', function() { window.changeGuest('dewasa', -1); });
    const btnPlusDewasa = document.getElementById('ako-btn-plus-dewasa');
    if (btnPlusDewasa) btnPlusDewasa.addEventListener('click', function() { window.changeGuest('dewasa', 1); });
    const btnDoneDewasa = document.getElementById('ako-btn-done-dewasa');
    if (btnDoneDewasa) btnDoneDewasa.addEventListener('click', function(e) { window.closeGuestDropdownAndFilter(e); });

    const lbOverlay = document.getElementById('lightbox');
    if (lbOverlay) lbOverlay.addEventListener('click', function(e) { window.closeLightbox(e); });
    const lbCloseBtn = document.getElementById('lbCloseBtn');
    if (lbCloseBtn) lbCloseBtn.addEventListener('click', function() { window.closeLightbox(); });
    const lbPrevBtn = document.getElementById('lbBtnPrev');
    if (lbPrevBtn) lbPrevBtn.addEventListener('click', function() { window.lbPrev(); });
    const lbNextBtn = document.getElementById('lbBtnNext');
    if (lbNextBtn) lbNextBtn.addEventListener('click', function() { window.lbNext(); });

    const priceOverlay = document.getElementById('priceInfoModalOverlay');
    if (priceOverlay) priceOverlay.addEventListener('click', function(e) { window.closePriceInfoModal(e); });
    const priceCard = document.getElementById('priceInfoModalCard');
    if (priceCard) priceCard.addEventListener('click', function(e) { e.stopPropagation(); });
    const priceClose = document.getElementById('priceInfoCloseBtn');
    if (priceClose) priceClose.addEventListener('click', function() { window.closePriceInfoModal(); });

    const rtOverlay = document.getElementById('realtimeSlotModalOverlay');
    if (rtOverlay) rtOverlay.addEventListener('click', function(e) { window.closeRealtimeSlotModal(e); });
    const rtCard = document.getElementById('realtimeSlotModalCard');
    if (rtCard) rtCard.addEventListener('click', function(e) { e.stopPropagation(); });
    const rtClose = document.getElementById('realtimeSlotCloseBtn');
    if (rtClose) rtClose.addEventListener('click', function() { window.closeRealtimeSlotModal(); });
    const rtOk = document.getElementById('realtimeSlotOkBtn');
    if (rtOk) rtOk.addEventListener('click', function() { window.closeRealtimeSlotModal(); });

    document.addEventListener('click', function(e) {
        const lbTarget = e.target.closest('[data-ako-lightbox]');
        if (lbTarget) {
            window.openLightbox(Number(lbTarget.getAttribute('data-ako-lightbox')));
            return;
        }
        const collapseBtn = e.target.closest('[data-ako-collapse]');
        if (collapseBtn) {
            window.toggleCollapse(Number(collapseBtn.getAttribute('data-ako-collapse')));
            return;
        }
        const priceInfoBtn = e.target.closest('[data-ako-price-info]');
        if (priceInfoBtn) {
            window.openPriceInfoModal(Number(priceInfoBtn.getAttribute('data-ako-price-info')));
            return;
        }
        const chooseBtn = e.target.closest('[data-ako-choose]');
        if (chooseBtn) {
            window.handlePilihKamar(Number(chooseBtn.getAttribute('data-ako-choose')));
            return;
        }
        const navBtn = e.target.closest('[data-ako-nav]');
        if (navBtn && !navBtn.disabled) {
            window.akomodasiNav(Number(navBtn.getAttribute('data-ako-nav')));
        }
    });
})();
</script>
@endpush
