@php
    $unitHeader = isset($booking) ? ($booking->corporatePackage ?? $booking->accommodation) : null;
    $headerJudul = $unitHeader ? $unitHeader->judul : 'Landeuh Village Riverside';
    if (isset($booking) && $booking->corporatePackage && !empty($booking->jumlah_pax)) {
        $headerJudul .= ' (' . $booking->jumlah_pax . ' pax)';
    }

    if (!isset($backUrl)) {
        $backUrl = '/pesanan';
        if (isset($booking)) {
            $isCorpBack = !is_null($booking->corporate_package_id);
            $targetBackId = $isCorpBack ? $booking->corporate_package_id : ($booking->accommodation_id ?? 1);
            $backUrl = '/reservasi/metode-pembayaran/' . $targetBackId . '?booking_no=' . urlencode($booking->no_pesanan) . ($isCorpBack ? '&is_corporate=1' : '');
        }
    }
@endphp

<x-batik-ornaments />

<div class="pay-header">
    <div class="pay-logo">
        <a href="/" class="flex items-center shrink-0">
            <img src="{{ asset('images/logo-landeuh.png') }}" alt="Logo">
        </a>
        <div class="pay-header-title-desk" id="headerAkoJudul">{{ $headerJudul }}</div>
    </div>
    <div class="pay-steps shrink-0">
        <div style="display:flex;align-items:center;gap:0.35rem"><div class="num done">1</div> Review</div>
        <div class="line"></div>
        <div style="display:flex;align-items:center;gap:0.35rem"><div class="num active">2</div> Bayar</div>
    </div>
</div>

{{-- Nama Layanan Terpilih (Centered below top bar on mobile) --}}
<div class="pay-service-title relative z-10 max-w-7xl mx-auto px-4">
    <h1>{{ $headerJudul }}</h1>
</div>
