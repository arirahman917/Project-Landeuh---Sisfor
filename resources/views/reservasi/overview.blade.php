@extends('layouts.booking')
@section('title', 'Overview Reservasi - Landeuh Village Riverside')
@section('content')
<style nonce="{{ $cspNonce ?? '' }}">
.ov-page{background:#F8EDD8;min-height:100vh;position:relative;overflow-x:clip}
.ov-header{background:rgba(248,237,216,0.97);border-bottom:1px solid rgba(0,0,0,0.08);padding:0.75rem 1rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;transform:translateZ(0);will-change:transform}
@media(min-width:768px){.ov-header{padding:1rem 1.5rem}}
.ov-logo{display:flex;align-items:center;gap:0.75rem}
.ov-logo img{height:36px;object-fit:contain}
@media(min-width:768px){.ov-logo img{height:42px}}
.ov-header-title-desk{display:none;font-size:1.05rem;font-weight:800;color:#222;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:380px}
@media(min-width:768px){
    .ov-header-title-desk{display:block}
    .ov-service-title{display:none!important}
}
@media(min-width:1024px){
    .ov-header-title-desk{font-size:1.15rem;max-width:520px}
}
.ov-steps{display:flex;align-items:center;gap:0.4rem;font-size:0.8rem;font-weight:600}
@media(min-width:768px){.ov-steps{gap:0.5rem;font-size:0.85rem}}
.ov-steps .step{display:flex;align-items:center;gap:0.35rem}
.ov-steps .num{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:#fff}
@media(min-width:768px){.ov-steps .num{width:24px;height:24px}}
.ov-steps .num.active{background:#3a523a}
.ov-steps .num.inactive{background:#bbb}
.ov-steps .line{width:25px;height:2px;background:#ccc}
@media(min-width:768px){.ov-steps .line{width:40px}}
.ov-service-title{text-align:center;padding:0.75rem 1rem 0.25rem}
.ov-service-title h1{font-size:1.05rem;font-weight:800;color:#222;line-height:1.35}
@media(min-width:768px){.ov-service-title h1{font-size:1.25rem}}
.ov-back{display:inline-flex;align-items:center;gap:0.5rem;font-weight:700;font-size:0.95rem;cursor:pointer;color:#333;margin:0.5rem 0 0.75rem;background:transparent;border:none;padding:0.25rem 0;min-height:44px}
.ov-back:hover{color:#3a523a}
.ov-back:focus-visible{outline:2px solid #2c402c;outline-offset:2px;border-radius:0.375rem}
.ov-section-title{display:flex;align-items:center;gap:0.5rem;font-size:1.1rem;font-weight:800;color:#333;margin-top:0.5rem;margin-bottom:1rem}
.ov-form-group{margin-bottom:0.85rem}
.ov-form-group label{display:block;font-size:0.82rem;font-weight:600;color:#444;margin-bottom:0.25rem}
.ov-form-group label .req{color:#e53e3e}
.ov-form-group input,.ov-form-group select{width:100%;padding:0.55rem 0.75rem;border:none;border-bottom:2px solid #ccc;background:transparent;font-size:0.9rem;outline:none;transition:border-color 0.2s}
.ov-form-group input:focus{border-bottom-color:#3a523a}
.ov-form-group input.is-invalid{border-bottom-color:#dc2626 !important}
.ov-form-group input.is-valid{border-bottom-color:#16a34a !important}
.ov-form-group .hint{font-size:0.7rem;color:#999;margin-top:0.2rem}
.ov-form-group .input-feedback{font-size:0.72rem;margin-top:0.25rem;display:flex;align-items:center;gap:0.35rem;font-weight:500}
.ov-form-group .input-feedback.error{color:#dc2626}
.ov-form-group .input-feedback.success{color:#16a34a}
.ov-form-row{display:grid;grid-template-columns:1fr 1fr;gap:0.75rem}
.ov-checkbox{display:flex;align-items:center;gap:0.6rem;cursor:pointer;font-size:0.85rem;font-weight:600;margin:0.65rem 0}
.ov-checkbox input[type=checkbox]{width:18px;height:18px;accent-color:#3a523a;cursor:pointer}
.ov-tambahan{margin-top:0.4rem}
.ov-catatan{background:linear-gradient(to right, rgb(248, 237, 216) 0%, transparent 100%);border-radius:0.75rem;padding:0.75rem 0.85rem;margin:0.85rem 0}
.ov-catatan .item{display:flex;align-items:flex-start;gap:0.5rem;font-size:0.75rem;color:#666;margin-bottom:0.35rem}
.ov-btn-simpan{background:#3a523a;color:#fff;border:none;padding:0.8rem 2.5rem;border-radius:0.75rem;font-size:0.95rem;font-weight:700;cursor:pointer;transition:0.2s;display:block;margin:1.5rem auto 0}
.ov-btn-simpan:hover{background:#2c402c}
.ov-main-left{flex:1;min-width:0;width:100%}
.ov-sidebar{width:100%;min-width:0}
@media(min-width:768px){
    .ov-sidebar{position:sticky;top:80px;width:340px;min-width:340px;flex-shrink:0}
}
@media(min-width:1024px){
    .ov-sidebar{width:360px;min-width:360px}
}

/* Left container card */
.ov-left-container{background:#FAF2E4;border:1px solid rgba(223,212,190,0.8);border-radius:1rem;padding:0.85rem 1rem;box-shadow:0 2px 10px rgba(0,0,0,0.04);margin-bottom:1rem;transform:translateZ(0)}
@media(min-width:768px){.ov-left-container{padding:1.25rem 1.5rem}}

/* RIGHT Sidebar Cards — cream */
.ov-card{background:#FAF2E4;border:1px solid rgba(223,212,190,0.8);border-radius:1rem;box-shadow:0 2px 10px rgba(0,0,0,0.04);margin-bottom:1rem;overflow:hidden;transform:translateZ(0)}
.ov-card-inner{padding:0.85rem 1rem}
@media(min-width:768px){.ov-card-inner{padding:1.15rem 1.25rem}}
.ov-card h3{font-size:1.05rem;font-weight:800;display:flex;align-items:center;gap:0.5rem;margin-top:0.5rem;margin-bottom:1rem}

/* Ribbon alert */
.ov-ribbon{background:#c0392b;color:#fff;padding:0.5rem 0.85rem;font-size:0.75rem;font-weight:600;border-radius:0.75rem 0.75rem 0 0}
@media(min-width:768px){.ov-ribbon{padding:0.55rem 1.15rem;font-size:0.78rem}}

/* Check-in/Check-out highlight — clean fast rendering */
.ov-checkin-highlight{background:#ffffff;border:none;border-radius:0;padding:0.75rem 0.65rem;margin-bottom:0.75rem}
@media(min-width:768px){.ov-checkin-highlight{padding:0.85rem 1rem}}
.ov-checkin-row{display:flex;justify-content:space-between;align-items:center;position:relative;gap:0.25rem}
.ov-checkin-row .ci-label{font-size:0.65rem;color:#e53e3e;font-weight:700;text-transform:uppercase;letter-spacing:0.5px}
.ov-checkin-row .ci-date{font-size:0.78rem;font-weight:700;color:#333;line-height:1.25}
@media(min-width:768px){.ov-checkin-row .ci-date{font-size:0.85rem}}
.ov-checkin-row .ci-time{font-size:0.65rem;color:#999;margin-top:2px}
.ov-checkin-row .ci-mid{text-align:center;font-size:0.75rem;color:#666;flex-shrink:0;padding:0 0.25rem}
.ov-checkin-row .ci-mid .arrow{font-size:1.1rem;color:#999;line-height:1}
.ov-guest-info{font-size:0.8rem;color:#555;margin:0.6rem 0 0;display:flex;align-items:center;gap:0.4rem}

/* Price highlight — clean fast rendering */
.ov-price-highlight{background:#ffffff;border:none;border-radius:0;padding:0.75rem 0.85rem;margin-bottom:0.75rem}
@media(min-width:768px){.ov-price-highlight{padding:1rem}}
.ov-price-row{display:flex;justify-content:space-between;align-items:center;gap:0.75rem;font-size:0.8rem;color:#555;padding:0.2rem 0}
.ov-price-row span:last-child{white-space:nowrap;text-align:right;flex-shrink:0}
.ov-price-total{border-top:2px solid #3a523a;padding-top:0.6rem;margin-top:0.5rem}
.ov-price-total .amount{font-size:clamp(1.05rem, 2vw, 1.25rem);font-weight:800;color:#c0392b;white-space:nowrap;text-align:right}
@media(min-width:768px){.ov-price-total .amount{font-size:clamp(1.05rem, 1.8vw, 1.25rem)}}
.ov-btn-lanjut{width:100%;background:#3a523a;color:#fff;border:none;padding:0.85rem;border-radius:0.75rem;font-size:1rem;font-weight:700;cursor:pointer;transition:0.2s;margin-top:0.75rem}
.ov-btn-lanjut:hover{background:#2c402c}
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:100;display:none;align-items:center;justify-content:center}
.modal-overlay.show{display:flex}
.modal-box{background:#fff;border-radius:1rem;padding:1.5rem;max-width:550px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.2);max-height:80vh;overflow-y:auto}
.modal-box h4{font-size:1rem;font-weight:800;margin-bottom:0.75rem}
.modal-box p{font-size:0.85rem;color:#555;margin-bottom:0.5rem}
.modal-box .close{text-align:right}
.modal-box .close button{background:#3a523a;color:#fff;border:none;padding:0.5rem 1.5rem;border-radius:0.5rem;cursor:pointer;font-weight:600}
.modal-validate-overlay{position:fixed;inset:0;z-index:200;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity 0.25s ease}
.modal-validate-overlay.show{opacity:1;pointer-events:auto}
.modal-validate-overlay .mv-backdrop{position:absolute;inset:0;background:rgba(0,0,0,0.4)}
.modal-validate-overlay .mv-card{position:relative;z-index:1;background:#fff;border-radius:1.25rem;box-shadow:0 25px 60px rgba(0,0,0,0.2);width:90%;max-width:360px;padding:2.2rem 1.5rem 1.75rem;text-align:center;transform:scale(0.92);transition:transform 0.25s cubic-bezier(0.34,1.56,0.64,1)}
.modal-validate-overlay .mv-card.mv-card-wide{max-width:410px}
@media(max-width:480px){.modal-validate-overlay .mv-card.mv-card-wide{padding:2rem 1.25rem 1.5rem}}
.modal-validate-overlay.show .mv-card{transform:scale(1)}
.mv-icon{display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;color:#dc2626}
.mv-icon.warn{background:transparent;color:#dc2626}
.mv-icon.question{background:transparent;color:#b45309}
.mv-icon svg{width:48px;height:48px}
.mv-title{font-size:1.15rem;font-weight:800;color:#1f2937;margin-bottom:0.4rem}
.mv-msg{font-size:0.88rem;color:#4b5563;line-height:1.55;margin-bottom:1.5rem}
.mv-error-inline{display:none;margin-bottom:1rem;padding:0.65rem 0.85rem;border-radius:0.6rem;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:0.8rem;line-height:1.45;text-align:left}
.mv-actions{display:grid;grid-template-columns:1fr 1fr;gap:0.65rem}
@media(max-width:359px){.mv-actions{grid-template-columns:1fr}}
.mv-btn{width:100%;min-height:46px;border:1.5px solid transparent;padding:0.72rem 0.75rem;border-radius:0.75rem;font-size:clamp(0.8125rem,2.6vw,0.9rem);font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;white-space:nowrap;transition:background-color 0.2s,border-color 0.2s,opacity 0.2s}
.mv-btn:focus-visible{outline:2px solid #2c402c;outline-offset:2px}
.mv-btn:disabled{cursor:not-allowed;opacity:0.65}
.mv-btn-secondary{background:#fff;color:#374151;border-color:#78716c}
.mv-btn-secondary:hover:not(:disabled){background:#f5f5f4;border-color:#57534e}
.mv-btn-secondary:active:not(:disabled){background:#e7e5e4}
.mv-btn-primary{background:#3a523a;color:#fff;border-color:#3a523a}
.mv-btn-primary:hover:not(:disabled){background:#2c402c;border-color:#2c402c}
.mv-btn-primary:active:not(:disabled){background:#1e2e1e}
@media(prefers-reduced-motion:reduce){.modal-validate-overlay,.modal-validate-overlay .mv-card,.mv-btn{transition:none!important}}
@media(max-width:768px){.ov-form-row{grid-template-columns:1fr}.ov-main-grid{flex-direction:column!important;gap:0!important}.ov-main-left,.ov-sidebar{width:100%!important;min-width:0!important;max-width:100%!important;position:static!important}}
#noHpIcon,#noHpError,#untukSayaStatement,#tambahanSection{display:none}
.ov-main-grid-flex{display:flex;gap:1.5rem;align-items:flex-start}
.ov-slot-alert{margin-bottom:1.15rem;padding:0.9rem 1rem;border-radius:0.75rem;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:0.86rem;line-height:1.5;display:flex;align-items:flex-start;gap:0.65rem}
.ov-slot-alert--ok{background:#ecfdf5;border-color:#a7f3d0;color:#065f46}
.ov-slot-alert-ico{margin-top:2px}
.ov-slot-alert-title{font-weight:700;margin-bottom:0.2rem}
.ov-slot-alert-btn{margin-top:0.5rem;padding:0.45rem 0.9rem;border-radius:0.5rem;background:#3a523a;color:#fff;font-weight:700;font-size:0.8rem;border:none;cursor:pointer;min-height:44px}
.ov-form-sub{font-size:0.82rem;color:#666;margin-bottom:1rem}
.ov-hp-wrap{position:relative;display:flex;align-items:center}
.ov-hp-icon{position:absolute;right:0.5rem;pointer-events:none;line-height:1}
.ov-hp-ok-ico{color:#16a34a;font-size:1.15rem}
.ov-hp-err-ico{color:#dc2626;font-size:1.15rem}
.ov-hp-err-msg-ico{font-size:0.95rem;flex-shrink:0}
.ov-email-readonly{background-color:rgba(0,0,0,0.05);cursor:not-allowed}
.ov-untuk-saya-note{font-size:0.85rem;color:#3a523a;font-weight:600;margin:0.5rem 0;padding:0.5rem 0.75rem;background:#e8f5e9;border-radius:0.5rem}
.ov-divider{border-top:1px solid rgba(0,0,0,0.1);margin:1.25rem 0}
.ov-terms-body{font-size:0.85rem;color:#333;line-height:1.6;text-align:left;margin:1rem 0 1.5rem 0}
.ov-terms-lead{font-size:0.85rem;color:#374151;margin-bottom:1rem}
.ov-terms-highlight{border-left:3.5px solid #165b40;padding-left:1rem;margin:1.25rem 0}
.ov-terms-h5{font-weight:700;color:#1c1917;margin-bottom:0.35rem;font-size:0.88rem}
.ov-terms-h5--flush{margin-top:0;margin-bottom:0.5rem;letter-spacing:-0.2px}
.ov-terms-list{list-style-type:disc;padding-left:1.25rem;font-size:0.85rem;color:#374151;line-height:1.6;margin:0}
.ov-terms-list--gap{display:flex;flex-direction:column;gap:0.4rem}
.ov-terms-strong{color:#111827;font-weight:700}
.ov-terms-sec{margin-bottom:1rem}
.ov-terms-sec--last{margin-bottom:0}
.ov-terms-p{font-size:0.85rem;color:#374151;line-height:1.6;margin:0}
.mv-card--loading{padding:2.25rem 1.5rem}
.mv-icon--loading{margin:0 auto 1.25rem;color:#3a523a}
.mv-msg--tight{margin-bottom:0}
.ov-rate-weekday{color:#15803d}
.ov-rate-weekend{color:#c2410c}
.ov-rate-highseason{color:#b91c1c}
.ov-btn-lanjut:disabled{opacity:0.75;cursor:not-allowed;background:#6b7280;color:#ffffff}
</style>

<div class="ov-page">
    {{-- Batik Ornaments --}}
    <x-batik-ornaments />

    {{-- Header --}}
    <div class="ov-header">
        <div class="ov-logo">
            <a href="/" class="flex items-center shrink-0">
                <img src="{{ asset('images/logo-landeuh.webp') }}" alt="Logo">
            </a>
            <div class="ov-header-title-desk" id="headerTitleDesk">Loading...</div>
        </div>
        <div class="ov-steps shrink-0">
            <div class="step"><div class="num active">1</div> Review</div>
            <div class="line"></div>
            <div class="step"><div class="num inactive">2</div> Bayar</div>
        </div>
    </div>

    {{-- Nama Layanan Terpilih (Centered below top bar) --}}
    <div class="ov-service-title relative z-10 max-w-7xl mx-auto px-4">
        <h1 id="headerTitle">Loading...</h1>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-1 relative z-10">
        <button type="button" class="ov-back" id="btnOverviewBack">← Kembali</button>

        <div class="ov-main-grid ov-main-grid-flex">
            {{-- LEFT: All Content in Single Container --}}
            <div class="ov-main-left">
                {{-- Data Pemesan & Catatan Section --}}
                <div class="ov-left-container">
                    @if(!empty($slotUnavailableMessage) || ($remainingSlots ?? 1) <= 0)
                        <div id="overviewSlotAlert" role="alert" class="ov-slot-alert">
                            <iconify-icon icon="lucide:alert-circle" class="text-lg shrink-0 ov-slot-alert-ico"></iconify-icon>
                            <div>
                                <div class="ov-slot-alert-title">Slot Tanggal Tidak Tersedia</div>
                                <div>{{ $slotUnavailableMessage ?? 'Tanggal yang Anda pilih sedang dalam proses pemesanan oleh tamu lain atau sudah penuh. Silakan kembali untuk memilih kamar atau tanggal lain.' }}</div>
                            </div>
                        </div>
                    @endif
                    <div class="ov-section-title">
                        <iconify-icon icon="lucide:mail" class="text-lg"></iconify-icon> Data Pemesan
                    </div>
                    <p class="ov-form-sub">Pastikan seluruh data terisi dengan lengkap dan benar.</p>

                    <div class="ov-form-group">
                        <label>Nama Lengkap<span class="req">*</span></label>
                        <input type="text" id="namaLengkap" placeholder="" value="{{ Auth::check() ? Auth::user()->name : '' }}">
                        <div class="hint">Sesuai KTP/paspor/SIM (tanpa tanda baca atau gelar)</div>
                    </div>
                    <div class="ov-form-row">
                        <div class="ov-form-group">
                            <label for="noHp">Nomor Handphone (WhatsApp)<span class="req">*</span></label>
                            <div class="ov-hp-wrap">
                                <input type="tel" id="noHp" placeholder="08xxxxxxxxxx atau +62xxxxxxxxxx" value="{{ Auth::check() ? Auth::user()->phone : '' }}" autocomplete="tel">
                                <span id="noHpIcon" class="ov-hp-icon"></span>
                            </div>
                            <div class="hint" id="noHpHint">Contoh: 08123456789 atau +628123456789</div>
                            <div class="input-feedback error" id="noHpError"></div>
                        </div>
                        <div class="ov-form-group">
                            <label for="email">Email<span class="req">*</span></label>
                            <input type="email" id="email" placeholder="" value="{{ Auth::check() ? Auth::user()->email : '' }}" @if(Auth::check()) readonly class="ov-email-readonly" @endif>
                            <div class="hint">Contoh: email@example.com</div>
                        </div>
                    </div>

                    <label class="ov-checkbox"><input type="checkbox" id="chkUntukSaya"> Pesanan ini untuk saya?</label>

                    <div id="untukSiapaSection">
                        <div class="ov-form-group">
                            <label>Untuk Siapa?<span class="req">*</span></label>
                            <input type="text" id="untukSiapa" placeholder="">
                            <div class="hint">Sesuai KTP/paspor/SIM (tanpa tanda baca atau gelar)</div>
                        </div>
                    </div>
                    <div id="untukSayaStatement" class="ov-untuk-saya-note"></div>

                    <label class="ov-checkbox"><input type="checkbox" id="chkTambahan"> Apakah ada tambahan orang?</label>

                    <div id="tambahanSection" class="ov-tambahan mt-2 pt-2 border-t border-gray-100">
                        <div class="flex items-center justify-between text-xs sm:text-sm text-gray-700 py-1.5 border-b border-gray-100/60">
                            <div class="flex items-center gap-2 min-w-0">
                                <iconify-icon icon="lucide:baby" class="text-base text-gray-500 shrink-0"></iconify-icon>
                                <span class="font-medium text-gray-800">Anak di bawah 5 tahun <span class="text-emerald-700 font-bold">Free</span></span>
                            </div>
                            <span class="text-[11px] sm:text-xs text-gray-500 font-medium whitespace-nowrap shrink-0 ml-2">(maks 2 orang)</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-100/60">
                            <div class="flex items-center gap-2 min-w-0">
                                <iconify-icon icon="lucide:user" class="text-base text-gray-500 shrink-0"></iconify-icon>
                                <span class="text-xs sm:text-sm font-medium text-gray-800">Anak di atas 5 tahun</span>
                            </div>
                            <div class="flex items-center gap-2.5 shrink-0">
                                <button type="button" id="btn-min-anak" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center rounded-full border border-red-300 text-red-500 hover:bg-red-50 transition cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed" disabled>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" /></svg>
                                </button>
                                <span class="text-xs sm:text-sm font-bold w-4 text-center text-gray-800" id="valAnak">0</span>
                                <button type="button" id="btn-plus-anak" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center rounded-full border border-emerald-400 text-emerald-600 hover:bg-emerald-50 transition cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <iconify-icon icon="lucide:users" class="text-base text-gray-500 shrink-0"></iconify-icon>
                                <span class="text-xs sm:text-sm font-medium text-gray-800">Dewasa di atas 17 tahun</span>
                            </div>
                            <div class="flex items-center gap-2.5 shrink-0">
                                <button type="button" id="btn-min-dewasa" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center rounded-full border border-red-300 text-red-500 hover:bg-red-50 transition cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed" disabled>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" /></svg>
                                </button>
                                <span class="text-xs sm:text-sm font-bold w-4 text-center text-gray-800" id="valDewasaTambahan">0</span>
                                <button type="button" id="btn-plus-dewasa" class="w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center rounded-full border border-emerald-400 text-emerald-600 hover:bg-emerald-50 transition cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 sm:h-4 sm:w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Divider --}}
                    <div class="ov-divider"></div>

                    {{-- Catatan --}}
                    <div class="ov-section-title">
                        <iconify-icon icon="lucide:clipboard-list" class="text-lg"></iconify-icon> Catatan
                    </div>
                    <div class="ov-catatan" id="catatanBox">
                        <div class="item"><iconify-icon icon="ph:hand-pointing-bold" class="text-sm mt-0.5 text-gray-500 shrink-0"></iconify-icon> Anak di bawah umur 5 tahun Free, maksimal 2 anak.</div>
                        <div class="item"><iconify-icon icon="ph:hand-pointing-bold" class="text-sm mt-0.5 text-gray-500 shrink-0"></iconify-icon> Tambahan anak di atas 5 tahun 75k/orang (Include Extramattrass Lantai Ketebalan 5cm)</div>
                        <div class="item"><iconify-icon icon="ph:hand-pointing-bold" class="text-sm mt-0.5 text-gray-500 shrink-0"></iconify-icon> Tambahan dewasa di atas 17 tahun 100k/orang (Include Extramattrass Lantai Ketebalan 5cm)</div>
                    </div>
                    
                    {{-- Kebijakan Reservasi --}}
                    <div class="mt-4 mb-2 flex flex-col md:flex-row md:items-center md:justify-between gap-1 md:gap-2">
                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" id="chkKebijakan" class="w-5 h-5 rounded accent-[#3a523a] cursor-pointer shrink-0">
                            <span class="text-sm sm:text-base font-bold text-gray-800 whitespace-nowrap">Setujui Kebijakan Reservasi</span>
                        </label>
                        <div class="pl-7 md:pl-0">
                            <button type="button" id="btnOpenKebijakan" class="text-xs sm:text-sm text-blue-600 hover:text-blue-800 underline cursor-pointer font-medium whitespace-nowrap inline-block bg-transparent border-0 p-0">Klik baca kebijakan</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Sidebar --}}
            <div class="ov-sidebar">
                {{-- Validasi Reservasi Card --}}
                <div class="ov-card">
                    {{-- Red Ribbon --}}
                    <div class="ov-ribbon" id="redRibbonSlots">
                        <div class="flex items-center gap-2 w-full text-xs font-semibold whitespace-nowrap overflow-hidden">
                            <iconify-icon icon="lucide:alert-triangle" class="text-sm shrink-0"></iconify-icon>
                            <span class="truncate">Jangan sampai kehabisan! Sisa <strong id="sisaKamar">{{ $remainingSlots ?? 3 }}</strong> kamar lagi</span>
                        </div>
                    </div>
                    <div class="ov-card-inner">
                        <h3>
                            <iconify-icon icon="lucide:calendar-check" class="text-lg"></iconify-icon> Validasi Reservasi
                        </h3>
                        {{-- Check-in / Check-out Highlight --}}
                        <div class="ov-checkin-highlight">
                            <div class="ov-checkin-row">
                                <div class="flex-1 min-w-0">
                                    <div class="ci-label">Check-in</div>
                                    <div class="ci-date" id="dynCheckin">Selasa, 28 April 2026</div>
                                    <div class="ci-time">Dari 14.00</div>
                                </div>
                                <div class="ci-mid shrink-0 px-2 sm:px-3 text-center">
                                    <div id="malamText" class="whitespace-nowrap font-semibold text-[11px] sm:text-xs text-gray-600">1 malam</div>
                                    <div class="arrow">→</div>
                                </div>
                                <div class="flex-1 min-w-0 text-right">
                                    <div class="ci-label">Check-out</div>
                                    <div class="ci-date" id="dynCheckout">Rabu, 29 April 2026</div>
                                    <div class="ci-time">Hingga 12.00</div>
                                </div>
                            </div>
                        </div>
                        <div class="ov-guest-info" id="guestInfo">
                            <iconify-icon icon="lucide:user-check" class="text-base"></iconify-icon>
                            <span id="guestInfoText">4 Dewasa</span>
                        </div>
                    </div>
                </div>

                {{-- Verifikasi Harga Card --}}
                <div class="ov-card">
                    <div class="ov-card-inner">
                        <h3>
                            <iconify-icon icon="lucide:tag" class="text-lg"></iconify-icon> Verifikasi Harga
                        </h3>
                        {{-- Price Highlight --}}
                        <div class="ov-price-highlight">
                            <div id="priceBreakdown">
                                <div class="ov-price-row"><span id="priceLabel">Harga kamar (1 malam)</span><span id="priceValue">IDR 1.200.000</span></div>
                            </div>
                            <div class="ov-price-total">
                                <div class="text-sm font-bold text-gray-900 mb-0.5">Total</div>
                                <div class="flex items-baseline justify-between gap-2 flex-wrap">
                                    <span id="totalMalamText" class="text-xs text-gray-500 font-medium whitespace-nowrap">1 kamar, 1 malam</span>
                                    <span class="amount ml-auto" id="totalHarga">IDR 1.200.000</span>
                                </div>
                            </div>
                        </div>
                        <button class="ov-btn-lanjut" id="btnLanjutkan" type="button" {{ (!empty($slotUnavailableMessage) || ($remainingSlots ?? 1) <= 0) ? 'disabled' : '' }}>{{ (!empty($slotUnavailableMessage) || ($remainingSlots ?? 1) <= 0) ? 'Slot Tidak Tersedia' : 'Lanjutkan' }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Kebijakan --}}
    <div class="modal-overlay" id="modalKebijakan">
        <div class="modal-box">
            <h4>Syarat & Ketentuan Layanan</h4>
            <div class="ov-terms-body">
                <p class="ov-terms-lead">Syarat & ketentuan berikut mengatur penggunaan sistem pemesanan online dan aturan menginap di Landeuh Village Riverside. Dengan melakukan reservasi, Anda dianggap telah menyetujui seluruh ketentuan ini.</p>
                
                <div class="ov-terms-highlight">
                    <h5 class="ov-terms-h5 ov-terms-h5--flush">
                        Kebijakan reschedule dan pembatalan
                    </h5>
                    <ul class="ov-terms-list ov-terms-list--gap">
                        <li>Seluruh pesanan yang telah dikonfirmasi dan dibayar bersifat <strong class="ov-terms-strong">tidak dapat dibatalkan atau di-refund</strong> dengan alasan apa pun.</li>
                        <li>Pelanggan <strong class="ov-terms-strong">dapat mengajukan reschedule</strong> tanggal menginap.</li>
                        <li>Pengajuan reschedule wajib diajukan oleh pelanggan <strong class="ov-terms-strong">minimal H-3</strong> sebelum tanggal check-in.</li>
                        <li>Persetujuan reschedule didasarkan pada <strong class="ov-terms-strong">ketersediaan kamar</strong> di tanggal baru serta persetujuan resmi dari pihak Admin.</li>
                        <li>Reschedule hanya berlaku dengan <strong class="ov-terms-strong">durasi menginap (jumlah malam) yang sama</strong> dengan pemesanan awal.</li>
                    </ul>
                </div>

                <div class="ov-terms-sec">
                    <h5 class="ov-terms-h5">1. Ketentuan Check-In & Check-Out</h5>
                    <ul class="ov-terms-list">
                        <li>Waktu Check-In resmi: pukul 14.00 – 21.00 WIB.</li>
                        <li>Waktu Check-Out maksimal: pukul 12.00 WIB.</li>
                        <li>Check-in di luar jam operasional standar wajib diinformasikan terlebih dahulu ke pihak pengelola.</li>
                    </ul>
                </div>

                <div class="ov-terms-sec">
                    <h5 class="ov-terms-h5">2. Aturan Umum Penginapan</h5>
                    <ul class="ov-terms-list">
                        <li>Dilarang keras membawa senjata tajam, senjata api, narkoba, bahan kimia berbahaya, dan hewan peliharaan ke dalam area Landeuh Village.</li>
                        <li>Tamu berkewajiban menjaga kebersihan, ketertiban, dan ketenangan demi kenyamanan bersama.</li>
                        <li>Kerusakan fasilitas akibat kelalaian tamu akan dikenakan denda sesuai dengan nilai kerusakan.</li>
                    </ul>
                </div>

                <div class="ov-terms-sec--last">
                    <h5 class="ov-terms-h5">3. Pembayaran & Konfirmasi</h5>
                    <p class="ov-terms-p">Reservasi Anda hanya dianggap sah setelah pembayaran diverifikasi oleh sistem kami. Segala bentuk keterlambatan pembayaran dapat menyebabkan reservasi dibatalkan otomatis.</p>
                </div>
            </div>
            <div class="close"><button type="button" id="btnCloseKebijakan">Tutup</button></div>
        </div>
    </div>

    {{-- Modal Loading Modern --}}
    <div class="modal-validate-overlay" id="modalLoading">
        <div class="mv-backdrop"></div>
        <div class="mv-card mv-card--loading">
            <div class="mv-icon mv-icon--loading">
                <iconify-icon icon="lucide:loader-2" class="animate-spin text-4xl"></iconify-icon>
            </div>
            <div class="mv-title">Mohon Tunggu</div>
            <div class="mv-msg mv-msg--tight">Kami sedang memproses permintaan anda</div>
        </div>
    </div>

    {{-- Modal Validasi Modern --}}
    <div class="modal-validate-overlay" id="modalValidasi">
        <div class="mv-backdrop" id="validasiModalBackdrop"></div>
        <div class="mv-card">
            <div class="mv-icon warn">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div class="mv-title" id="mvTitle">Perhatian</div>
            <div class="mv-msg" id="mvMsg">Harap lengkapi data yang diperlukan.</div>
            <button type="button" id="btnCloseValidasi" class="mv-btn mv-btn-primary">Mengerti</button>
        </div>
    </div>

    {{-- Modal Konfirmasi Kembali (Lihat Kamar Lain) --}}
    <div class="modal-validate-overlay" id="modalKonfirmasiKembali" role="dialog" aria-modal="true" aria-labelledby="leaveModalTitle" aria-describedby="leaveModalDesc" aria-hidden="true">
        <div class="mv-backdrop" id="leaveModalBackdrop"></div>
        <div class="mv-card mv-card-wide">
            <div class="mv-icon question" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
            </div>
            <h3 class="mv-title" id="leaveModalTitle">Ingin pilih {{ ($isCorporate ?? false) ? 'paket' : 'kamar' }} lain?</h3>
            <p class="mv-msg" id="leaveModalDesc">Jika Anda kembali ke halaman pilihan {{ ($isCorporate ?? false) ? 'paket' : 'kamar' }}, seluruh data pemesanan yang sudah diisi tidak akan tersimpan.</p>
            <div class="mv-error-inline" id="leaveModalError" role="alert"></div>
            <div class="mv-actions">
                <button type="button" class="mv-btn mv-btn-secondary" id="btnLeaveOverview">Lihat {{ ($isCorporate ?? false) ? 'Paket' : 'Kamar' }} Lain</button>
                <button type="button" class="mv-btn mv-btn-primary" id="btnStayOverview">Lanjut Pesan</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('vendor/iconify/iconify-icon.min.js') }}"></script>
<script src="{{ asset('js/akomodasi-data.js') }}"></script>
<script nonce="{{ $cspNonce ?? '' }}">
function showValidationModal(title, msg) {
    document.getElementById('mvTitle').textContent = title;
    document.getElementById('mvMsg').textContent = msg;
    const modal = document.getElementById('modalValidasi');
    modal.classList.add('show');
}
function closeValidationModal() {
    document.getElementById('modalValidasi').classList.remove('show');
}
(function(){
    @php
        $pendingBookingData = isset($pendingBooking) && $pendingBooking ? [
            'no_pesanan' => $pendingBooking->no_pesanan,
            'pemesan_nama' => $pendingBooking->pemesan_nama,
            'pemesan_telp' => $pendingBooking->pemesan_telp,
            'pemesan_email' => $pendingBooking->pemesan_email,
            'nama_tamu' => $pendingBooking->nama_tamu,
            'tambahan_anak' => (int) ($pendingBooking->tambahan_anak ?? 0),
            'tambahan_dewasa' => (int) ($pendingBooking->tambahan_dewasa ?? 0),
            'jumlah_pax' => $pendingBooking->jumlah_pax ? (int) $pendingBooking->jumlah_pax : null,
            'malam' => max(1, (int) ($pendingBooking->malam ?? 1)),
            'check_in_date' => $pendingBooking->check_in_date ? \Carbon\Carbon::parse($pendingBooking->check_in_date)->format('Y-m-d') : null,
            'is_draft_submitted' => (bool) ($isDraftSubmitted ?? false),
        ] : null;
    @endphp
    const serverPendingBooking = @json($pendingBookingData);
    const serverResolvedCheckin = @json($resolvedCheckin ?? null);
    const serverResolvedMalam = @json($resolvedMalam ?? null);
    let activeBookingNo = serverPendingBooking ? serverPendingBooking.no_pesanan : null;
    if (activeBookingNo) {
        const initOverviewUrl = new URL(window.location.href);
        if (initOverviewUrl.searchParams.get('booking_no') !== activeBookingNo) {
            initOverviewUrl.searchParams.set('booking_no', activeBookingNo);
            window.history.replaceState(null, '', initOverviewUrl.toString());
        }
    }

    // Parse accommodation ID via URL
    const urlParts = window.location.pathname.split('/');
    const akoId = parseInt(urlParts[urlParts.length - 1]) || 1;

    // Parse malam parameter
    const params = new URLSearchParams(window.location.search);
    const malam = parseInt(params.get('malam')) || serverResolvedMalam || 1;
    const pax = parseInt(params.get('pax')) || (serverPendingBooking ? serverPendingBooking.jumlah_pax : null) || null;
    const isCorp = {{ isset($isCorporate) && $isCorporate ? 'true' : 'false' }};

    // Parse checkin date parameter (menghindari pergeseran timezone UTC)
    const checkinParam = params.get('checkin') || serverResolvedCheckin;
    let displayDate = new Date();
    if (checkinParam) {
        const dateParts = checkinParam.split('-');
        if (dateParts.length === 3) {
            displayDate = new Date(parseInt(dateParts[0]), parseInt(dateParts[1]) - 1, parseInt(dateParts[2]));
        }
    }
    const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const mNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    if (!isNaN(displayDate.getTime())) {
        const formatted = `${days[displayDate.getDay()]}, ${displayDate.getDate()} ${mNames[displayDate.getMonth()]} ${displayDate.getFullYear()}`;
        document.getElementById('dynCheckin').textContent = formatted;
    }

    // Find selected accommodation passed by controller
    const accommodationRaw = @json($accommodation);
    const akoItem = {
        id: accommodationRaw.id,
        jenis: accommodationRaw.jenis,
        judul: accommodationRaw.judul,
        maxOrang: accommodationRaw.max_orang,
        hargaWeekday: parseFloat(accommodationRaw.harga_weekday),
        hargaWeekend: parseFloat(accommodationRaw.harga_weekend),
        hargaHighseason: parseFloat(accommodationRaw.harga_highseason),
        catatan: typeof accommodationRaw.catatan === 'string' ? JSON.parse(accommodationRaw.catatan) : (accommodationRaw.catatan || []),
        fasilitas: typeof accommodationRaw.fasilitas === 'string' ? JSON.parse(accommodationRaw.fasilitas) : (accommodationRaw.fasilitas || []),
        makanan: typeof accommodationRaw.makanan === 'string' ? JSON.parse(accommodationRaw.makanan) : (accommodationRaw.makanan || []),
        gambar: typeof accommodationRaw.gambar === 'string' ? JSON.parse(accommodationRaw.gambar) : (accommodationRaw.gambar || [])
    };

    const dateSettings = @json($dateSettings ?? []);

    const weekdayDates = dateSettings.find(s => s.type === 'weekday')?.dates?.split(',').map(s => s.trim()) || [];
    const weekendDates = dateSettings.find(s => s.type === 'weekend')?.dates?.split(',').map(s => s.trim()) || [];
    
    const highseasonDates = [];
    dateSettings.forEach(s => {
        if (s.type === 'highseason' && s.dates) {
            s.dates.split(',').forEach(dStr => {
                const trimmed = dStr.trim();
                if (trimmed && !highseasonDates.includes(trimmed)) {
                    highseasonDates.push(trimmed);
                }
            });
        }
    });

    const anakPrice = 75000;
    const dewasaPrice = 100000;
    const maxOrang = akoItem.maxOrang;

    // Calculate dynamic stay dates & night-by-night pricing
    const datesOfStay = [];
    let checkinDate = new Date(); // fallback to today
    if (checkinParam) {
        const parts = checkinParam.split('-');
        if (parts.length === 3) {
            checkinDate = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
        }
    }

    for (let i = 0; i < malam; i++) {
        const d = new Date(checkinDate);
        d.setDate(d.getDate() + i);
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        datesOfStay.push(`${yyyy}-${mm}-${dd}`);
    }

    let totalBasePrice = 0;
    const priceBreakdownDetails = [];
    
    datesOfStay.forEach(dateStr => {
        let price = akoItem.hargaWeekday;
        let typeLabel = 'Weekday';
        
        if (highseasonDates.includes(dateStr)) {
            price = akoItem.hargaHighseason;
            typeLabel = 'Highseason';
        } else if (weekendDates.includes(dateStr)) {
            price = akoItem.hargaWeekend;
            typeLabel = 'Weekend';
        } else if (weekdayDates.includes(dateStr)) {
            price = akoItem.hargaWeekday;
            typeLabel = 'Weekday';
        } else {
            // Day of week fallback
            const parts = dateStr.split('-');
            const d = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
            const dayOfWeek = d.getDay();
            if (dayOfWeek === 5 || dayOfWeek === 6) { // Friday or Saturday
                price = akoItem.hargaWeekend;
                typeLabel = 'Weekend';
            } else {
                price = akoItem.hargaWeekday;
                typeLabel = 'Weekday';
            }
        }
        
        if ((isCorp || (akoItem.jenis && (akoItem.jenis === 'Corporate Glamping' || akoItem.jenis === 'Corporate Cabin'))) && pax) {
            price = price * pax;
        }
        
        totalBasePrice += price;
        priceBreakdownDetails.push({ date: dateStr, price: price, label: typeLabel });
    });

    // Sync header title with dynamic data
    const titleText = (isCorp || (akoItem.jenis && (akoItem.jenis === 'Corporate Glamping' || akoItem.jenis === 'Corporate Cabin'))) && pax
        ? `${akoItem.judul} (${pax} pax)`
        : `${akoItem.judul} (${maxOrang} pax)`;
    if (document.getElementById('headerTitle')) document.getElementById('headerTitle').textContent = titleText;
    if (document.getElementById('headerTitleDesk')) document.getElementById('headerTitleDesk').textContent = titleText;

    // Sync guest info
    if ((isCorp || (akoItem.jenis && (akoItem.jenis === 'Corporate Glamping' || akoItem.jenis === 'Corporate Cabin'))) && pax) {
        document.getElementById('guestInfoText').textContent = `${pax} Pax`;
        const chkTambahanLabel = document.getElementById('chkTambahan')?.closest('label');
        if (chkTambahanLabel) chkTambahanLabel.style.display = 'none';
        
        const redRibbon = document.getElementById('redRibbonSlots');
        if (redRibbon) redRibbon.style.display = 'none';
    } else {
        document.getElementById('guestInfoText').textContent = `${maxOrang} Dewasa`;
    }

    // Sync malam labels
    document.getElementById('malamText').textContent = `${malam} malam`;
    document.getElementById('totalMalamText').textContent = `1 kamar, ${malam} malam`;

    // Calculate checkout date
    const checkinStr = document.getElementById('dynCheckin').textContent;
    const parts = checkinStr.split(', ');
    if(parts.length === 2) {
        const dateStr = parts[1];
        const months = {'Januari':0,'Februari':1,'Maret':2,'April':3,'Mei':4,'Juni':5,'Juli':6,'Agustus':7,'September':8,'Oktober':9,'November':10,'Desember':11};
        const dParts = dateStr.split(' ');
        if(dParts.length === 3) {
            let d = new Date(parseInt(dParts[2]), months[dParts[1]], parseInt(dParts[0]));
            d.setDate(d.getDate() + malam);
            const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            const mNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            document.getElementById('dynCheckout').textContent = `${days[d.getDay()]}, ${d.getDate()} ${mNames[d.getMonth()]} ${d.getFullYear()}`;
        }
    }

    // Sync price labels
    function fmt(n){ return 'IDR ' + n.toLocaleString('id-ID'); }
    if ((isCorp || (akoItem.jenis && (akoItem.jenis === 'Corporate Glamping' || akoItem.jenis === 'Corporate Cabin'))) && pax) {
        document.getElementById('priceLabel').textContent = `Harga paket ${akoItem.judul} - ${pax} pax (${malam} malam)`;
    } else {
        document.getElementById('priceLabel').textContent = `Harga kamar ${akoItem.judul} - ${maxOrang} pax (${malam} malam)`;
    }
    document.getElementById('priceValue').textContent = fmt(totalBasePrice);
    document.getElementById('totalHarga').textContent = fmt(totalBasePrice);

    // Sync catatan list
    if(akoItem.catatan && akoItem.catatan.length > 0){
        const box = document.getElementById('catatanBox');
        box.innerHTML = akoItem.catatan.map(c =>
            `<div class="item"><iconify-icon icon="ph:hand-pointing-bold" class="text-sm mt-0.5 text-gray-500 shrink-0"></iconify-icon> ${c}</div>`
        ).join('');
    }

    let anak=0, dewasa=0;

    window.adj=function(type,delta){
        if(type==='anak'){
            anak=Math.max(0,Math.min(5,anak+delta));
            document.getElementById('valAnak').textContent=anak;
            const btnMin = document.getElementById('btn-min-anak');
            const btnPlus = document.getElementById('btn-plus-anak');
            if(btnMin) btnMin.disabled = (anak <= 0);
            if(btnPlus) btnPlus.disabled = (anak >= 5);
        } else {
            dewasa=Math.max(0,Math.min(5,dewasa+delta));
            document.getElementById('valDewasaTambahan').textContent=dewasa;
            const btnMin = document.getElementById('btn-min-dewasa');
            const btnPlus = document.getElementById('btn-plus-dewasa');
            if(btnMin) btnMin.disabled = (dewasa <= 0);
            if(btnPlus) btnPlus.disabled = (dewasa >= 5);
        }
        updateHarga();
    };

    // Automatically set up chkUntukSaya behavior if logged in via backend
    const isLoggedInBackend = {{ Auth::check() ? 'true' : 'false' }};
    if (isLoggedInBackend) {
        document.getElementById('chkUntukSaya').checked = true;
        document.getElementById('untukSiapaSection').style.display = 'none';
        const stmt = document.getElementById('untukSayaStatement');
        if (stmt) {
            stmt.style.display = 'block';
            stmt.textContent = 'Pesanan untuk: ' + '{{ Auth::check() ? Auth::user()->name : "" }}';
        }
    }

    // Interactive UI
    document.getElementById('chkUntukSaya').addEventListener('change',function(){
        const sec=document.getElementById('untukSiapaSection');
        const stmt=document.getElementById('untukSayaStatement');
        if(this.checked){
            sec.style.display='none';
            stmt.style.display='block';
            stmt.textContent='Pesanan untuk: '+(document.getElementById('namaLengkap').value||'(isi nama lengkap dulu)');
        }else{
            sec.style.display='block';
            stmt.style.display='none';
        }
    });

    document.getElementById('namaLengkap').addEventListener('input',function(){
        const chk=document.getElementById('chkUntukSaya');
        if(chk.checked){
            document.getElementById('untukSayaStatement').textContent='Pesanan untuk: '+(this.value||'(isi nama lengkap dulu)');
        }
    });

    document.getElementById('chkTambahan').addEventListener('change',function(){
        document.getElementById('tambahanSection').style.display=this.checked?'block':'none';
        if(!this.checked){
            anak=0;
            dewasa=0;
            document.getElementById('valAnak').textContent='0';
            document.getElementById('valDewasaTambahan').textContent='0';
            const btnMinAnak = document.getElementById('btn-min-anak');
            const btnMinDewasa = document.getElementById('btn-min-dewasa');
            if(btnMinAnak) btnMinAnak.disabled = true;
            if(btnMinDewasa) btnMinDewasa.disabled = true;
        }
        updateHarga();
    });

    // Hitung dan tampilkan rincian harga
    function updateHarga() {
        let info = `${maxOrang} Dewasa`;
        if ((isCorp || (akoItem.jenis && (akoItem.jenis === 'Corporate Glamping' || akoItem.jenis === 'Corporate Cabin'))) && pax) {
            info = `${pax} Pax`;
        } else {
            if(anak>0)info+=` + ${anak} Anak (di atas 5 tahun)`;
            if(dewasa>0)info+=` + ${dewasa} Dewasa (di atas 17 tahun)`;
        }
        document.getElementById('guestInfoText').textContent=info;

        let breakdownLabel = `Harga kamar ${akoItem.judul} - ${maxOrang} pax (${malam} malam)`;
        if ((isCorp || (akoItem.jenis && (akoItem.jenis === 'Corporate Glamping' || akoItem.jenis === 'Corporate Cabin'))) && pax) {
            breakdownLabel = `Harga paket ${akoItem.judul} - ${pax} pax (${malam} malam)`;
        }
        let breakdown = `<div class="flex items-start justify-between text-xs sm:text-sm font-bold text-gray-900 pb-1.5 border-b border-gray-200/60 mb-2 gap-2"><span class="min-w-0 leading-snug">${breakdownLabel}</span><span class="whitespace-nowrap font-bold text-gray-900 ml-auto shrink-0">${fmt(totalBasePrice)}</span></div>`;
        
        breakdown += `<div class="space-y-1.5 my-2 pl-2 border-l-2 border-emerald-600/30">`;
        priceBreakdownDetails.forEach((night) => {
            const parts = night.date.split('-');
            const d = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
            const mNamesFull = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            const formattedDate = `${d.getDate()} ${mNamesFull[d.getMonth()]}`;
            
            let rateCls = 'ov-rate-weekday';
            if (night.label === 'Weekend') {
                rateCls = 'ov-rate-weekend';
            } else if (night.label === 'Highseason') {
                rateCls = 'ov-rate-highseason';
            }
            
            breakdown += `
            <div class="flex items-center justify-between text-xs py-0.5 gap-2">
                <div class="flex items-center gap-1.5 min-w-0">
                    <span class="text-stone-700 font-medium whitespace-nowrap text-[11px] sm:text-xs">${formattedDate}</span>
                    <span class="text-[10px] font-bold shrink-0 ${rateCls}">${night.label}</span>
                </div>
                <span class="text-stone-600 font-semibold whitespace-nowrap text-right ml-auto text-[11px] sm:text-xs shrink-0">${fmt(night.price)}</span>
            </div>`;
        });
        breakdown += `</div>`;

        let total = totalBasePrice;
        if(anak>0){
            const subAnak = anak * anakPrice * malam;
            total += subAnak;
            breakdown += `
            <div class="flex items-start justify-between gap-2 text-xs py-1.5 px-1 border-t border-gray-200/50 my-1">
                <div class="min-w-0">
                    <div class="font-semibold text-gray-800 text-xs">Tambahan: Anak (&gt;5 thn)</div>
                    <div class="text-[10px] text-gray-500">${anak} orang × ${malam} malam</div>
                </div>
                <span class="font-bold text-gray-800 whitespace-nowrap text-right shrink-0 text-xs">${fmt(subAnak)}</span>
            </div>`;
        }
        if(dewasa>0){
            const subDewasa = dewasa * dewasaPrice * malam;
            total += subDewasa;
            breakdown += `
            <div class="flex items-start justify-between gap-2 text-xs py-1.5 px-1 border-t border-gray-200/50 my-1">
                <div class="min-w-0">
                    <div class="font-semibold text-gray-800 text-xs">Tambahan: Dewasa (&gt;17 thn)</div>
                    <div class="text-[10px] text-gray-500">${dewasa} orang × ${malam} malam</div>
                </div>
                <span class="font-bold text-gray-800 whitespace-nowrap text-right shrink-0 text-xs">${fmt(subDewasa)}</span>
            </div>`;
        }
        document.getElementById('priceBreakdown').innerHTML=breakdown;
        document.getElementById('totalHarga').textContent=fmt(total);
    }

    // Hydrate form saat kembali dari halaman metode pembayaran dengan booking pending aktif
    if (serverPendingBooking) {
        const namaInput = document.getElementById('namaLengkap');
        const hpInput = document.getElementById('noHp');
        const emailInput = document.getElementById('email');
        const chkSaya = document.getElementById('chkUntukSaya');
        const secUntukSiapa = document.getElementById('untukSiapaSection');
        const inputUntukSiapa = document.getElementById('untukSiapa');
        const stmtUntukSaya = document.getElementById('untukSayaStatement');

        if (namaInput && serverPendingBooking.pemesan_nama) {
            namaInput.value = serverPendingBooking.pemesan_nama;
        }
        if (hpInput && serverPendingBooking.pemesan_telp) {
            hpInput.value = serverPendingBooking.pemesan_telp;
        }
        if (emailInput && !emailInput.readOnly && serverPendingBooking.pemesan_email) {
            emailInput.value = serverPendingBooking.pemesan_email;
        }

        if (serverPendingBooking.pemesan_nama) {
            const isSameGuest = (serverPendingBooking.pemesan_nama || '').trim() === (serverPendingBooking.nama_tamu || '').trim();
            if (chkSaya && secUntukSiapa && stmtUntukSaya) {
                if (isSameGuest) {
                    chkSaya.checked = true;
                    secUntukSiapa.style.display = 'none';
                    stmtUntukSaya.style.display = 'block';
                    stmtUntukSaya.textContent = 'Pesanan untuk: ' + (namaInput ? namaInput.value : serverPendingBooking.pemesan_nama);
                } else {
                    chkSaya.checked = false;
                    secUntukSiapa.style.display = 'block';
                    stmtUntukSaya.style.display = 'none';
                    if (inputUntukSiapa) {
                        inputUntukSiapa.value = serverPendingBooking.nama_tamu || '';
                    }
                }
            }
        }

        if (!isCorp && (serverPendingBooking.tambahan_anak > 0 || serverPendingBooking.tambahan_dewasa > 0)) {
            anak = Math.max(0, Math.min(5, serverPendingBooking.tambahan_anak || 0));
            dewasa = Math.max(0, Math.min(5, serverPendingBooking.tambahan_dewasa || 0));
            const chkTambahan = document.getElementById('chkTambahan');
            const tambahanSection = document.getElementById('tambahanSection');
            if (chkTambahan) chkTambahan.checked = true;
            if (tambahanSection) tambahanSection.style.display = 'block';
            document.getElementById('valAnak').textContent = anak;
            document.getElementById('valDewasaTambahan').textContent = dewasa;
            const btnMinAnak = document.getElementById('btn-min-anak');
            const btnPlusAnak = document.getElementById('btn-plus-anak');
            const btnMinDewasa = document.getElementById('btn-min-dewasa');
            const btnPlusDewasa = document.getElementById('btn-plus-dewasa');
            if (btnMinAnak) btnMinAnak.disabled = (anak <= 0);
            if (btnPlusAnak) btnPlusAnak.disabled = (anak >= 5);
            if (btnMinDewasa) btnMinDewasa.disabled = (dewasa <= 0);
            if (btnPlusDewasa) btnPlusDewasa.disabled = (dewasa >= 5);
        }

        if (serverPendingBooking.is_draft_submitted) {
            const chkKebijakan = document.getElementById('chkKebijakan');
            if (chkKebijakan) chkKebijakan.checked = true;
        }
    }

    // Render price breakdown immediately on page load
    updateHarga();

    // ==========================================================
    // Validasi Nomor Handphone (WhatsApp): Awalan 08 / +62 / 62
    // ==========================================================
    const noHpInput = document.getElementById('noHp');
    const noHpHint = document.getElementById('noHpHint');
    const noHpError = document.getElementById('noHpError');
    const noHpIcon = document.getElementById('noHpIcon');

    function checkPhoneValidity(rawVal, showUi = false) {
        const val = (rawVal || '').trim();

        if (!val) {
            if (showUi) setPhoneUi(false, 'Nomor Handphone (WhatsApp) wajib diisi.');
            return { valid: false, message: 'Nomor Handphone (WhatsApp) wajib diisi.' };
        }

        // Hanya karakter angka, +, spasi, dan dash (-) yang diperbolehkan
        if (!/^[0-9+\s\-]+$/.test(val)) {
            const msg = 'Nomor handphone hanya boleh berisi angka.';
            if (showUi) setPhoneUi(false, msg);
            return { valid: false, message: msg };
        }

        const clean = val.replace(/[\s\-]/g, '');

        // Cek awalan nomor: wajib 08, +62, atau 62
        const is08 = clean.startsWith('08');
        const isPlus62 = clean.startsWith('+62');
        const is62 = clean.startsWith('62');

        if (!is08 && !isPlus62 && !is62) {
            const msg = 'Nomor handphone harus diawali dengan 08 atau +62.';
            if (showUi) setPhoneUi(false, msg);
            return { valid: false, message: msg };
        }

        // Hitung total digit angka (tanpa tanda +)
        const digits = clean.replace(/[^0-9]/g, '');

        if (is08) {
            if (digits.length < 10) {
                const msg = 'Nomor handphone terlalu pendek (minimal 10 digit).';
                if (showUi) setPhoneUi(false, msg);
                return { valid: false, message: msg };
            }
            if (digits.length > 13) {
                const msg = 'Nomor handphone dengan awalan 08 maksimal 13 digit.';
                if (showUi) setPhoneUi(false, msg);
                return { valid: false, message: msg };
            }
        } else if (isPlus62 || is62) {
            if (digits.length < 11) {
                const msg = 'Nomor handphone terlalu pendek (minimal 11 digit).';
                if (showUi) setPhoneUi(false, msg);
                return { valid: false, message: msg };
            }
            if (digits.length > 14) {
                const msg = 'Nomor handphone dengan awalan +62 maksimal 14 digit.';
                if (showUi) setPhoneUi(false, msg);
                return { valid: false, message: msg };
            }
        }

        if (showUi) setPhoneUi(true);
        return { valid: true, clean: clean };
    }

    function setPhoneUi(isValid, errorMsg = '') {
        if (!noHpInput) return;
        if (isValid) {
            noHpInput.classList.remove('is-invalid');
            noHpInput.classList.add('is-valid');
            if (noHpError) noHpError.style.display = 'none';
            if (noHpHint) noHpHint.style.display = 'block';
            if (noHpIcon) {
                noHpIcon.innerHTML = '<iconify-icon icon="lucide:check-circle-2" class="ov-hp-ok-ico"></iconify-icon>';
                noHpIcon.style.display = 'block';
            }
        } else {
            noHpInput.classList.remove('is-valid');
            noHpInput.classList.add('is-invalid');
            if (noHpError) {
                noHpError.innerHTML = '<iconify-icon icon="lucide:alert-circle" class="ov-hp-err-msg-ico"></iconify-icon><span>' + errorMsg + '</span>';
                noHpError.style.display = 'flex';
            }
            if (noHpHint) noHpHint.style.display = 'none';
            if (noHpIcon) {
                noHpIcon.innerHTML = '<iconify-icon icon="lucide:alert-circle" class="ov-hp-err-ico"></iconify-icon>';
                noHpIcon.style.display = 'block';
            }
        }
    }

    function resetPhoneUi() {
        if (!noHpInput) return;
        noHpInput.classList.remove('is-valid', 'is-invalid');
        if (noHpError) noHpError.style.display = 'none';
        if (noHpHint) noHpHint.style.display = 'block';
        if (noHpIcon) noHpIcon.style.display = 'none';
    }

    if (noHpInput) {
        // Validasi awal jika field terisi otomatis
        if (noHpInput.value.trim().length > 0) {
            checkPhoneValidity(noHpInput.value, true);
        }

        // Realtime interaction saat pengguna mengetik
        noHpInput.addEventListener('input', function() {
            const raw = this.value;
            if (!raw.trim()) {
                resetPhoneUi();
                return;
            }

            // Hapus karakter selain angka, +, spasi, dash
            const sanitized = raw.replace(/[^0-9+\s\-]/g, '');
            if (sanitized !== raw) {
                this.value = sanitized;
            }

            const clean = this.value.replace(/[\s\-]/g, '');

            // Deteksi cepat jika awal karakter jelas bukan awalan nomor seluler Indonesia
            if (clean.length >= 2 && !clean.startsWith('08') && !clean.startsWith('+62') && !clean.startsWith('62') && !clean.startsWith('+') && !clean.startsWith('0')) {
                setPhoneUi(false, 'Nomor handphone harus diawali dengan 08 atau +62.');
            } else if (clean.length >= 10) {
                checkPhoneValidity(this.value, true);
            } else {
                resetPhoneUi();
            }
        });

        // Validasi saat kursor meninggalkan input (blur)
        noHpInput.addEventListener('blur', function() {
            if (this.value.trim().length > 0) {
                checkPhoneValidity(this.value, true);
            }
        });
    }

    document.getElementById('btnLanjutkan').addEventListener('click',function(){
        const nama = document.getElementById('namaLengkap').value.trim();
        const hp = document.getElementById('noHp').value.trim();
        const em = document.getElementById('email').value.trim();
        const chkSaya = document.getElementById('chkUntukSaya').checked;
        const untukSiapa = document.getElementById('untukSiapa')?.value?.trim() || '';
        const kebijakan = document.getElementById('chkKebijakan').checked;

        if(!nama){showValidationModal('Data Belum Lengkap','Nama Lengkap wajib diisi.');return;}
        
        // Verifikasi nomor Handphone WhatsApp
        const phoneCheck = checkPhoneValidity(hp, true);
        if(!phoneCheck.valid){
            showValidationModal('Format Nomor Tidak Valid', phoneCheck.message);
            if (noHpInput) noHpInput.focus();
            return;
        }

        if(!em){showValidationModal('Data Belum Lengkap','Alamat Email wajib diisi.');return;}
        if(!chkSaya && !untukSiapa){showValidationModal('Data Belum Lengkap','Kolom "Untuk Siapa" wajib diisi.');return;}
        if(!kebijakan){showValidationModal('Kebijakan Belum Disetujui','Harap setujui Kebijakan Reservasi terlebih dahulu sebelum melanjutkan.');return;}

        // Pastikan harga terupdate sebelum lanjut
        updateHarga();

        const modal=document.getElementById('modalLoading');
        modal.classList.add('show');
        
        // Bersihkan data pembayaran lama agar tidak ada kebocoran cache browser
        sessionStorage.removeItem('res_va');
        sessionStorage.removeItem('res_payment_method');
        sessionStorage.removeItem('res_minimarket');
        sessionStorage.removeItem('res_wallet');
        sessionStorage.removeItem('res_market');
        sessionStorage.removeItem('res_payment_status');
        sessionStorage.removeItem('res_snap_token');
        sessionStorage.removeItem('res_booking_no');
        if (!isCorp) {
            sessionStorage.removeItem('res_corp_judul');
            sessionStorage.removeItem('res_corp_fasilitas');
            sessionStorage.removeItem('res_corp_makanan');
            sessionStorage.removeItem('res_corp_gambar');
        }
        
        const guestName = chkSaya ? nama : untukSiapa;

        // Siapkan data untuk dikirim ke backend MySQL
        const payload = {
            pemesan_nama: nama,
            pemesan_telp: phoneCheck.clean || hp,
            pemesan_email: em,
            nama_tamu: guestName,
            check_in_date: document.getElementById('dynCheckin').textContent,
            malam: malam,
            jumlah_pax: pax,
            tambahan_anak: anak,
            tambahan_dewasa: dewasa,
            total: document.getElementById('totalHarga').textContent,
            metode_pembayaran: 'pending'
        };
        if (activeBookingNo) {
            payload.booking_no = activeBookingNo;
        }
        if (isCorp) {
            payload.corporate_package_id = akoId;
        } else {
            payload.accommodation_id = akoId;
        }

        // Kirim data via AJAX POST ke database
        fetch('/reservasi/store', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(payload)
        })
        .then(async response => {
            const isJson = response.headers.get('content-type')?.includes('application/json');
            if(!response.ok) {
                if (isJson) {
                    const err = await response.json();
                    throw err;
                }
                throw new Error('Server mengembalikan kesalahan (HTTP ' + response.status + '). Pastikan database MySQL aktif.');
            }
            if (!isJson) {
                throw new Error('Respon server bukan format JSON.');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Simpan data ke sessionStorage untuk dibaca di halaman pembayaran mockup
                const finalJudul = ((isCorp || (akoItem.jenis && (akoItem.jenis === 'Corporate Glamping' || akoItem.jenis === 'Corporate Cabin'))) && pax)
                    ? `${akoItem.judul} (${pax} pax)`
                    : akoItem.judul;
                sessionStorage.setItem('res_judul', finalJudul);
                sessionStorage.setItem('res_nama', nama);
                sessionStorage.setItem('res_hp', phoneCheck.clean || hp);
                sessionStorage.setItem('res_email', em);
                sessionStorage.setItem('res_tamu', guestName);
                sessionStorage.setItem('res_guest', document.getElementById('guestInfoText').textContent);
                sessionStorage.setItem('res_malam', malam);
                sessionStorage.setItem('res_checkin', document.getElementById('dynCheckin').textContent);
                sessionStorage.setItem('res_checkout', document.getElementById('dynCheckout').textContent);
                const authoritativeTotalText = (data.booking && data.booking.total != null)
                    ? ('IDR ' + Number(data.booking.total).toLocaleString('id-ID'))
                    : document.getElementById('totalHarga').textContent;
                sessionStorage.setItem('res_total', authoritativeTotalText);
                sessionStorage.setItem('res_akoId', akoId);
                sessionStorage.setItem('res_is_corporate', isCorp ? '1' : '0');
                
                if (isCorp) {
                    sessionStorage.setItem('res_corp_judul', akoItem.judul);
                    sessionStorage.setItem('res_corp_fasilitas', JSON.stringify(akoItem.fasilitas));
                    sessionStorage.setItem('res_corp_makanan', JSON.stringify(akoItem.makanan));
                    sessionStorage.setItem('res_corp_gambar', akoItem.gambar && akoItem.gambar.length > 0 ? akoItem.gambar[0] : '');
                }
                
                // Simpan nomor pesanan resmi hasil generate MySQL
                activeBookingNo = data.booking.no_pesanan;
                sessionStorage.setItem('res_booking_no', data.booking.no_pesanan);
                sessionStorage.setItem('res_snap_token', data.booking.snap_token);
                sessionStorage.setItem('res_created_at', data.booking.created_at);
                if (checkinParam) {
                    sessionStorage.setItem('res_checkin_iso', checkinParam);
                }

                // Simpan riwayat booking_no di URL untuk navigasi riwayat browser
                const currentOverviewUrl = new URL(window.location.href);
                currentOverviewUrl.searchParams.set('booking_no', data.booking.no_pesanan);
                window.history.replaceState(null, '', currentOverviewUrl.toString());

                setTimeout(() => {
                    window.location.href = '/reservasi/metode-pembayaran/' + akoId + '?booking_no=' + encodeURIComponent(data.booking.no_pesanan) + (isCorp ? '&is_corporate=1' : '');
                }, 1000);
            } else {
                showValidationModal('Perhatian', data.message || 'Gagal menyimpan pesanan.');
                modal.classList.remove('show');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showValidationModal('Perhatian', error.message || 'Terjadi kesalahan saat memproses pesanan.');
            modal.classList.remove('show');
        });
    });

    // Modal Konfirmasi Kembali (Pilih Kamar Lain)
    const btnOverviewBack = document.getElementById('btnOverviewBack');
    const leaveModal = document.getElementById('modalKonfirmasiKembali');
    const leaveBackdrop = document.getElementById('leaveModalBackdrop');
    const leaveDesc = document.getElementById('leaveModalDesc');
    const leaveError = document.getElementById('leaveModalError');
    const btnLeave = document.getElementById('btnLeaveOverview');
    const btnStay = document.getElementById('btnStayOverview');
    let isCancellingBooking = false;

    function clearDraftSessionKeys() {
        const keys = [
            'res_booking_no', 'res_created_at', 'res_snap_token',
            'res_va', 'res_payment_method', 'res_minimarket',
            'res_wallet', 'res_market', 'res_payment_status', 'res_checkin_iso'
        ];
        keys.forEach(k => sessionStorage.removeItem(k));
    }

    function resetLeaveModalUi() {
        isCancellingBooking = false;
        if (btnLeave) {
            btnLeave.disabled = false;
            btnLeave.textContent = isCorp ? 'Lihat Paket Lain' : 'Lihat Kamar Lain';
        }
        if (btnStay) {
            btnStay.disabled = false;
        }
        if (leaveError) {
            leaveError.style.display = 'none';
            leaveError.textContent = '';
        }
    }

    function openLeaveModal() {
        if (!leaveModal) return;
        resetLeaveModalUi();
        const unitWord = isCorp ? 'paket' : 'kamar';
        if (leaveDesc) {
            leaveDesc.textContent = activeBookingNo
                ? `Jika Anda kembali ke halaman pilihan ${unitWord}, pesanan yang belum dibayar akan dibatalkan dan data yang sudah diisi tidak akan tersimpan.`
                : `Jika Anda kembali ke halaman pilihan ${unitWord}, seluruh data pemesanan yang sudah diisi tidak akan tersimpan.`;
        }
        leaveModal.classList.add('show');
        leaveModal.setAttribute('aria-hidden', 'false');
        if (btnStay) {
            setTimeout(() => btnStay.focus(), 20);
        }
    }

    function closeLeaveModal() {
        if (!leaveModal || isCancellingBooking) return;
        leaveModal.classList.remove('show');
        leaveModal.setAttribute('aria-hidden', 'true');
        if (btnOverviewBack) {
            btnOverviewBack.focus();
        }
    }

    if (btnOverviewBack) {
        btnOverviewBack.addEventListener('click', openLeaveModal);
    }
    if (btnStay) {
        btnStay.addEventListener('click', closeLeaveModal);
    }
    if (leaveBackdrop) {
        leaveBackdrop.addEventListener('click', closeLeaveModal);
    }
    document.addEventListener('keydown', function(e) {
        if (!leaveModal || !leaveModal.classList.contains('show')) return;
        if (e.key === 'Escape') {
            e.preventDefault();
            closeLeaveModal();
        } else if (e.key === 'Tab' && btnLeave && btnStay) {
            if (e.shiftKey && document.activeElement === btnLeave) {
                e.preventDefault();
                btnStay.focus();
            } else if (!e.shiftKey && document.activeElement === btnStay) {
                e.preventDefault();
                btnLeave.focus();
            }
        }
    });

    if (btnLeave) {
        btnLeave.addEventListener('click', async function() {
            if (isCancellingBooking) return;
            const targetCatalogUrl = isCorp ? '/paket-corporate' : '/akomodasi';

            if (!activeBookingNo) {
                clearDraftSessionKeys();
                window.location.href = targetCatalogUrl;
                return;
            }

            isCancellingBooking = true;
            btnLeave.disabled = true;
            btnLeave.textContent = 'Membatalkan...';
            if (btnStay) btnStay.disabled = true;
            if (leaveError) {
                leaveError.style.display = 'none';
                leaveError.textContent = '';
            }

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch('/reservasi/update-status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        no_pesanan: activeBookingNo,
                        status: 'failed'
                    })
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok || data.success === false) {
                    throw new Error(data.message || 'Gagal membatalkan pesanan sementara.');
                }

                activeBookingNo = null;
                clearDraftSessionKeys();
                window.location.href = targetCatalogUrl;
            } catch (err) {
                isCancellingBooking = false;
                btnLeave.disabled = false;
                btnLeave.textContent = isCorp ? 'Lihat Paket Lain' : 'Lihat Kamar Lain';
                if (btnStay) btnStay.disabled = false;
                if (leaveError) {
                    leaveError.textContent = (err && err.message) ? err.message : 'Gagal membatalkan pesanan sementara. Periksa koneksi Anda lalu coba lagi.';
                    leaveError.style.display = 'block';
                }
            }
        });
    }

    // Hide loading/leave modals on browser history navigation
    window.addEventListener('pageshow', function(event) {
        const loadingModal = document.getElementById('modalLoading');
        if (loadingModal) {
            loadingModal.classList.remove('show');
        }
        if (leaveModal && !isCancellingBooking) {
            leaveModal.classList.remove('show');
            leaveModal.setAttribute('aria-hidden', 'true');
        }
    });

    // Pantau status slot secara real-time saat berada di Overview (deteksi draft kedaluwarsa/dibatalkan atau slot baru terbuka)
    const btnLanjutOverview = document.getElementById('btnLanjutkan');
    let overviewRealtimeInFlight = false;
    function ensureSlotAlertBanner(title, desc, showReloadAction) {
        let alertEl = document.getElementById('overviewSlotAlert');
        if (!alertEl) {
            const leftBox = document.querySelector('.ov-left-container');
            if (!leftBox) return;
            alertEl = document.createElement('div');
            alertEl.id = 'overviewSlotAlert';
            alertEl.setAttribute('role', 'alert');
            alertEl.className = 'ov-slot-alert';
            leftBox.insertBefore(alertEl, leftBox.firstChild);
        } else {
            alertEl.className = 'ov-slot-alert';
        }
        if (showReloadAction) {
            alertEl.classList.add('ov-slot-alert--ok');
        }
        alertEl.innerHTML = '';
        const body = document.createElement('div');
        const tDiv = document.createElement('div');
        tDiv.className = 'ov-slot-alert-title';
        tDiv.textContent = title;
        const dDiv = document.createElement('div');
        dDiv.textContent = desc;
        body.appendChild(tDiv);
        body.appendChild(dDiv);
        if (showReloadAction) {
            const reloadBtn = document.createElement('button');
            reloadBtn.type = 'button';
            reloadBtn.textContent = 'Ambil Slot Sekarang';
            reloadBtn.className = 'ov-slot-alert-btn';
            reloadBtn.addEventListener('click', function() { window.location.reload(); });
            body.appendChild(reloadBtn);
        }
        alertEl.appendChild(body);
    }

    function lockOverviewSubmit(title, desc) {
        ensureSlotAlertBanner(title, desc, false);
        if (btnLanjutOverview) {
            btnLanjutOverview.disabled = true;
            btnLanjutOverview.textContent = 'Slot Tidak Tersedia';
            btnLanjutOverview.style.opacity = '0.75';
            btnLanjutOverview.style.cursor = 'not-allowed';
            btnLanjutOverview.style.background = '#6b7280';
        }
        clearInterval(overviewPollTimer);
    }

    const overviewPollTimer = setInterval(async function() {
        if (document.hidden || overviewRealtimeInFlight) return;
        overviewRealtimeInFlight = true;
        try {
            const ciIso = checkinParam || serverResolvedCheckin || '';
            const qs = new URLSearchParams({
                scope: 'overview',
                id: String(akoId),
                is_corporate: isCorp ? '1' : '0',
                checkin: ciIso,
                malam: String(malam),
                booking_no: activeBookingNo || ''
            });
            const res = await fetch('/reservasi/realtime-availability?' + qs.toString(), {
                headers: { 'Accept': 'application/json' },
                cache: 'no-store'
            });
            if (!res.ok) return;
            const data = await res.json();

            if (activeBookingNo) {
                if (data.booking_status && data.booking_status !== 'pending' && data.booking_status !== 'success') {
                    activeBookingNo = null;
                    lockOverviewSubmit(
                        'Batas Waktu Pemesanan Berakhir',
                        'Pesanan sementara Anda telah kedaluwarsa atau dibatalkan sehingga slot dilepaskan. Silakan kembali untuk memilih ulang.'
                    );
                } else if (data.available === false) {
                    lockOverviewSubmit(
                        'Tanggal Tidak Tersedia',
                        data.message || 'Tanggal yang Anda pilih sedang diliburkan atau tidak tersedia lagi. Silakan kembali dan pilih tanggal lain.'
                    );
                }
            } else if (data.available && data.remaining_slots > 0) {
                ensureSlotAlertBanner(
                    'Slot Tanggal Kini Tersedia',
                    'Tamu sebelumnya baru saja membatalkan pemesanan di tanggal ini.',
                    true
                );
                clearInterval(overviewPollTimer);
            }
        } catch (err) {
            // Abaikan error jaringan sesaat saat polling
        } finally {
            overviewRealtimeInFlight = false;
        }
    }, 500);
    document.getElementById('btn-min-anak')?.addEventListener('click', function() { adj('anak', -1); });
    document.getElementById('btn-plus-anak')?.addEventListener('click', function() { adj('anak', 1); });
    document.getElementById('btn-min-dewasa')?.addEventListener('click', function() { adj('dewasa', -1); });
    document.getElementById('btn-plus-dewasa')?.addEventListener('click', function() { adj('dewasa', 1); });
    document.getElementById('btnOpenKebijakan')?.addEventListener('click', function() {
        document.getElementById('modalKebijakan')?.classList.add('show');
    });
    document.getElementById('btnCloseKebijakan')?.addEventListener('click', function() {
        document.getElementById('modalKebijakan')?.classList.remove('show');
    });
    document.getElementById('validasiModalBackdrop')?.addEventListener('click', closeValidationModal);
    document.getElementById('btnCloseValidasi')?.addEventListener('click', closeValidationModal);
})();
</script>
@endpush
@endsection
