@extends('layouts.booking')
@section('title', 'Pembayaran E-Wallet - Landeuh Village Riverside')
@section('content')
@include('payment.partials.styles')

@php
    $walletRaw = strtolower((string) ($paymentData['method_key'] ?? $booking->metode_pembayaran ?? request('wallet') ?? 'gopay'));
    if (str_contains($walletRaw, 'shopee')) {
        $walletKey = 'shopeepay';
    } elseif (str_contains($walletRaw, 'dana')) {
        $walletKey = 'dana';
    } elseif (str_contains($walletRaw, 'ovo')) {
        $walletKey = 'ovo';
    } else {
        $walletKey = 'gopay';
    }

    $walletMetaMap = [
        'gopay' => [
            'name' => 'GoPay',
            'logo' => 'gopay.webp',
            'hClass' => 'pay-logo-h24',
            'steps' => [
                'Buka aplikasi <strong>Gojek</strong> atau <strong>GoPay</strong> di smartphone Anda.',
                'Klik tombol <strong>Buka Aplikasi GoPay</strong> (jika menggunakan HP) atau pindai QR Code di atas.',
                'Periksa nominal pembayaran sebesar total tagihan Anda lalu konfirmasi dengan PIN GoPay.',
                'Setelah pembayaran berhasil, klik tombol "Cek Status Pembayaran" di bawah.',
            ],
        ],
        'shopeepay' => [
            'name' => 'ShopeePay',
            'logo' => 'shopeepay.webp',
            'hClass' => 'pay-logo-h34',
            'steps' => [
                'Buka aplikasi <strong>Shopee</strong> atau <strong>ShopeePay</strong> di smartphone Anda.',
                'Klik tombol <strong>Buka Aplikasi ShopeePay</strong> (di HP) atau pindai QR Code di atas.',
                'Pastikan nominal tagihan sesuai lalu selesaikan pembayaran menggunakan PIN ShopeePay Anda.',
                'Setelah pembayaran berhasil, klik tombol "Cek Status Pembayaran" di bawah.',
            ],
        ],
        'dana' => [
            'name' => 'DANA',
            'logo' => 'dana.webp',
            'hClass' => 'pay-logo-h32',
            'steps' => [
                'Klik tombol pembayaran <strong>DANA</strong> di atas untuk membuka halaman otorisasi resmi Midtrans / aplikasi DANA.',
                'Periksa nominal pembayaran yang tertera dan pastikan sudah sesuai.',
                'Masukkan PIN DANA Anda untuk mengonfirmasi transaksi.',
                'Setelah pembayaran berhasil, klik tombol "Cek Status Pembayaran" di bawah.',
            ],
        ],
        'ovo' => [
            'name' => 'OVO',
            'logo' => 'ovo.webp',
            'hClass' => 'pay-logo-h24',
            'steps' => [
                'Klik tombol pembayaran <strong>OVO</strong> di atas dan masukkan nomor HP OVO Anda jika diminta pada halaman Midtrans.',
                'Buka notifikasi pembayaran pada aplikasi <strong>OVO</strong> di ponsel Anda.',
                'Periksa nominal tagihan dan selesaikan konfirmasi sebelum waktu konfirmasi OVO berakhir.',
                'Setelah pembayaran berhasil, klik tombol "Cek Status Pembayaran" di bawah.',
            ],
        ],
    ];

    $walletMeta = $walletMetaMap[$walletKey];
    $qrUrl = $paymentData['qr_url'] ?? null;
    $deeplinkUrl = $paymentData['deeplink_url'] ?? null;
    $snapToken = $paymentData['snap_token'] ?? null;
    $redirectUrl = $paymentData['redirect_url'] ?? null;
    $isSnapMode = ($paymentData['mode'] ?? '') === 'snap' && !empty($snapToken);
    $nominalFormatted = isset($booking) ? number_format((float) $booking->total, 0, ',', '.') : '0';
@endphp

<div class="va-page">
    @include('payment.partials.header')

    <div class="max-w-7xl mx-auto px-4 py-1 relative z-10">
        <a href="{{ $backUrl }}" class="pay-back">← Kembali</a>

        <div class="pay-grid">
            <div class="pay-main-col">
                @include('payment.partials.timer-alert')

                <h3 class="pay-heading-md">{{ $walletKey === 'gopay' && !$isSnapMode ? 'Scan QR Code atau bayar lewat GoPay' : 'Selesaikan pembayaran melalui ' . $walletMeta['name'] }}</h3>

                <div class="va-card">
                    <div class="va-title">
                        <span id="dynWalletName">{{ $walletMeta['name'] }}</span>
                        <div class="pay-logo-slot">
                            <img id="dynWalletLogo" src="{{ asset('images/partner-pembayaran/' . $walletMeta['logo']) }}" alt="{{ $walletMeta['name'] }}" height="34" class="pay-logo-img {{ $walletMeta['hClass'] }}">
                        </div>
                    </div>

                    @if($qrUrl || $deeplinkUrl)
                        <div class="qris-wrapper">
                            @if($qrUrl)
                                <div class="qris-img-frame">
                                    <img src="{{ $qrUrl }}" width="200" height="200" alt="QR {{ $walletMeta['name'] }}">
                                </div>
                            @endif

                            @if($deeplinkUrl)
                                <a href="{{ $deeplinkUrl }}" id="directEwalletDeeplink" target="_blank" rel="noopener noreferrer" class="va-btn-primary pay-ewallet-deeplink">
                                    Buka Aplikasi {{ $walletMeta['name'] }}
                                </a>
                            @endif

                            <div class="how-to-box">
                                <strong>Cara Bayar {{ $walletMeta['name'] }}</strong>
                                <ol>
                                    @foreach($walletMeta['steps'] as $step)
                                        <li>{!! $step !!}</li>
                                    @endforeach
                                </ol>
                            </div>

                            <div class="qris-amount-row">
                                <span class="qris-amount-label">Jumlah transfer</span>
                                <span class="qris-amount-value" id="dynTransferAmount">IDR {{ $nominalFormatted }}</span>
                            </div>
                        </div>
                    @elseif($isSnapMode)
                        @include('payment.partials.snap-embed', ['channelLabel' => $walletMeta['name']])
                    @else
                        <div class="pay-empty-notice pay-empty-notice--center">
                            Sesi pembayaran {{ $walletMeta['name'] }} belum tersedia. Silakan kembali ke halaman pemilihan metode pembayaran.
                        </div>
                    @endif
                </div>

                <h3 class="pay-heading-md pay-heading-after">Sudah selesai bayar?</h3>
                <div class="va-card-confirm">
                    <p class="pay-confirm-desc">Setelah pembayaran berhasil terverifikasi, E-Invoice dan bukti pembayaran akan kami kirimkan ke email Anda.</p>
                    <button type="button" class="va-btn-outline" data-check-payment="1">Cek Status Pembayaran</button>
                </div>
            </div>

            @include('payment.partials.sidebar')
        </div>
    </div>
</div>

@push('scripts')
@include('payment.partials.scripts', ['defaultMethod' => $walletMeta['name']])
@if($walletKey === 'gopay' && !empty($deeplinkUrl))
<script nonce="{{ $cspNonce ?? '' }}">
(function () {
    const mobileUa = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent || '');
    const coarsePointer = typeof window.matchMedia === 'function' && window.matchMedia('(pointer: coarse)').matches && window.innerWidth <= 900;
    if (mobileUa || coarsePointer || window.innerWidth <= 767) {
        window.location.replace(@json($deeplinkUrl));
    }
})();
</script>
@endif
@endpush
@endsection
