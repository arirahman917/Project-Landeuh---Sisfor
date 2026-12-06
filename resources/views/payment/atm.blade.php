@extends('layouts.booking')
@section('title', 'Pembayaran ATM - Landeuh Village Riverside')
@section('content')
@include('payment.partials.styles')

@php
    $bankUsed = strtolower((string) ($paymentData['bank'] ?? 'bni'));
    $isPermata = $bankUsed === 'permata';
    $bankDisplayName = $isPermata ? 'ATM Bersama / Bank Permata' : 'ATM Bersama / BNI';
    $bankCodeLabel = $isPermata ? 'No. Rekening / Virtual Account (Kode Bank Permata: 013)' : 'No. Rekening / Virtual Account (Kode Bank BNI: 009)';
    $vaNumber = $paymentData['va_number'] ?? null;
    $isSnapMode = ($paymentData['mode'] ?? '') === 'snap' && !empty($paymentData['snap_token']);
    $nominalFormatted = isset($booking) ? number_format((float) $booking->total, 0, ',', '.') : '0';
@endphp

<div class="atm-page">
    @include('payment.partials.header')

    <div class="max-w-7xl mx-auto px-4 py-2 relative z-10">
        <a href="{{ $backUrl }}" class="pay-back">← Kembali</a>

        <div class="pay-grid">
            <div class="pay-main-col">
                @include('payment.partials.timer-alert')

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem;">Mohon transfer ke</h3>

                <div class="va-card">
                    <div class="va-title">
                        <span>{{ $bankDisplayName }}</span>
                        <div style="height:36px; display:flex; align-items:center; gap:0.5rem; justify-content:flex-end;">
                            <img src="{{ asset('images/partner-pembayaran/atm_bersama.png') }}" alt="ATM Bersama" style="height:26px; object-fit:contain;" onerror="this.style.display='none'">
                            <img src="{{ asset('images/partner-pembayaran/' . ($isPermata ? 'va.png' : 'bni.png')) }}" alt="{{ $bankDisplayName }}" style="height:26px; object-fit:contain;">
                        </div>
                    </div>

                    @if($isSnapMode)
                        <div style="background:#fff; border:1px solid #dfd4be; border-radius:0.65rem; padding:1.15rem; text-align:center;">
                            <p style="font-size:0.9rem; color:#444; margin-bottom:1rem;">
                                Klik tombol di bawah untuk mendapatkan nomor rekening transfer ATM dari Midtrans.
                            </p>
                            <button type="button" class="va-btn-primary" onclick="openSnapFallback(@json($paymentData['snap_token']), @json($paymentData['redirect_url'] ?? null))">
                                Buka Pembayaran ATM via Midtrans
                            </button>
                        </div>
                    @elseif($vaNumber)
                        <div class="va-cred-grid">
                            <div class="va-input-group">
                                <label>{{ $bankCodeLabel }}</label>
                                <div class="va-input-wrapper">
                                    <input type="text" class="va-input" id="atmCode" value="{{ $vaNumber }}" readonly>
                                    <button type="button" class="va-copy-btn" onclick="copyText('atmCode')" title="Salin Nomor">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75" /></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="va-input-group">
                                <label>Nama Penerima</label>
                                <input type="text" class="va-input no-copy" id="dynNamaPenerima" value="OVY RESIYANA" readonly>
                            </div>
                        </div>
                    @else
                        <div style="background:#fff; border:1px solid #dfd4be; border-radius:0.5rem; padding:1rem; font-size:0.88rem; color:#666;">
                            Nomor tujuan transfer ATM belum tersedia. Silakan kembali ke halaman pemilihan metode pembayaran.
                        </div>
                    @endif
                </div>

                <div class="va-card" style="padding:1.2rem 1.5rem; margin-bottom:1.5rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                        <label style="font-size:0.95rem; font-weight:700; color:#333; margin:0; white-space:nowrap;">Jumlah Transfer</label>
                        <div class="va-input-wrapper" style="flex:1; min-width:200px; max-width:380px;">
                            <input type="text" class="va-input" id="dynTransferAmount" value="{{ $nominalFormatted }}" readonly style="font-size:1.05rem; font-weight:700; color:#333;">
                            <button type="button" class="va-copy-btn" onclick="copyText('dynTransferAmount')" title="Salin Nominal">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75" /></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem;">Bagaimana Cara Transfer ATM</h3>
                <div class="va-card" style="padding: 0.5rem 1.5rem">
                    <div class="inst-item open">
                        <div class="inst-header" onclick="toggleInst(this)">
                            <span>Transfer Melalui ATM Bersama / Prima / Alto</span>
                            <svg class="chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                        <div class="inst-content">
                            <ol>
                                <li>Masukkan kartu ATM dan PIN Anda pada mesin ATM.</li>
                                <li>Pilih menu <strong>Transaksi Lainnya &gt; Transfer &gt; Transfer ke Bank Lain</strong> (Realtime Online).</li>
                                <li>Masukkan kode bank tujuan <strong>{{ $isPermata ? '013 (Permata)' : '009 (BNI)' }}</strong> diikuti nomor rekening/VA <strong>{{ $vaNumber ?: '-' }}</strong>.</li>
                                <li>Masukkan jumlah transfer tepat sebesar <strong>IDR {{ $nominalFormatted }}</strong>.</li>
                                <li>Periksa rincian konfirmasi di layar, selesaikan transaksi, lalu klik tombol "Cek Status Pembayaran" di bawah.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem; margin-top:1.5rem;">Sudah selesai bayar?</h3>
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
@include('payment.partials.scripts', ['defaultMethod' => 'ATM'])
@endpush
@endsection
