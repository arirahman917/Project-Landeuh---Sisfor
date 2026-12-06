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

    <div class="max-w-7xl mx-auto px-4 py-2 relative z-10">
        <a href="{{ $backUrl }}" class="pay-back">← Kembali</a>

        <div class="pay-grid">
            <div class="pay-main-col">
                @include('payment.partials.timer-alert')

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem;">Scan atau unduh QR code</h3>

                <div class="va-card">
                    <div class="va-title">
                        <span>QRIS</span>
                        <div style="height:36px; display:flex; align-items:center; justify-content:flex-end;">
                            <img src="{{ asset('images/partner-pembayaran/qris.png') }}" alt="QRIS" style="height:36px;object-fit:contain;">
                        </div>
                    </div>

                    <div class="qris-wrapper">
                        @if($isSnapMode)
                            <div style="width:100%; background:#fff; border:1px solid #dfd4be; border-radius:0.65rem; padding:1.15rem; text-align:center; margin-bottom:1rem;">
                                <p style="font-size:0.9rem; color:#444; margin-bottom:1rem;">
                                    Klik tombol di bawah untuk menampilkan QR Code QRIS dari Midtrans sesuai nominal tagihan Anda.
                                </p>
                                <button type="button" class="va-btn-primary" onclick="openSnapFallback(@json($paymentData['snap_token']), @json($paymentData['redirect_url'] ?? null))">
                                    Tampilkan QRIS via Midtrans
                                </button>
                                @if(!empty($paymentData['redirect_url']))
                                    <div style="margin-top:0.75rem; font-size:0.82rem;">
                                        <a href="{{ $paymentData['redirect_url'] }}" target="_blank" rel="noopener noreferrer" style="color:#3a523a; text-decoration:underline; font-weight:600;">
                                            Atau buka halaman QRIS resmi Midtrans →
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @elseif($qrUrl)
                            <div class="qris-img-frame">
                                <img id="dynQrisImage" src="{{ $qrUrl }}" alt="QR Code QRIS {{ $booking->no_pesanan ?? '' }}">
                            </div>

                            <div style="display:flex; gap:0.5rem; justify-content:center; flex-wrap:wrap; margin-top:0.25rem;">
                                <a href="{{ isset($booking) ? route('payment.qris.download', ['no_pesanan' => $booking->no_pesanan]) : '#' }}" class="qris-download-btn">
                                    Unduh QR Code
                                </a>
                            </div>
                        @else
                            <div style="width:100%; background:#fff; border:1px solid #dfd4be; border-radius:0.5rem; padding:1rem; font-size:0.88rem; color:#666; text-align:center;">
                                QR Code QRIS dinamis belum tersedia. Silakan kembali ke halaman pemilihan metode pembayaran.
                            </div>
                        @endif

                        <div style="width:100%; max-width:340px; margin:0.85rem auto 0; background:#f9fbf9; border:1px solid #e8efe8; border-radius:8px; padding:0.6rem 1rem; display:flex; justify-content:space-between; align-items:center; font-size:0.9rem;">
                            <span style="color:#666; font-weight:600;">Nama Penerima:</span>
                            <span style="font-weight:700; color:#1d3822;">OVY RESIYANA</span>
                        </div>

                        <div class="how-to-box">
                            <strong>Cara Bayar QRIS</strong>
                            <ol>
                                <li>Buka aplikasi e-Money atau Mobile Banking Anda (Gojek, OVO, BCA Mobile, ShopeePay, DANA, dll).</li>
                                <li>Pilih menu <strong>Scan / Bayar</strong> lalu pindai kode QR di atas.</li>
                                <li>Periksa rincian jumlah transfer sebesar <strong>{{ $nominalFormatted }}</strong>, lalu konfirmasi pembayaran dengan PIN Anda.</li>
                                <li>Setelah pembayaran selesai, klik tombol "Cek Status Pembayaran" di bawah untuk verifikasi.</li>
                            </ol>
                        </div>

                        <div class="qris-amount-row">
                            <span class="qris-amount-label">Jumlah transfer</span>
                            <span class="qris-amount-value" id="dynTransferAmount">{{ $nominalFormatted }}</span>
                        </div>
                    </div>
                </div>

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem; margin-top:1.5rem;">Sudah selesai bayar?</h3>
                <div class="va-card-confirm">
                    <p style="font-size:0.9rem;color:#555;margin-bottom:1.5rem;">Setelah pembayaran berhasil terverifikasi, E-Invoice dan bukti pembayaran akan kami kirimkan ke email Anda.</p>
                    <button type="button" class="va-btn-primary" onclick="cekStatusPembayaran(this)">Cek Status Pembayaran</button>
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
