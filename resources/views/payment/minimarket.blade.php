@extends('layouts.booking')
@section('title', 'Pembayaran Minimarket - Landeuh Village Riverside')
@section('content')
@include('payment.partials.styles')

@php
    $storeRaw = strtolower((string) ($paymentData['store'] ?? $booking->metode_pembayaran ?? request('market') ?? 'alfamart'));
    $isIndomaret = str_contains($storeRaw, 'indomaret');
    $storeName = $isIndomaret ? 'Indomaret' : 'Alfamart / Alfamidi';
    $storeShort = $isIndomaret ? 'Indomaret' : 'Alfamart';
    $storeLogo = $isIndomaret ? 'indomaret.webp' : 'alfamart.webp';
    $paymentCode = $paymentData['payment_code'] ?? null;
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

                <h3 class="pay-heading-lg" id="dynSectionTitle">
                    Tunjukkan Kode Bayar di Kasir {{ $storeShort }}
                </h3>

                <div class="mm-card">
                    <div class="mm-card-header">
                        <span class="mm-name" id="dynMmName">{{ $storeName }}</span>
                        <div class="pay-logo-slot pay-logo-slot--sm">
                            <img id="dynMmLogo" src="{{ asset('images/partner-pembayaran/' . $storeLogo) }}" alt="{{ $storeName }}" class="pay-logo-img pay-logo-h26">
                        </div>
                    </div>

                    @if($isSnapMode)
                        @include('payment.partials.snap-embed', ['channelLabel' => $storeShort])
                    @elseif($paymentCode)
                        <div class="mm-code-section">
                            <div class="mm-code-label" id="dynMmCodeLabel">Kode Pembayaran di {{ $storeShort }}</div>
                            <div class="mm-code-row">
                                <span class="mm-code-value" id="dynMmCode">{{ $paymentCode }}</span>
                                <button type="button" class="va-copy-btn pay-mm-copy-btn" data-copy-target="dynMmCode" title="Salin Kode Pembayaran">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375H9.75" /></svg>
                                </button>
                            </div>
                        </div>

                        <div class="mm-howto">
                            <div class="mm-howto-title" id="dynMmHowtoTitle">Cara Bayar di {{ $storeShort }}</div>
                            <ol id="dynMmSteps">
                                <li>Sampaikan pada kasir {{ $storeShort }} bahwa Anda hendak membayar transaksi <strong>Midtrans / Landeuh Village Riverside</strong>.</li>
                                <li>Tunjukkan Kode Pembayaran: <strong>{{ $paymentCode }}</strong> ke kasir.</li>
                                <li>Lakukan pembayaran sebesar <strong>{{ $nominalFormatted }}</strong> (biaya layanan minimarket dapat berlaku sesuai kebijakan gerai).</li>
                                <li>Simpan struk pembayaran sebagai bukti resmi lalu klik "Cek Status Pembayaran" di bawah.</li>
                            </ol>
                        </div>
                    @else
                        <div class="pay-mm-empty">
                            Kode pembayaran {{ $storeShort }} belum tersedia. Silakan kembali ke halaman pemilihan metode pembayaran.
                        </div>
                    @endif

                    @if(!$isSnapMode)
                        <div class="mm-divider"></div>

                        <div class="mm-price-row">
                            <span class="price-label">Harga sebelum biaya admin</span>
                            <span class="price-val" id="dynMmHarga">{{ $nominalFormatted }}</span>
                        </div>
                    @endif
                </div>

                <h3 class="pay-heading-md pay-heading-after">
                    Sudah selesai bayar?
                </h3>
                <div class="mm-card-confirm">
                    <p class="pay-confirm-desc">
                        Setelah pembayaran berhasil terverifikasi, E-Invoice dan bukti pembayaran akan kami kirimkan ke email Anda.
                    </p>
                    <button type="button" class="va-btn-outline" data-check-payment="1">
                        Cek Status Pembayaran
                    </button>
                </div>
            </div>

            @include('payment.partials.sidebar')
        </div>
    </div>
</div>

@push('scripts')
@include('payment.partials.scripts', ['defaultMethod' => $storeName])
@endpush
@endsection
