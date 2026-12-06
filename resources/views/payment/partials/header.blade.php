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

<img src="{{ asset('images/assets_lain/batik.png') }}" class="absolute top-16 -left-6 w-36 opacity-20 pointer-events-none rotate-6 z-0" alt="">
<img src="{{ asset('images/assets_lain/batik.png') }}" class="absolute top-1/2 -right-8 w-40 opacity-15 pointer-events-none -rotate-12 scale-x-[-1] z-0" alt="">
<img src="{{ asset('images/assets_lain/batik.png') }}" class="absolute bottom-8 left-10 w-32 opacity-10 pointer-events-none rotate-45 z-0" alt="">

<div class="pay-header">
    <div class="pay-logo">
        <a href="/" class="flex items-center shrink-0">
            <img src="{{ asset('images/logo-landeuh.png') }}" alt="Logo">
        </a>
        <div class="divider"></div>
        <h2 id="headerAkoJudul">{{ $headerJudul }}</h2>
    </div>
    <div class="pay-steps">
        <div style="display:flex;align-items:center;gap:0.35rem"><div class="num done">1</div> Review</div>
        <div class="line"></div>
        <div style="display:flex;align-items:center;gap:0.35rem"><div class="num active">2</div> Bayar</div>
    </div>
</div>
