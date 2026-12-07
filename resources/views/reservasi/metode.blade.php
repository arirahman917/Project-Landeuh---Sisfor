@extends('layouts.booking')
@section('title', 'Metode Pembayaran - Landeuh Village Riverside')
@section('content')
@php
    $midtransIsProd = (bool) ($midtransConfig['is_production'] ?? config('services.midtrans.is_production', false));
    $midtransClientKey = (string) ($midtransConfig['client_key'] ?? config('services.midtrans.client_key', ''));
    $snapScriptUrl = (string) ($midtransConfig['snap_script_url'] ?? ($midtransIsProd ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js'));
    $threeDsScriptUrl = (string) ($midtransConfig['3ds_script_url'] ?? 'https://api.midtrans.com/v2/assets/js/midtrans-new-3ds.min.js');

    $isCorpBooking = isset($booking) && !is_null($booking->corporate_package_id);
    $bookingUnit = isset($booking) ? ($isCorpBooking ? $booking->corporatePackage : $booking->accommodation) : null;
    $bookingJudul = $bookingUnit->judul ?? 'Akomodasi';
    $maxOrang = $bookingUnit->max_orang ?? 0;
    $bookingAkoId = isset($booking) ? ($isCorpBooking ? $booking->corporate_package_id : ($booking->accommodation_id ?? 0)) : ($id ?? 1);
    if (isset($booking) && $booking) {
        $overviewQuery = [
            'malam' => max(1, (int) ($booking->malam ?? 1)),
            'checkin' => $booking->check_in_date
                ? \Carbon\Carbon::parse($booking->check_in_date)->format('Y-m-d')
                : now()->format('Y-m-d'),
            'booking_no' => $booking->no_pesanan,
        ];
        if ($isCorpBooking) {
            $overviewQuery['is_corporate'] = 1;
            if (!empty($booking->jumlah_pax)) {
                $overviewQuery['pax'] = (int) $booking->jumlah_pax;
            }
        }
        $backToOverviewUrl = route('reservasi.overview', ['id' => $bookingAkoId]) . '?' . http_build_query($overviewQuery);
    } else {
        $backToOverviewUrl = route('reservasi.overview', ['id' => $bookingAkoId]);
    }
    $remainingSecVal = (int) ($remainingSeconds ?? 1800);
    $initH = str_pad((string) intdiv($remainingSecVal, 3600), 2, '0', STR_PAD_LEFT);
    $initM = str_pad((string) intdiv($remainingSecVal % 3600, 60), 2, '0', STR_PAD_LEFT);
    $initS = str_pad((string) ($remainingSecVal % 60), 2, '0', STR_PAD_LEFT);
    $initialCountdownText = "{$initH}:{$initM}:{$initS}";
@endphp
<style>
.pay-page{background:#F8EDD8;min-height:100vh;position:relative;overflow-x:clip;width:100%;max-width:100vw}
.pay-header{background:rgba(248,237,216,0.97);border-bottom:1px solid rgba(0,0,0,0.08);padding:0.75rem 1rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;transform:translateZ(0);will-change:transform}
@media(min-width:768px){.pay-header{padding:1rem 1.5rem}}
.pay-logo{display:flex;align-items:center;gap:0.75rem}
.pay-logo img{height:36px;object-fit:contain}
@media(min-width:768px){.pay-logo img{height:42px}}
.pay-header-title-desk{display:none;font-size:1.05rem;font-weight:800;color:#222;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:380px}
@media(min-width:768px){
    .pay-header-title-desk{display:block}
    .pay-service-title{display:none!important}
}
@media(min-width:1024px){
    .pay-header-title-desk{font-size:1.15rem;max-width:520px}
}
.pay-steps{display:flex;align-items:center;gap:0.4rem;font-size:0.8rem;font-weight:600}
@media(min-width:768px){.pay-steps{gap:0.5rem;font-size:0.85rem}}
.pay-steps .num{width:22px;height:22px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:#fff}
@media(min-width:768px){.pay-steps .num{width:24px;height:24px}}
.pay-steps .num.done{background:#3a523a}
.pay-steps .num.active{background:#3a523a}
.pay-steps .line{width:25px;height:2px;background:#3a523a}
@media(min-width:768px){.pay-steps .line{width:40px}}
.pay-service-title{text-align:center;padding:0.75rem 1rem 0.25rem}
.pay-service-title h1{font-size:1.05rem;font-weight:800;color:#222;line-height:1.35}
@media(min-width:768px){.pay-service-title h1{font-size:1.25rem}}
.pay-back{display:inline-flex;align-items:center;gap:0.5rem;font-weight:700;font-size:0.95rem;cursor:pointer;color:#2b2722;min-height:44px;margin:0.5rem 0 0.75rem;text-decoration:none}
.pay-back:focus-visible,.pay-btn:focus-visible,.pay-radio input:focus-visible,.pay-method-header input:focus-visible{outline:2px solid #2c402c;outline-offset:2px}
.pay-timer-bar{background:#3a523a;color:#fff;padding:0.65rem 1.15rem;border-radius:0.75rem;font-size:clamp(0.8rem, 2.5vw, 0.9rem);font-weight:600;margin-bottom:1.2rem;display:flex;align-items:center;justify-content:space-between;gap:0.65rem;flex-wrap:wrap}
.pay-timer-bar .timer{background:#c0392b;color:#fff;padding:0.25rem 0.65rem;border-radius:0.4rem;font-weight:700;font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono",monospace;font-size:clamp(0.82rem, 2.6vw, 0.95rem);font-variant-numeric:tabular-nums;flex-shrink:0;white-space:nowrap}
.pay-method-container{background:#FAF2E4;border-radius:1rem;border:1px solid rgba(223,212,190,0.8);margin-bottom:1rem;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.04)}
.pm-main-title{display:flex;align-items:center;gap:0.5rem;padding:1.35rem 1rem 1rem;font-size:1.05rem;font-weight:800;border-bottom:1px solid rgba(223,212,190,0.8);color:#333;white-space:nowrap;text-transform:capitalize}
@media(min-width:768px){.pm-main-title{gap:0.5rem;padding:1.65rem 1.25rem 1rem}}
.pay-method-row{border-bottom:1px solid rgba(223,212,190,0.8);transition:background 0.3s}
.pay-method-row:last-child{border-bottom:none}
.pay-method-header{display:flex;align-items:center;justify-content:space-between;padding:0 1rem;min-height:65px;cursor:pointer;font-size:0.95rem;font-weight:600;user-select:none}
.pay-method-header:hover{background:rgba(0,0,0,0.03)}
.pay-method-header .chevron{transition:transform 0.3s}
.pay-method-row.open .chevron{transform:rotate(180deg)}
.pay-method-header .radio-left{display:flex;align-items:center;gap:0.8rem;min-width:0;flex:1;padding:0.55rem 0}
.pay-method-header input[type="radio"]{accent-color:#3a523a;width:16px;height:16px;cursor:pointer;flex-shrink:0}
.pay-method-header .logos{display:flex;gap:0.5rem;align-items:center;justify-content:flex-end;flex-shrink:0;width:clamp(84px, 25vw, 114px)}
.pay-method-header .logos img{height:var(--logo-h, clamp(17px, 4vw, 22px));width:auto;max-width:100%;object-fit:contain;object-position:right center;display:block}
.pay-method-content{display:none;padding:0 1rem 1rem 1rem}
.pay-method-row.open .accordion-content{display:block}
.pay-method-row.selected .direct-content{display:block}
.pay-radio{display:flex;align-items:center;justify-content:space-between;gap:0.65rem;padding:0.7rem 0.9rem;min-height:66px;border:1px solid #dfd4be;border-radius:0.6rem;margin-bottom:0.5rem;cursor:pointer;transition:0.2s;background:#fff}
.pay-radio:hover{border-color:#3a523a;background:#f9f9f5}
.pay-radio input[type=radio]{accent-color:#3a523a;margin-right:0.2rem;flex-shrink:0}
.pay-radio .logo-wrapper{display:flex;justify-content:flex-end;align-items:center;flex-shrink:0;width:clamp(84px, 25vw, 114px)}
.pay-radio img{height:var(--logo-h, clamp(18px, 4.2vw, 22px));width:auto;max-width:100%;object-fit:contain;object-position:right center;display:block}
.method-label-col{display:flex;flex-wrap:wrap;align-items:baseline;column-gap:0.55rem;row-gap:0.12rem;flex:1;min-width:0}
.method-label-col label{font-size:clamp(0.84rem, 2.5vw, 0.92rem);font-weight:600;color:#1f2937;cursor:pointer;line-height:1.3;white-space:nowrap}
.method-subtitle{flex-basis:100%;font-size:clamp(0.7rem, 2.2vw, 0.76rem);font-weight:400;color:#554f44;line-height:1.3}
.method-limit-status{display:inline-flex;align-items:baseline;min-width:0;max-width:100%}
.method-limit-status:empty{display:none}
.method-limit-badge{display:inline;font-size:clamp(0.62rem, 2.2vw, 0.74rem);font-weight:500;color:#991b1b;background:transparent;border:none;padding:0;margin:0;line-height:1.25;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
.method-soft-note{display:inline;font-size:clamp(0.62rem, 2.1vw, 0.74rem);font-weight:500;color:#92400e;background:transparent;border:none;padding:0;margin:0;line-height:1.25;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
.pay-radio.is-disabled,.pay-method-row.is-disabled .pay-method-header{opacity:0.65;background:#f5f0e6;cursor:not-allowed;border-color:#e2d8c5}
.pay-radio.is-disabled:hover,.pay-method-row.is-disabled .pay-method-header:hover{background:#f5f0e6;border-color:#e2d8c5}
.pay-radio.is-disabled label,.pay-method-row.is-disabled .method-label-col label{cursor:not-allowed;color:#57534e}
.pay-radio.is-disabled input[type=radio],.pay-method-row.is-disabled input[type=radio]{cursor:not-allowed}
.pay-info-box{background:#fff;border:1px solid #eee;border-radius:0.75rem;padding:0.8rem 1rem;font-size:0.78rem;color:#666;margin-bottom:0.75rem}
.pay-info-box ul{margin:0.3rem 0 0 1rem;list-style:disc}
.pay-info-box ul li{margin-bottom:0.2rem}
.cc-fields{display:flex;flex-direction:column;gap:0.75rem}
.cc-fields input{width:100%;padding:0.6rem 0.8rem;border:1px solid #ddd;border-radius:0.5rem;font-size:0.85rem;outline:none;background:#fff}
.cc-fields input:focus{border-color:#3a523a}
.cc-fields .row{display:flex;gap:0.75rem}
.cc-fields .row input{flex:1}
.sidebar-card-cream{background:#FAF2E4;border-radius:1rem;border:1px solid rgba(223,212,190,0.8);padding:0.85rem 1rem;margin-bottom:1rem;box-shadow:0 2px 10px rgba(0,0,0,0.04);overflow:hidden}
@media(min-width:768px){.sidebar-card-cream{padding:1.15rem 1.25rem}}
.sidebar-card-cream h3{font-size:1.05rem;font-weight:800;display:flex;align-items:center;gap:0.5rem;margin-top:0.5rem;margin-bottom:1rem;color:#333;white-space:nowrap;text-transform:capitalize}
.sb-accom-box{display:flex;align-items:center;gap:0.75rem;background:#ffffff;border:1px solid rgba(223,212,190,0.75);padding:0.7rem 0.85rem;margin-bottom:0.65rem}
.sb-accom-icon{width:2.25rem;height:2.25rem;border-radius:0.6rem;background:#eef3ee;color:#3a523a;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.sb-accom-meta{min-width:0;flex:1}
.sb-accom-label{font-size:0.64rem;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:#78716c;line-height:1.2}
.sb-accom-title{font-size:0.92rem;font-weight:800;color:#1f2937;line-height:1.3;margin-top:2px;word-break:break-word}
/* Check-in/Check-out highlight — glass with border-radius: 0 */
.ov-checkin-highlight{background:#ffffff;border:none;border-radius:0;padding:0.75rem 0.65rem;margin-bottom:0.85rem}
@media(min-width:768px){.ov-checkin-highlight{padding:0.85rem 1rem}}
.ov-checkin-row{display:flex;justify-content:space-between;align-items:center;position:relative;gap:0.25rem}
.ov-checkin-row .ci-label{font-size:0.65rem;color:#e53e3e;font-weight:700;text-transform:uppercase;letter-spacing:0.5px}
.ov-checkin-row .ci-date{font-size:0.78rem;font-weight:700;color:#333;line-height:1.25}
@media(min-width:768px){.ov-checkin-row .ci-date{font-size:0.85rem}}
.ov-checkin-row .ci-time{font-size:0.65rem;color:#999;margin-top:2px}
.ov-checkin-row .ci-mid{text-align:center;font-size:0.75rem;color:#666;flex-shrink:0;padding:0 0.25rem}
.ov-checkin-row .ci-mid .arrow{font-size:1.1rem;color:#999;line-height:1}
.sb-bed{display:flex;align-items:center;gap:0.8rem;font-size:0.8rem;color:#444;border-bottom:1px solid rgba(223,212,190,0.8);padding-bottom:0.85rem;margin-bottom:0.85rem;font-weight:600}
.sb-bed div{display:flex;align-items:center;gap:0.4rem}
.sb-fasilitas{display:grid;grid-template-columns:1.15fr 1fr;gap:0.75rem;font-size:0.75rem;color:#444;margin-bottom:1rem}
.sb-fasilitas .col-title{font-weight:700;color:#333;margin-bottom:0.4rem}
.sb-fasilitas ul{list-style-type:disc;margin-left:1rem}
.sb-fasilitas ul li{margin-bottom:0.2rem}
.sb-guest{display:flex;align-items:center;gap:0.5rem;font-size:0.8rem;font-weight:600;color:#444;border-bottom:1px solid rgba(223,212,190,0.8);padding-bottom:1rem;margin-bottom:1rem}
.sb-identity{display:flex;justify-content:space-between;font-size:0.8rem;color:#333}
.sb-identity .title{font-size:0.75rem;color:#666;margin-bottom:0.5rem}
.sb-identity .row{display:flex;align-items:center;gap:0.5rem;font-weight:500}
.sb-identity .details{display:flex;flex-direction:column;gap:0.15rem}
.pay-bottom-cream{background:#FAF2E4;border-radius:1rem;border:1px solid rgba(223,212,190,0.8);padding:0.85rem 1rem;box-shadow:0 2px 10px rgba(0,0,0,0.04)}
@media(min-width:768px){.pay-bottom-cream{padding:1.15rem 1.25rem}}
.pay-bottom-cream .pb-top{display:flex;justify-content:space-between;align-items:center;gap:0.5rem;margin-bottom:1rem;flex-wrap:wrap}
.pay-bottom-cream .pay-with{font-size:0.78rem;color:#444;flex:1;min-width:0;line-height:1.35}
@media(min-width:768px){.pay-bottom-cream .pay-with{font-size:0.88rem}}
.pay-bottom-cream .pay-amount{font-size:clamp(1rem, 2.5vw, 1.25rem);font-weight:800;color:#c0392b;white-space:nowrap;margin-left:auto;text-align:right}
.pay-bottom-cream .pay-btn{width:100%;background:#3a523a;color:#fff;border:none;padding:0.85rem;border-radius:0.5rem;font-size:1rem;font-weight:700;cursor:pointer;transition:0.2s}
.pay-bottom-cream .pay-btn:hover{background:#2c402c}
.pay-grid-left{flex:1;min-width:0;width:100%}
.pay-sidebar{width:100%;min-width:0}
@media(min-width:768px){
    .pay-sidebar{position:sticky;top:80px;width:340px;min-width:340px;flex-shrink:0}
}
@media(min-width:1024px){
    .pay-sidebar{width:360px;min-width:360px}
}
@media(max-width:768px){
    .pay-grid{flex-direction:column!important;align-items:stretch!important;width:100%!important;gap:0!important}
    .pay-grid-left, .pay-sidebar{width:100%!important;min-width:0!important;max-width:100%!important;position:static!important}
}
</style>

<div class="pay-page">
    <img src="{{ asset('images/assets_lain/batik.png') }}" class="absolute top-16 -left-6 w-36 opacity-20 pointer-events-none rotate-6 z-0" alt="">
    <img src="{{ asset('images/assets_lain/batik.png') }}" class="absolute top-1/2 -right-8 w-40 opacity-15 pointer-events-none -rotate-12 scale-x-[-1] z-0" alt="">
    <img src="{{ asset('images/assets_lain/batik.png') }}" class="absolute bottom-8 left-10 w-32 opacity-10 pointer-events-none rotate-45 z-0" alt="">

    <div class="pay-header">
        <div class="pay-logo">
            <a href="/" class="flex items-center shrink-0">
                <img src="{{ asset('images/logo-landeuh.png') }}" alt="Logo">
            </a>
            <div class="pay-header-title-desk" id="dynJudulDesk">{{ $bookingJudul }}</div>
        </div>
        <div class="pay-steps shrink-0">
            <div style="display:flex;align-items:center;gap:0.35rem"><div class="num done">1</div> Review</div>
            <div class="line"></div>
            <div style="display:flex;align-items:center;gap:0.35rem"><div class="num active">2</div> Bayar</div>
        </div>
    </div>

    {{-- Nama Layanan Terpilih (Centered below top bar) --}}
    <div class="pay-service-title relative z-10 max-w-7xl mx-auto px-4">
        <h1><span id="dynJudul">{{ $bookingJudul }}</span></h1>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-1 relative z-10">
        <a href="{{ $backToOverviewUrl }}" id="btnBackToOverview" class="pay-back">← Kembali</a>
        <div class="pay-timer-bar"><span class="whitespace-nowrap">Selesaikan pembayaran dalam</span> <span class="timer shrink-0" id="countdownTimer">{{ $initialCountdownText }}</span></div>

        <div class="pay-grid" style="display:flex;gap:1.5rem;align-items:flex-start;width:100%">
            {{-- LEFT --}}
            <div class="pay-grid-left">
                @php
                $methodEligibility = $methodEligibility ?? [];
                $methods = [
                    ['key'=>'va','title'=>'Virtual Account','type'=>'accordion','open'=>true,'items'=>[
                        ['val'=>'Mandiri Virtual Account','logo'=>'mandiri.png', 'minH'=>19, 'maxH'=>24],
                        ['val'=>'BRI Virtual Account','logo'=>'bri.png', 'minH'=>17, 'maxH'=>21],
                        ['val'=>'BNI Virtual Account','logo'=>'bni.png', 'minH'=>16, 'maxH'=>20],
                        ['val'=>'BSI Virtual Account','logo'=>'bsi.png', 'minH'=>19, 'maxH'=>24],
                        ['val'=>'CIMB Niaga Virtual Account','logo'=>'cimb.svg', 'minH'=>18, 'maxH'=>22],
                        ['val'=>'PermataBank Virtual Account','logo'=>'permata.svg', 'minH'=>18, 'maxH'=>22],
                    ]],
                    ['key'=>'qris','title'=>'QRIS','type'=>'direct','subtitle'=>'Scan pakai e-Wallet / mbanking','logos'=>[
                        ['file'=>'qris.png', 'minH'=>17, 'maxH'=>21],
                    ]],
                    ['key'=>'gopay','title'=>'GoPay','type'=>'direct','subtitle'=>'Bayar langsung melalui aplikasi GoPay / Gojek','logos'=>[
                        ['file'=>'gopay.png', 'minH'=>17, 'maxH'=>21]
                    ]],
                ];
                @endphp

                <div class="pay-method-container">
                    <div class="pm-main-title">
                        <iconify-icon icon="lucide:wallet" class="text-lg shrink-0"></iconify-icon>
                        <span class="whitespace-nowrap">Pilih Metode Pembayaran Anda</span>
                    </div>

                    @foreach($methods as $m)
                    @if($m['type'] === 'accordion')
                    <div class="pay-method-row {{ !empty($m['open']) ? 'open' : '' }}" id="row-{{$m['key']}}">
                        <div class="pay-method-header" onclick="toggleAccordion('{{$m['key']}}')">
                            <span>{{$m['title']}}</span>
                            <svg class="chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                        <div class="pay-method-content accordion-content" id="content-{{$m['key']}}">
                            @if(!empty($m['items']))
                                @foreach($m['items'] as $item)
                                @php
                                    $elig = $methodEligibility[$item['val']] ?? ['eligible' => true, 'min_amount' => 1, 'max_amount' => null, 'soft_max_amount' => null, 'reason' => null, 'helper_note' => null];
                                    $isDisabled = empty($elig['eligible']);
                                @endphp
                                <div class="pay-radio {{ $isDisabled ? 'is-disabled' : '' }}"
                                     data-method-row="{{ $item['val'] }}"
                                     data-min-amount="{{ $elig['min_amount'] ?? 1 }}"
                                     data-max-amount="{{ $elig['max_amount'] ?? '' }}"
                                     data-soft-max-amount="{{ $elig['soft_max_amount'] ?? '' }}"
                                     aria-disabled="{{ $isDisabled ? 'true' : 'false' }}"
                                     onclick="selectPaymentOption(this)">
                                    <input type="radio"
                                           name="paymentMethod"
                                           value="{{$item['val']}}"
                                           id="radio-{{Str::slug($item['val'])}}"
                                           {{ $isDisabled ? 'disabled' : '' }}
                                           onchange="handlePaymentChange(this)">
                                    <div class="method-label-col">
                                        <label for="radio-{{Str::slug($item['val'])}}" onclick="event.stopPropagation()">{{$item['val']}}</label>
                                        <div class="method-limit-status">@if($isDisabled && !empty($elig['reason']))<span class="method-limit-badge">{{ $elig['reason'] }}</span>@elseif(!empty($elig['helper_note']))<span class="method-soft-note">{{ $elig['helper_note'] }}</span>@endif</div>
                                    </div>
                                    <div class="logo-wrapper">
                                        <img src="{{ asset('images/partner-pembayaran/'.$item['logo']) }}" onerror="this.style.display='none'" alt="{{$item['val']}}" style="--logo-h: clamp({{$item['minH']}}px, 4.2vw, {{$item['maxH']}}px);">
                                    </div>
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    @else
                    @php
                        $elig = $methodEligibility[$m['title']] ?? ['eligible' => true, 'min_amount' => 1, 'max_amount' => null, 'soft_max_amount' => null, 'reason' => null, 'helper_note' => null];
                        $isDisabled = empty($elig['eligible']);
                    @endphp
                    <div class="pay-method-row {{ $isDisabled ? 'is-disabled' : '' }}"
                         id="row-{{$m['key']}}"
                         data-method-row="{{ $m['title'] }}"
                         data-min-amount="{{ $elig['min_amount'] ?? 1 }}"
                         data-max-amount="{{ $elig['max_amount'] ?? '' }}"
                         data-soft-max-amount="{{ $elig['soft_max_amount'] ?? '' }}"
                         aria-disabled="{{ $isDisabled ? 'true' : 'false' }}">
                        <div class="pay-method-header" onclick="selectPaymentOption(this)">
                            <div class="radio-left">
                                <input type="radio"
                                       name="paymentMethod"
                                       value="{{$m['title']}}"
                                       id="radio-{{$m['key']}}"
                                       {{ $isDisabled ? 'disabled' : '' }}
                                       onchange="handlePaymentChange(this)">
                                <div class="method-label-col">
                                    <label for="radio-{{$m['key']}}" onclick="event.stopPropagation()">{{$m['title']}}</label>
                                    <div class="method-limit-status">@if($isDisabled && !empty($elig['reason']))<span class="method-limit-badge">{{ $elig['reason'] }}</span>@elseif(!empty($elig['helper_note']))<span class="method-soft-note">{{ $elig['helper_note'] }}</span>@endif</div>
                                    @if(!($isDisabled && !empty($elig['reason'])) && !empty($m['subtitle']))
                                        <span class="method-subtitle">{{ $m['subtitle'] }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="logos" id="logos-{{$m['key']}}">
                                @if(!empty($m['logos']))
                                    @foreach($m['logos'] as $logo)
                                        <img src="{{ asset('images/partner-pembayaran/'.$logo['file']) }}" onerror="this.style.display='none'" alt="{{$m['title']}}" style="--logo-h: clamp({{$logo['minH']}}px, 4vw, {{$logo['maxH']}}px);">
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="pay-sidebar">
                <div class="sidebar-card-cream">
                    <h3>
                        <iconify-icon icon="lucide:clipboard-list" class="text-lg shrink-0"></iconify-icon> <span class="whitespace-nowrap">Rincian Reservasi</span>
                    </h3>

                    {{-- Akomodasi yang Dipesan --}}
                    <div class="sb-accom-box">
                        <div class="sb-accom-icon">
                            <iconify-icon icon="{{ $isCorpBooking ? 'lucide:briefcase' : 'lucide:home' }}" class="text-lg"></iconify-icon>
                        </div>
                        <div class="sb-accom-meta">
                            <div class="sb-accom-label">{{ $isCorpBooking ? 'Paket Corporate' : 'Akomodasi Dipilih' }}</div>
                            <div class="sb-accom-title" id="dynSidebarJudul">{{ $bookingJudul }}</div>
                        </div>
                    </div>
                    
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
                    
                    <div class="sb-bed">
                        <div id="dynBed"><iconify-icon icon="lucide:bed-double" class="text-lg"></iconify-icon> Queen Bed (140×200)</div>
                    </div>
                    
                    <div class="sb-fasilitas">
                        <div>
                            <div class="col-title">Fasilitas Kamar:</div>
                            <ul id="dynFasilitas1">
                                <li>TV kabel</li>
                                <li>Meja</li>
                            </ul>
                        </div>
                        <div>
                            <div class="col-title">Makanan & Minuman:</div>
                            <ul id="dynMakanan">
                                <li>Fasilitas Membuat Kopi/Teh</li>
                                <li>Air Minum Gratis</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="sb-guest">
                        <iconify-icon icon="lucide:user" class="text-lg"></iconify-icon> <span id="dynGuestInfo">4 Dewasa + 1 Anak (di atas 5 tahun) + 2 Dewasa (di atas 17 tahun)</span>
                    </div>
                    
                    <div class="sb-identity">
                        <div>
                            <div class="title">Identitas Pemesan:</div>
                            <div class="row">
                                <iconify-icon icon="lucide:user-check" class="text-base mt-1"></iconify-icon>
                                <div class="details">
                                    <div id="dynNama">Ari Rahman</div>
                                    <div id="dynHp">081512345678</div>
                                    <div id="dynEmail">arirahman@gmail.com</div>
                                </div>
                            </div>
                        </div>
                        <div style="text-align:right">
                            <div class="title">Nama Tamu:</div>
                            <div class="row" style="justify-content:flex-end;align-items:center;gap:0.4rem">
                                <div class="details">
                                    <div id="dynTamu">M. Akbar R.</div>
                                </div>
                                <iconify-icon icon="lucide:book-user" class="text-base shrink-0 text-gray-700"></iconify-icon>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="pay-bottom-cream">
                    <div class="pb-top">
                        <div class="pay-with">Bayar dengan <strong id="selectedMethod">metode?</strong></div>
                        <div class="pay-amount" id="dynTotalHarga">IDR 1.475.000</div>
                    </div>
                    <button class="pay-btn" onclick="processPayment()">Bayar</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Waktu Habis --}}
<div id="timeoutModal" class="fixed inset-0 z-50 flex items-center justify-center hidden" style="opacity: 0; transition: opacity 0.3s ease;">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
    <div class="bg-white rounded-2xl shadow-xl w-[90%] max-w-sm overflow-hidden z-10 transform scale-95 transition-transform duration-300" id="timeoutBox">
        <div class="p-6 text-center">
            <div class="flex items-center justify-center mx-auto mb-4 text-red-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Waktu Habis!</h3>
            <p class="text-sm text-gray-500 mb-6">Waktu pembayaran Anda telah habis. Pesanan otomatis dibatalkan.</p>
            <button onclick="window.location.href='/pesanan'" class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded-xl transition">
                Kembali ke Pesanan
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
<script src="{{ asset('js/akomodasi-data.js') }}"></script>
<script type="text/javascript" src="{{ $snapScriptUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
@if($midtransIsProd && !empty($midtransClientKey))
<script id="midtrans-script" type="text/javascript" src="{{ $threeDsScriptUrl }}" data-environment="production" data-client-key="{{ $midtransClientKey }}"></script>
@endif
<script>
function toggleAccordion(key) {
    const row = document.getElementById('row-' + key);
    row.classList.toggle('open');
}

function selectPaymentOption(container) {
    if (!container) return;
    const radio = container.querySelector('input[name="paymentMethod"]');
    if (!radio || radio.disabled) return;
    radio.click();
}

function handlePaymentChange(radio) {
    if (!radio || radio.disabled) {
        if (radio) radio.checked = false;
        return;
    }

    // Update teks kanan
    document.getElementById('selectedMethod').textContent = radio.value;

    // Hapus status selected dari semua row direct
    document.querySelectorAll('.pay-method-row').forEach(el => {
        el.classList.remove('selected');
    });

    // Jika yang diklik adalah input radio utama (direct method)
    const row = radio.closest('.pay-method-row');
    if(row) {
        row.classList.add('selected');
    }
}

let isSubmittingPayment = false;

function processPayment() {
    if (isSubmittingPayment) return;

    const selected = document.querySelector('input[name="paymentMethod"]:checked');
    if(!selected) {
        alert('Pilih metode pembayaran terlebih dahulu!');
        return;
    }
    if (selected.disabled) {
        selected.checked = false;
        alert('Metode pembayaran yang dipilih tidak tersedia untuk nominal pesanan ini. Silakan pilih metode lain.');
        return;
    }
    const method = selected.value;
    
    // Simpan ID akomodasi untuk memuat data di halaman berikutnya
    const urlParts = window.location.pathname.split('/');
    const akoId = parseInt(urlParts[urlParts.length - 1]) || 1;
    sessionStorage.setItem('res_akoId', akoId);

    const serverBookingNo = @json($booking->no_pesanan ?? '');
    const urlBookingNo = new URLSearchParams(window.location.search).get('booking_no') || '';
    const bookingNo = serverBookingNo || urlBookingNo || sessionStorage.getItem('res_booking_no') || '';
    if (!bookingNo) {
        alert('Nomor pesanan tidak ditemukan. Silakan ulangi proses reservasi.');
        window.location.href = '/pesanan';
        return;
    }
    sessionStorage.setItem('res_booking_no', bookingNo);

    isSubmittingPayment = true;
    const btn = document.querySelector('.pay-btn');
    const originalText = 'Bayar';
    btn.innerHTML = 'Memproses...';
    btn.disabled = true;
    btn.style.opacity = '0.7';

    function resetBtn() {
        isSubmittingPayment = false;
        btn.innerHTML = originalText;
        btn.disabled = false;
        btn.style.opacity = '1';
    }

    const methodClean = (method || '').trim();
    const methodLower = methodClean.toLowerCase();
    const isVa = methodLower.includes('virtual account') || methodLower.includes('va') || methodLower.includes('bri') || methodLower.includes('bni') || methodLower.includes('mandiri') || methodLower.includes('bsi') || methodLower.includes('cimb') || methodLower.includes('permata');
    const isMinimarket = methodLower.includes('alfamart') || methodLower.includes('indomaret') || methodLower.includes('minimarket') || methodLower.includes('alfamidi');
    const isWallet = methodLower.includes('dana') || methodLower.includes('gopay') || methodLower.includes('ovo') || methodLower.includes('shopeepay') || methodLower.includes('wallet') || methodLower.includes('e-wallet');
    const isCc = methodLower.includes('kartu') || methodLower.includes('credit') || methodLower.includes('debit');

    sessionStorage.setItem('res_payment_method', methodClean);
    if (isVa) sessionStorage.setItem('res_va', methodClean);
    if (isMinimarket) sessionStorage.setItem('res_market', methodClean);
    if (isWallet) sessionStorage.setItem('res_wallet', methodClean);

    const isProductionMode = @json($midtransIsProd);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

    function verifyMidtransAndRedirect(bNo, mClean, fallbackStatus) {
        fetch('/reservasi/check-payment-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                no_pesanan: bNo,
                metode_pembayaran: mClean
            })
        })
        .then(r => r.json())
        .then(res => {
            const finalStatus = res.status || fallbackStatus || 'pending';
            window.location.href = `/reservasi/konfirmasi?booking_no=${encodeURIComponent(bNo)}&status=${encodeURIComponent(finalStatus)}`;
        })
        .catch(() => {
            window.location.href = `/reservasi/konfirmasi?booking_no=${encodeURIComponent(bNo)}&status=${encodeURIComponent(fallbackStatus || 'pending')}`;
        });
    }

    function openSnapCheckout(data, fallbackClientKey) {
        const isProd = (data.environment === 'production');
        const targetScriptSrc = isProd ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
        const clientKey = data.client_key || fallbackClientKey;

        function launchModal() {
            try {
                window.snap.pay(data.snap_token, {
                    onSuccess: function(result) {
                        resetBtn();
                        if (isProd) {
                            verifyMidtransAndRedirect(bookingNo, methodClean, 'success');
                        } else {
                            updateBookingStatus(bookingNo, 'success', methodClean, result);
                        }
                    },
                    onPending: function(result) {
                        resetBtn();
                        if (isProd) {
                            verifyMidtransAndRedirect(bookingNo, methodClean, 'pending');
                        } else {
                            updateBookingStatus(bookingNo, 'pending', methodClean, result);
                        }
                    },
                    onError: function(result) {
                        resetBtn();
                        if (isProd) {
                            verifyMidtransAndRedirect(bookingNo, methodClean, 'failed');
                        } else {
                            updateBookingStatus(bookingNo, 'failed', methodClean, result);
                        }
                    },
                    onClose: function() {
                        resetBtn();
                        if (confirm('Anda menutup jendela pembayaran sebelum menyelesaikannya.\n\nPesanan Anda (No. ' + bookingNo + ') tetap tersimpan di tab "Belum Dibayar".\n\nApakah Anda ingin melihat pesanan Anda di menu "Pesanan Saya"?')) {
                            window.location.href = '/pesanan';
                        }
                    }
                });
            } catch (snapErr) {
                resetBtn();
                alert('Gagal membuka jendela pembayaran Midtrans Snap: ' + (snapErr.message || 'Pastikan browser mengizinkan popup.'));
            }
        }

        const existingScript = document.querySelector('script[src*="midtrans.com/snap/snap.js"]');
        const scriptMatches = existingScript && existingScript.src.includes(isProd ? 'app.midtrans.com' : 'app.sandbox.midtrans.com');

        if (window.snap && scriptMatches) {
            launchModal();
            return;
        }

        if (existingScript) existingScript.remove();
        delete window.snap;

        const newScript = document.createElement('script');
        newScript.src = targetScriptSrc;
        if (clientKey) newScript.setAttribute('data-client-key', clientKey);
        newScript.onload = launchModal;
        newScript.onerror = function() {
            resetBtn();
            alert('Gagal memuat script Midtrans Snap (' + targetScriptSrc + '). Periksa koneksi internet Anda.');
        };
        document.head.appendChild(newScript);
    }

    function isMobilePaymentClient() {
        const mobileUa = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent || '');
        const coarsePointer = typeof window.matchMedia === 'function' && window.matchMedia('(pointer: coarse)').matches && window.innerWidth <= 900;
        return mobileUa || coarsePointer || window.innerWidth <= 767;
    }

    function submitMidtransCharge(cardTokenId) {
        const bodyPayload = {
            no_pesanan: bookingNo,
            metode_pembayaran: methodClean
        };
        if (cardTokenId) {
            bodyPayload.card_token_id = cardTokenId;
        }

        fetch('/reservasi/get-snap-token', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(bodyPayload)
        })
        .then(async res => {
            const data = await res.json().catch(() => ({}));
            if (!res.ok && !data.message) {
                throw new Error('HTTP ' + res.status);
            }
            return data;
        })
        .then(data => {
            const isGoPaySelected = (data.payment_data && data.payment_data.method_key === 'gopay') || methodLower === 'gopay';
            if (isGoPaySelected && isMobilePaymentClient()) {
                if (data.payment_data && data.payment_data.deeplink_url) {
                    window.location.href = data.payment_data.deeplink_url;
                    return;
                }
                if (data.mode === 'snap' && data.redirect_url) {
                    const sep = data.redirect_url.includes('?') ? '&' : '?';
                    window.location.href = data.redirect_url + sep + 'gopayMode=deeplink';
                    return;
                }
            }

            if (data.custom_redirect) {
                window.location.href = data.custom_redirect;
                return;
            }

            if (data.success && data.mode === 'cc_3ds' && data.redirect_url) {
                if (window.MidtransNew3ds && typeof window.MidtransNew3ds.authenticate === 'function') {
                    window.MidtransNew3ds.authenticate(data.redirect_url, {
                        onSuccess: function() {
                            verifyMidtransAndRedirect(bookingNo, methodClean, 'success');
                        },
                        onPending: function() {
                            verifyMidtransAndRedirect(bookingNo, methodClean, 'pending');
                        },
                        onFailure: function(res3ds) {
                            resetBtn();
                            alert((res3ds && res3ds.status_message) || 'Autentikasi 3D Secure gagal. Silakan coba lagi.');
                        }
                    });
                } else {
                    window.location.href = data.redirect_url;
                }
                return;
            }

            if (data.success && data.mode === 'cc_3ds') {
                verifyMidtransAndRedirect(bookingNo, methodClean, 'success');
                return;
            }

            if (data.success && data.snap_token) {
                openSnapCheckout(data, @json($midtransClientKey));
                return;
            }

            resetBtn();
            alert(data.message || 'Gagal menghubungkan metode pembayaran ke Midtrans.');
        })
        .catch(err => {
            resetBtn();
            alert('Terjadi kesalahan saat menghubungi server pembayaran: ' + (err.message || 'Silakan coba lagi.'));
        });
    }

    if (isProductionMode && isCc) {
        const rawNumber = (document.getElementById('ccNumber')?.value || '').replace(/\D+/g, '');
        const rawExp = (document.getElementById('ccExp')?.value || '').trim();
        const rawCvv = (document.getElementById('ccCvv')?.value || '').replace(/\D+/g, '');

        if (rawNumber || rawExp || rawCvv) {
            const expParts = rawExp.split('/').map(p => p.trim());
            const expMonth = (expParts[0] || '').padStart(2, '0');
            let expYear = expParts[1] || '';
            if (expYear.length === 2) expYear = '20' + expYear;

            if (rawNumber.length < 13 || expMonth.length !== 2 || expYear.length !== 4 || rawCvv.length < 3) {
                resetBtn();
                alert('Pastikan nomor kartu (minimal 13 digit), masa berlaku (MM/YY), dan CVV terisi dengan benar.');
                return;
            }

            if (!window.MidtransNew3ds || typeof window.MidtransNew3ds.getCardToken !== 'function') {
                // Fallback safely ke Midtrans Snap apabila script 3DS gagal dimuat oleh browser
                submitMidtransCharge(null);
                return;
            }

            window.MidtransNew3ds.getCardToken({
                card_number: rawNumber,
                card_exp_month: expMonth,
                card_exp_year: expYear,
                card_cvv: rawCvv
            }, {
                onSuccess: function(response) {
                    if (response && response.token_id) {
                        submitMidtransCharge(response.token_id);
                    } else {
                        resetBtn();
                        alert('Gagal memvalidasi token kartu dengan Midtrans.');
                    }
                },
                onFailure: function(response) {
                    resetBtn();
                    const errMsg = (response && response.status_message) || 'Data kartu kredit/debit ditolak oleh Midtrans.';
                    alert(errMsg);
                }
            });
            return;
        }
    }

    submitMidtransCharge(null);
}

// Fungsi untuk update status ke backend ketika Midtrans selesai
function updateBookingStatus(bookingNo, status, method, result) {
    // Tampilkan loading overlay
    let overlay = document.createElement('div');
    overlay.id = 'paymentProcessingOverlay';
    overlay.style.position = 'fixed';
    overlay.style.top = '0';
    overlay.style.left = '0';
    overlay.style.width = '100vw';
    overlay.style.height = '100vh';
    overlay.style.backgroundColor = 'rgba(255, 255, 255, 0.9)';
    overlay.style.zIndex = '99999';
    overlay.style.display = 'flex';
    overlay.style.flexDirection = 'column';
    overlay.style.justifyContent = 'center';
    overlay.style.alignItems = 'center';
    overlay.innerHTML = `
        <iconify-icon icon="lucide:loader-2" class="animate-spin text-green-700" style="font-size: 3rem; margin-bottom: 1rem;"></iconify-icon>
        <h2 class="text-xl font-bold text-gray-800">Memverifikasi Pembayaran...</h2>
        <p class="text-gray-500 mt-2 text-center px-4">Mohon tunggu sebentar, kami sedang memproses pesanan Anda dan mengirimkan E-Invoice.</p>
    `;
    document.body.appendChild(overlay);

    fetch('/reservasi/update-status', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            no_pesanan: bookingNo,
            status: status,
            metode_pembayaran: method
        })
    }).then(res => res.json()).then(data => {
        window.location.href = `/reservasi/konfirmasi?booking_no=${bookingNo}&status=${status}`;
    }).catch(err => {
        window.location.href = `/reservasi/konfirmasi?booking_no=${bookingNo}&status=${status}`;
    });
}
// Countdown timer & Booking Hydration (30 menit konsisten dengan AppServiceProvider & Midtrans)
(function(){
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (ch) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[ch];
        });
    }

    let dbSidebarUnit = null;
    const hasServerBooking = @json(isset($booking));
    const serverRemainingSeconds = @json($remainingSecVal);

    @if(isset($booking))
        @php
            $days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            $mNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            
            $ci = \Carbon\Carbon::parse($booking->check_in_date);
            $ciDay = $days[$ci->dayOfWeek] ?? 'Minggu';
            $ciMonth = $mNames[$ci->month - 1] ?? 'Januari';
            $ciStr = "{$ciDay}, {$ci->day} {$ciMonth} {$ci->year}";
            
            $co = \Carbon\Carbon::parse($booking->check_out_date);
            $coDay = $days[$co->dayOfWeek] ?? 'Senin';
            $coMonth = $mNames[$co->month - 1] ?? 'Januari';
            $coStr = "{$coDay}, {$co->day} {$coMonth} {$co->year}";
            
            $formattedTotal = 'IDR ' . number_format($booking->total, 0, ',', '.');
            $unitFasilitas = $bookingUnit && is_array($bookingUnit->fasilitas ?? null) ? $bookingUnit->fasilitas : [];
            $unitMakanan = $bookingUnit && is_array($bookingUnit->makanan ?? null) ? $bookingUnit->makanan : [];
        @endphp
        sessionStorage.setItem('res_booking_no', @json($booking->no_pesanan));
        sessionStorage.setItem('res_judul', @json($bookingJudul));
        sessionStorage.setItem('res_nama', @json($booking->pemesan_nama));
        sessionStorage.setItem('res_hp', @json($booking->pemesan_telp));
        sessionStorage.setItem('res_email', @json($booking->pemesan_email));
        sessionStorage.setItem('res_tamu', @json($booking->nama_tamu));
        sessionStorage.setItem('res_guest', @json($maxOrang . ' Dewasa'));
        sessionStorage.setItem('res_malam', @json((string) $booking->malam));
        sessionStorage.setItem('res_akoId', @json((string) $bookingAkoId));
        sessionStorage.setItem('res_is_corporate', @json($isCorpBooking ? '1' : '0'));
        sessionStorage.setItem('res_checkin', @json($ciStr));
        sessionStorage.setItem('res_checkout', @json($coStr));
        sessionStorage.setItem('res_total', @json($formattedTotal));
        sessionStorage.setItem('res_created_at', @json($booking->created_at->toIso8601String()));

        @if($bookingUnit)
        dbSidebarUnit = {
            isCorporate: @json($isCorpBooking),
            kasur: @json($bookingUnit->kasur ?? ''),
            merokok: @json((bool) ($bookingUnit->merokok ?? false)),
            fasilitas: @json($unitFasilitas),
            makanan: @json($unitMakanan)
        };
        @endif

        @if($isCorpBooking && $booking->corporatePackage)
        sessionStorage.setItem('res_corp_judul', @json($booking->corporatePackage->judul ?? ''));
        sessionStorage.setItem('res_corp_fasilitas', JSON.stringify(@json($unitFasilitas)));
        sessionStorage.setItem('res_corp_makanan', JSON.stringify(@json($unitMakanan)));
        @endif
    @endif

    let expireTime = 0;
    if (hasServerBooking) {
        expireTime = Date.now() + (Math.max(0, serverRemainingSeconds) * 1000);
    } else {
        const createdAtStr = sessionStorage.getItem('res_created_at');
        if (createdAtStr) {
            const createdTime = new Date(createdAtStr).getTime();
            if (!isNaN(createdTime)) {
                expireTime = createdTime + 30 * 60 * 1000;
            }
        }
    }

    const el = document.getElementById('countdownTimer');
    let expiryTriggered = false;

    function showExpiredModal() {
        const modal = document.getElementById('timeoutModal');
        const box = document.getElementById('timeoutBox');
        modal.classList.remove('hidden');
        void modal.offsetWidth;
        modal.style.opacity = '1';
        box.classList.remove('scale-95');
        box.classList.add('scale-100');
    }

    function updateTimer() {
        const now = Date.now();
        const seconds = expireTime > 0
            ? Math.max(0, Math.floor((expireTime - now) / 1000))
            : 30 * 60;

        if (seconds <= 0 && expireTime > 0) {
            el.textContent = '00:00:00';
            if (!expiryTriggered) {
                expiryTriggered = true;
                const bookingNo = sessionStorage.getItem('res_booking_no');
                if (bookingNo) {
                    fetch('/reservasi/update-status', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            no_pesanan: bookingNo,
                            status: 'failed'
                        })
                    }).finally(showExpiredModal);
                } else {
                    showExpiredModal();
                }
            }
            return true;
        }

        const h = String(Math.floor(seconds / 3600)).padStart(2, '0');
        const m = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        const s = String(seconds % 60).padStart(2, '0');
        el.textContent = `${h}:${m}:${s}`;
        return false;
    }

    if (!updateTimer()) {
        const interval = setInterval(() => {
            if (updateTimer()) {
                clearInterval(interval);
            }
        }, 1000);
    }

    const isCorporate = dbSidebarUnit
        ? dbSidebarUnit.isCorporate
        : (sessionStorage.getItem('res_is_corporate') === '1');

    if (isCorporate) {
        const bedEl = document.getElementById('dynBed');
        if (bedEl && bedEl.closest('.sb-bed')) {
            bedEl.closest('.sb-bed').style.display = 'none';
        }
        const corpFasilitas = dbSidebarUnit ? dbSidebarUnit.fasilitas : JSON.parse(sessionStorage.getItem('res_corp_fasilitas') || '[]');
        const corpMakanan = dbSidebarUnit ? dbSidebarUnit.makanan : JSON.parse(sessionStorage.getItem('res_corp_makanan') || '[]');

        const elFas1 = document.getElementById('dynFasilitas1');
        if (elFas1) elFas1.innerHTML = corpFasilitas.map(f => `<li>${escapeHtml(f)}</li>`).join('');
        const elFas2 = document.getElementById('dynFasilitas2');
        if (elFas2) elFas2.innerHTML = '';
        document.getElementById('dynMakanan').innerHTML = corpMakanan.map(m => `<li>${escapeHtml(m)}</li>`).join('');
    } else if (dbSidebarUnit) {
        document.getElementById('dynBed').innerHTML = dbSidebarUnit.kasur
            ? `<iconify-icon icon="lucide:bed-double" class="text-lg"></iconify-icon> ${escapeHtml(dbSidebarUnit.kasur)}`
            : '';
        const smokingEl = document.getElementById('dynSmoking');
        if (smokingEl) {
            smokingEl.innerHTML = `<iconify-icon icon="${dbSidebarUnit.merokok ? 'lucide:cigarette' : 'lucide:cigarette-off'}" class="text-lg"></iconify-icon> ${dbSidebarUnit.merokok ? 'Boleh merokok di kamar' : 'Dilarang merokok'}`;
        }
        const elFas1 = document.getElementById('dynFasilitas1');
        if (elFas1) elFas1.innerHTML = dbSidebarUnit.fasilitas.map(f => `<li>${escapeHtml(f)}</li>`).join('');
        const elFas2 = document.getElementById('dynFasilitas2');
        if (elFas2) elFas2.innerHTML = '';
        document.getElementById('dynMakanan').innerHTML = dbSidebarUnit.makanan.map(m => `<li>${escapeHtml(m)}</li>`).join('');
    } else {
        const urlParts = window.location.pathname.split('/');
        const akoId = parseInt(urlParts[urlParts.length - 1], 10) || 1;
        const akoItem = (typeof AKOMODASI_DATA !== 'undefined')
            ? (AKOMODASI_DATA.find(d => d.id === akoId) || AKOMODASI_DATA[0])
            : null;
        if (akoItem) {
            document.getElementById('dynBed').innerHTML = `<iconify-icon icon="lucide:bed-double" class="text-lg"></iconify-icon> ${escapeHtml(akoItem.kasur)}`;
            const smokingEl = document.getElementById('dynSmoking');
            if (smokingEl) {
                smokingEl.innerHTML = `<iconify-icon icon="${akoItem.merokok ? 'lucide:cigarette' : 'lucide:cigarette-off'}" class="text-lg"></iconify-icon> ${akoItem.merokok ? 'Boleh merokok di kamar' : 'Dilarang merokok'}`;
            }
            const elFas1 = document.getElementById('dynFasilitas1');
            if (elFas1) elFas1.innerHTML = akoItem.fasilitas.map(f => `<li>${escapeHtml(f)}</li>`).join('');
            const elFas2 = document.getElementById('dynFasilitas2');
            if (elFas2) elFas2.innerHTML = '';
            document.getElementById('dynMakanan').innerHTML = akoItem.makanan.map(m => `<li>${escapeHtml(m)}</li>`).join('');
        }
    }
    
    // Load dynamic user data from sessionStorage
    const dJudul = sessionStorage.getItem('res_judul');
    const dNama = sessionStorage.getItem('res_nama');
    const dHp = sessionStorage.getItem('res_hp');
    const dEmail = sessionStorage.getItem('res_email');
    const dTamu = sessionStorage.getItem('res_tamu');
    const dGuest = sessionStorage.getItem('res_guest');
    const dTotal = sessionStorage.getItem('res_total');
    const dMalam = sessionStorage.getItem('res_malam');
    const dCheckin = sessionStorage.getItem('res_checkin');
    const dCheckout = sessionStorage.getItem('res_checkout');
    
    if(dJudul) {
        if (document.getElementById('dynJudul')) document.getElementById('dynJudul').textContent = dJudul;
        if (document.getElementById('dynJudulDesk')) document.getElementById('dynJudulDesk').textContent = dJudul;
        if (document.getElementById('dynSidebarJudul')) document.getElementById('dynSidebarJudul').textContent = dJudul;
    }
    if(dNama) document.getElementById('dynNama').textContent = dNama;
    if(dHp) document.getElementById('dynHp').textContent = dHp;
    if(dEmail) document.getElementById('dynEmail').textContent = dEmail;
    if(dTamu) document.getElementById('dynTamu').textContent = dTamu;
    if(dGuest) document.getElementById('dynGuestInfo').textContent = dGuest;
    if(dTotal) document.getElementById('dynTotalHarga').textContent = dTotal;
    const elMalam = document.getElementById('malamText') || document.getElementById('dynMalam');
    if(elMalam && dMalam) elMalam.textContent = `${dMalam} malam`;
    if(dCheckin) document.getElementById('dynCheckin').textContent = dCheckin;
    if(dCheckout) document.getElementById('dynCheckout').textContent = dCheckout;

    if (!hasServerBooking) {
        const backLink = document.getElementById('btnBackToOverview');
        const ssAkoId = sessionStorage.getItem('res_akoId');
        const ssBookingNo = sessionStorage.getItem('res_booking_no');
        const ssMalam = sessionStorage.getItem('res_malam') || '1';
        const ssCheckinIso = sessionStorage.getItem('res_checkin_iso');
        const ssIsCorp = sessionStorage.getItem('res_is_corporate') === '1';
        if (backLink && ssAkoId) {
            const q = new URLSearchParams({ malam: ssMalam });
            if (ssCheckinIso) q.set('checkin', ssCheckinIso);
            if (ssBookingNo) q.set('booking_no', ssBookingNo);
            if (ssIsCorp) q.set('is_corporate', '1');
            backLink.href = `/reservasi/overview/${encodeURIComponent(ssAkoId)}?${q.toString()}`;
        }

        const fallbackTotal = parseInt(String(dTotal || '').replace(/\D+/g, ''), 10) || 0;
        if (fallbackTotal > 0) {
            document.querySelectorAll('[data-method-row]').forEach(container => {
                const minAmt = parseInt(container.getAttribute('data-min-amount') || '1', 10) || 1;
                const maxRaw = container.getAttribute('data-max-amount');
                const maxAmt = maxRaw !== null && maxRaw !== '' ? parseInt(maxRaw, 10) : null;
                const softRaw = container.getAttribute('data-soft-max-amount');
                const softAmt = softRaw !== null && softRaw !== '' ? parseInt(softRaw, 10) : null;
                const radio = container.querySelector('input[name="paymentMethod"]');
                const statusSlot = container.querySelector('.method-limit-status');
                let reason = '';
                let note = '';

                if (fallbackTotal < minAmt) {
                    reason = `Minimal transaksi IDR ${minAmt.toLocaleString('id-ID')}`;
                } else if (maxAmt !== null && fallbackTotal > maxAmt) {
                    reason = `Maksimal transaksi IDR ${maxAmt.toLocaleString('id-ID')}`;
                } else if (softAmt !== null && fallbackTotal > softAmt) {
                    note = `Maks. IDR ${softAmt.toLocaleString('id-ID')} (non-GoPay Plus)`;
                }

                const disabled = reason !== '';
                container.classList.toggle('is-disabled', disabled);
                container.setAttribute('aria-disabled', disabled ? 'true' : 'false');
                const sub = container.querySelector('.method-subtitle');
                if (sub) sub.style.display = disabled ? 'none' : '';
                if (radio) {
                    radio.disabled = disabled;
                    if (disabled && radio.checked) radio.checked = false;
                }
                if (statusSlot) {
                    statusSlot.innerHTML = disabled
                        ? `<span class="method-limit-badge">${escapeHtml(reason)}</span>`
                        : (note ? `<span class="method-soft-note">${escapeHtml(note)}</span>` : '');
                }
            });
        }
    }

})();
</script>
@endpush
@endsection
