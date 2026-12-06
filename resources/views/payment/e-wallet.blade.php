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
            'logo' => 'gopay.png',
            'h' => '34px',
            'steps' => [
                'Buka aplikasi <strong>Gojek</strong> atau <strong>GoPay</strong> di smartphone Anda.',
                'Klik tombol <strong>Buka Aplikasi GoPay</strong> (jika menggunakan HP) atau pindai QR Code di atas.',
                'Periksa nominal pembayaran sebesar total tagihan Anda lalu konfirmasi dengan PIN GoPay.',
                'Setelah pembayaran berhasil, klik tombol "Cek Status Pembayaran" di bawah.',
            ],
        ],
        'shopeepay' => [
            'name' => 'ShopeePay',
            'logo' => 'shopeepay.png',
            'h' => '34px',
            'steps' => [
                'Buka aplikasi <strong>Shopee</strong> atau <strong>ShopeePay</strong> di smartphone Anda.',
                'Klik tombol <strong>Buka Aplikasi ShopeePay</strong> (di HP) atau pindai QR Code di atas.',
                'Pastikan nominal tagihan sesuai lalu selesaikan pembayaran menggunakan PIN ShopeePay Anda.',
                'Setelah pembayaran berhasil, klik tombol "Cek Status Pembayaran" di bawah.',
            ],
        ],
        'dana' => [
            'name' => 'DANA',
            'logo' => 'dana.png',
            'h' => '32px',
            'steps' => [
                'Klik tombol pembayaran <strong>DANA</strong> di atas untuk membuka halaman otorisasi resmi Midtrans / aplikasi DANA.',
                'Periksa nominal pembayaran yang tertera dan pastikan sudah sesuai.',
                'Masukkan PIN DANA Anda untuk mengonfirmasi transaksi.',
                'Setelah pembayaran berhasil, klik tombol "Cek Status Pembayaran" di bawah.',
            ],
        ],
        'ovo' => [
            'name' => 'OVO',
            'logo' => 'ovo.png',
            'h' => '24px',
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

    <div class="max-w-7xl mx-auto px-4 py-2 relative z-10">
        <a href="{{ $backUrl }}" class="pay-back">← Kembali</a>

        <div class="pay-grid">
            <div class="pay-main-col">
                @include('payment.partials.timer-alert')

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem;">Selesaikan pembayaran melalui {{ $walletMeta['name'] }}</h3>

                <div class="va-card">
                    <div class="va-title">
                        <span id="dynWalletName">{{ $walletMeta['name'] }}</span>
                        <div style="height:36px; display:flex; align-items:center; justify-content:flex-end;">
                            <img id="dynWalletLogo" src="{{ asset('images/partner-pembayaran/' . $walletMeta['logo']) }}" alt="{{ $walletMeta['name'] }}" style="height:{{ $walletMeta['h'] }}; object-fit:contain;">
                        </div>
                    </div>

                    @if($qrUrl || $deeplinkUrl)
                        <div class="qris-wrapper" style="gap:0.75rem;">
                            @if($qrUrl)
                                <div class="qris-img-frame">
                                    <img src="{{ $qrUrl }}" alt="QR {{ $walletMeta['name'] }}">
                                </div>
                            @endif

                            @if($deeplinkUrl)
                                <a href="{{ $deeplinkUrl }}" target="_blank" rel="noopener noreferrer" class="va-btn-primary" style="max-width:340px;">
                                    Buka Aplikasi {{ $walletMeta['name'] }}
                                </a>
                            @endif
                        </div>
                    @elseif($isSnapMode)
                        <div style="background:#fff; border:1px solid #dfd4be; border-radius:0.65rem; padding:1.25rem; text-align:center;">
                            <p style="font-size:0.9rem; color:#444; margin-bottom:1rem;">
                                Klik tombol di bawah untuk menyelesaikan pembayaran <strong>{{ $walletMeta['name'] }}</strong> melalui gerbang aman Midtrans sesuai nominal tagihan Anda.
                            </p>
                            <button type="button" class="va-btn-primary" onclick="openSnapFallback(@json($snapToken), @json($redirectUrl))">
                                Bayar Sekarang via {{ $walletMeta['name'] }}
                            </button>
                            @if(!empty($redirectUrl))
                                <div style="margin-top:0.75rem; font-size:0.82rem;">
                                    <a href="{{ $redirectUrl }}" target="_blank" rel="noopener noreferrer" style="color:#3a523a; text-decoration:underline; font-weight:600;">
                                        Atau buka halaman GoPay resmi Midtrans →
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <div style="background:#fff; border:1px solid #dfd4be; border-radius:0.5rem; padding:1rem; font-size:0.88rem; color:#666;">
                            Sesi pembayaran {{ $walletMeta['name'] }} belum tersedia. Silakan kembali ke halaman pemilihan metode pembayaran.
                        </div>
                    @endif
                </div>

                <div class="va-card" style="padding:1.2rem 1.5rem; margin-bottom:1.5rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                        <label style="font-size:0.95rem; font-weight:700; color:#333; margin:0; white-space:nowrap;">Jumlah Pembayaran</label>
                        <div style="flex:1; min-width:200px; max-width:380px;">
                            <input type="text" class="va-input no-copy" id="dynTransferAmount" value="IDR {{ $nominalFormatted }}" readonly style="font-size:1.05rem; font-weight:700; color:#333;">
                        </div>
                    </div>
                </div>

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem;">Bagaimana Cara Bayar E-Wallet</h3>
                <div class="va-card" id="dynInstructions" style="padding: 0.5rem 1.5rem">
                    <div class="inst-item open">
                        <div class="inst-header" onclick="toggleInst(this)">
                            <span>Pembayaran Melalui {{ $walletMeta['name'] }}</span>
                            <svg class="chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                        <div class="inst-content">
                            <ol>
                                @foreach($walletMeta['steps'] as $step)
                                    <li>{!! $step !!}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                </div>

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem; margin-top:2rem;">Sudah selesai bayar?</h3>
                <div class="va-card-confirm">
                    <p style="font-size:0.9rem; color:#555; margin-bottom:1.5rem;">Setelah pembayaran berhasil terverifikasi, E-Invoice dan bukti pembayaran akan kami kirimkan ke email Anda.</p>
                    <button type="button" class="va-btn-primary" onclick="cekStatusPembayaran(this)">Cek Status Pembayaran</button>
                </div>
            </div>

            @include('payment.partials.sidebar')
        </div>
    </div>
</div>

@push('scripts')
@include('payment.partials.scripts', ['defaultMethod' => $walletMeta['name']])
@endpush
@endsection
