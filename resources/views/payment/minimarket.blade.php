@extends('layouts.booking')
@section('title', 'Pembayaran Minimarket - Landeuh Village Riverside')
@section('content')
@include('payment.partials.styles')

@php
    $storeRaw = strtolower((string) ($paymentData['store'] ?? $booking->metode_pembayaran ?? request('market') ?? 'alfamart'));
    $isIndomaret = str_contains($storeRaw, 'indomaret');
    $storeName = $isIndomaret ? 'Indomaret' : 'Alfamart / Alfamidi';
    $storeShort = $isIndomaret ? 'Indomaret' : 'Alfamart';
    $storeLogo = $isIndomaret ? 'indomaret.png' : 'alfamart.png';
    $paymentCode = $paymentData['payment_code'] ?? null;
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

                <h3 style="font-size:1.15rem; font-weight:800;color:#333;margin-bottom:0.8rem;" id="dynSectionTitle">
                    Tunjukkan Kode Bayar di Kasir {{ $storeShort }}
                </h3>

                <div class="mm-card">
                    <div class="mm-card-header">
                        <span class="mm-name" id="dynMmName">{{ $storeName }}</span>
                        <div style="height:32px; display:flex; align-items:center; justify-content:flex-end;">
                            <img id="dynMmLogo" src="{{ asset('images/partner-pembayaran/' . $storeLogo) }}" alt="{{ $storeName }}" style="height:26px;object-fit:contain;">
                        </div>
                    </div>

                    @if($isSnapMode)
                        <div style="padding:1.5rem; text-align:center;">
                            <p style="font-size:0.9rem; color:#444; margin-bottom:1rem;">
                                Klik tombol di bawah untuk menampilkan kode pembayaran {{ $storeShort }} dari Midtrans.
                            </p>
                            <button type="button" class="va-btn-primary" onclick="openSnapFallback(@json($paymentData['snap_token']), @json($paymentData['redirect_url'] ?? null))">
                                Tampilkan Kode Bayar {{ $storeShort }}
                            </button>
                        </div>
                    @elseif($paymentCode)
                        <div class="mm-code-section">
                            <div class="mm-code-label" id="dynMmCodeLabel">Kode Pembayaran di {{ $storeShort }}</div>
                            <div class="mm-code-row">
                                <span class="mm-code-value" id="dynMmCode">{{ $paymentCode }}</span>
                                <button type="button" class="va-copy-btn" style="position:static; transform:none; background:#fff; border:1px solid #dfd4be; border-radius:0.4rem;" onclick="copyText('dynMmCode')" title="Salin Kode Pembayaran">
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
                        <div style="padding:1.25rem 1.5rem; font-size:0.88rem; color:#666;">
                            Kode pembayaran {{ $storeShort }} belum tersedia. Silakan kembali ke halaman pemilihan metode pembayaran.
                        </div>
                    @endif

                    <div class="mm-divider"></div>

                    <div class="mm-price-row">
                        <span class="price-label">Harga sebelum biaya admin</span>
                        <span class="price-val" id="dynMmHarga">{{ $nominalFormatted }}</span>
                    </div>
                </div>

                <h3 style="font-size:1.15rem; font-weight:800;color:#333;margin-bottom:0.8rem;margin-top:1.5rem;">
                    Sudah selesai bayar?
                </h3>
                <div class="mm-card-confirm">
                    <p style="font-size:0.9rem;color:#555;margin-bottom:1.5rem;">
                        Setelah pembayaran berhasil terverifikasi, E-Invoice dan bukti pembayaran akan kami kirimkan ke email Anda.
                    </p>
                    <button type="button" class="va-btn-primary" onclick="cekStatusPembayaran(this)">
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
