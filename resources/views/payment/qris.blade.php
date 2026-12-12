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

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem;">Scan atau unduh QR code</h3>

                <div class="va-card">
                    <div class="va-title">
                        <span>QRIS</span>
                        <div style="height:28px; display:flex; align-items:center; justify-content:flex-end;">
                            <img src="{{ asset('images/partner-pembayaran/qris.png') }}" alt="QRIS" width="65" height="26" style="height:26px;width:auto;object-fit:contain;">
                        </div>
                    </div>

                    <div class="qris-wrapper">
                        @if($isSnapMode)
                            @include('payment.partials.snap-embed', ['channelLabel' => 'QRIS'])
                        @elseif($qrUrl)
                            <div class="qris-img-frame">
                                <img id="dynQrisImage" src="{{ $qrUrl }}" width="200" height="200" alt="QR Code QRIS {{ $booking->no_pesanan ?? '' }}">
                            </div>

                            <div style="display:flex; gap:0.5rem; justify-content:center; flex-wrap:wrap;">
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
                            <div style="width:100%; background:#fff; border:1px solid #dfd4be; border-radius:0.5rem; padding:1rem; font-size:0.88rem; color:#4a453b; text-align:center;">
                                QR Code QRIS dinamis belum tersedia. Silakan kembali ke halaman pemilihan metode pembayaran.
                            </div>
                        @endif
                    </div>
                </div>

                <h3 style="font-size:1.1rem; font-weight:800; color:#2b2722; margin-bottom:0.8rem; margin-top:1.5rem;">Sudah selesai bayar?</h3>
                <div class="va-card-confirm">
                    <p style="font-size:0.88rem;color:#3d382f;margin-bottom:1.25rem;line-height:1.5;">Setelah pembayaran berhasil terverifikasi, E-Invoice dan bukti pembayaran akan kami kirimkan ke email Anda.</p>
                    <button type="button" class="va-btn-outline" onclick="cekStatusPembayaran(this)">Cek Status Pembayaran</button>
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
