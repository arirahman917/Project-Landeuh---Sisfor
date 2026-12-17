@extends('layouts.booking')
@section('title', 'Pembayaran QRIS - Landeuh Village Riverside')
@section('content')
@include('payment.partials.styles')

@php
    $qrUrl = $paymentData['qr_url'] ?? null;
    $isSnapMode = ($paymentData['mode'] ?? '') === 'snap' && !empty($paymentData['snap_token']);
    $nominalFormatted = isset($booking) ? 'IDR ' . number_format((float) $booking->total, 0, ',', '.') : 'IDR 0';
@endphp

<div class="va-page">
    @include('payment.partials.header')

    <div class="max-w-7xl mx-auto px-4 py-1 relative z-10">
        <a href="{{ $backUrl }}" class="pay-back">← Kembali</a>

        <div class="pay-grid">
            <div class="pay-main-col">
                @include('payment.partials.timer-alert')

                <h3 class="pay-heading-lg">Scan atau unduh QR code</h3>

                <div class="va-card">
                    <div class="va-title">
                        <span>QRIS</span>
                        <div class="pay-logo-slot pay-logo-slot--xs">
                            <img src="{{ asset('images/partner-pembayaran/qris.webp') }}" alt="QRIS" width="65" height="26" class="pay-logo-img pay-logo-h26">
                        </div>
                    </div>

                    <div class="qris-wrapper">
                        @if($isSnapMode)
                            @include('payment.partials.snap-embed', ['channelLabel' => 'QRIS'])
                        @elseif($qrUrl)
                            <div class="qris-img-frame">
                                <img id="dynQrisImage" src="{{ $qrUrl }}" width="200" height="200" alt="QR Code QRIS {{ $booking->no_pesanan ?? '' }}">
                            </div>

                            <div class="pay-qris-actions">
                                <a href="{{ isset($booking) ? route('payment.qris.download', ['no_pesanan' => $booking->no_pesanan]) : '#' }}" class="qris-download-btn">
                                    Unduh QR Code
                                </a>
                            </div>

                            <div class="how-to-box">
                                <strong>Cara Bayar QRIS</strong>
                                <ol>
                                    <li>Buka aplikasi e-Money atau Mobile Banking di handphone Anda (GoPay, DANA, OVO, SeaBank, BCA Mobile, ShopeePay, dll).</li>
                                    <li>Pilih menu <strong>Scan / Bayar</strong> lalu pindai kode QR di atas.</li>
                                    <li>Periksa rincian nominal sebesar <strong>{{ $nominalFormatted }}</strong>, lalu konfirmasi pembayaran dengan PIN Anda.</li>
                                    <li>Setelah pembayaran selesai, halaman akan berpindah otomatis atau klik tombol "Cek Status Pembayaran" di bawah.</li>
                                </ol>
                            </div>

                            <div class="qris-amount-row">
                                <span class="qris-amount-label">Jumlah transfer</span>
                                <span class="qris-amount-value" id="dynTransferAmount">{{ $nominalFormatted }}</span>
                            </div>
                        @else
                            <div class="pay-empty-notice pay-empty-notice--center">
                                QR Code QRIS dinamis belum tersedia. Silakan kembali ke halaman pemilihan metode pembayaran.
                            </div>
                        @endif
                    </div>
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
@include('payment.partials.scripts', ['defaultMethod' => 'QRIS'])
@endpush
@endsection
