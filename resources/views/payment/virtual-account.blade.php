@extends('layouts.booking')
@section('title', 'Pembayaran Virtual Account - Landeuh Village Riverside')
@section('content')
@include('payment.partials.styles')

@php
    $methodRaw = strtolower((string) ($paymentData['method_key'] ?? $booking->metode_pembayaran ?? request('va') ?? 'bni'));
    $bankKey = strtolower((string) ($paymentData['bank'] ?? ''));
    if ($bankKey === '') {
        if (str_contains($methodRaw, 'mandiri')) $bankKey = 'mandiri';
        elseif (str_contains($methodRaw, 'bri')) $bankKey = 'bri';
        elseif (str_contains($methodRaw, 'bni')) $bankKey = 'bni';
        elseif (str_contains($methodRaw, 'bsi')) $bankKey = 'bsi';
        elseif (str_contains($methodRaw, 'cimb')) $bankKey = 'cimb';
        elseif (str_contains($methodRaw, 'permata') || str_contains($methodRaw, 'lainnya')) $bankKey = 'permata';
        elseif (str_contains($methodRaw, 'bca')) $bankKey = 'bca';
        else $bankKey = 'bni';
    }

    $bankMetaMap = [
        'bca' => ['title' => 'BCA Virtual Account', 'logo' => 'bca.png', 'h' => '28px'],
        'mandiri' => ['title' => 'Mandiri Virtual Account / Bill Payment', 'logo' => 'mandiri.png', 'h' => '45px'],
        'bri' => ['title' => 'BRI Virtual Account (BRIVA)', 'logo' => 'bri.png', 'h' => '36px'],
        'bni' => ['title' => 'BNI Virtual Account', 'logo' => 'bni.png', 'h' => '28px'],
        'bsi' => ['title' => 'BSI Virtual Account', 'logo' => 'bsi.png', 'h' => '45px'],
        'cimb' => ['title' => 'CIMB Niaga Virtual Account', 'logo' => 'cimb.svg', 'h' => '32px'],
        'permata' => ['title' => 'PermataBank Virtual Account', 'logo' => 'permata.svg', 'h' => '32px'],
    ];
    $bankMeta = $bankMetaMap[$bankKey] ?? $bankMetaMap['bni'];

    $vaNumber = $paymentData['va_number'] ?? null;
    $billerCode = $paymentData['biller_code'] ?? null;
    $billKey = $paymentData['bill_key'] ?? null;
    $isSnapMode = ($paymentData['mode'] ?? '') === 'snap' && !empty($paymentData['snap_token']);
    $nominalFormatted = isset($booking) ? number_format((float) $booking->total, 0, ',', '.') : '0';

    $vaLabel = $vaNumber ?: '-';
    $billerLabel = $billerCode ?: '-';
    $billKeyLabel = $billKey ?: '-';

    $instructionsMap = [
        'bca' => [
            ['title' => 'BCA Mobile (m-BCA)', 'steps' => [
                'Buka aplikasi BCA mobile, pilih <strong>m-BCA</strong> dan masukkan kode akses Anda.',
                'Pilih <strong>m-Transfer &gt; BCA Virtual Account</strong>.',
                'Masukkan nomor Virtual Account: <strong>' . e($vaLabel) . '</strong> lalu pilih Send.',
                'Periksa kembali rincian nominal <strong>IDR ' . e($nominalFormatted) . '</strong> dan nama penerima, lalu masukkan PIN m-BCA.',
                'Transaksi selesai. Simpan bukti transfer lalu klik "Cek Status Pembayaran" di bawah.',
            ]],
            ['title' => 'KlikBCA &amp; ATM BCA', 'steps' => [
                'Masukkan kartu ATM BCA dan PIN Anda (atau login ke KlikBCA).',
                'Pilih menu <strong>Transaksi Lainnya &gt; Transfer &gt; ke Rekening BCA Virtual Account</strong>.',
                'Masukkan nomor Virtual Account: <strong>' . e($vaLabel) . '</strong>.',
                'Periksa kembali jumlah tagihan <strong>IDR ' . e($nominalFormatted) . '</strong> dan konfirmasi transaksi.',
            ]],
        ],
        'mandiri' => [
            ['title' => "Livin' by Mandiri / ATM Mandiri", 'steps' => [
                "Buka Livin' by Mandiri atau gunakan ATM Mandiri.",
                'Pilih menu <strong>Bayar &gt; Multipayment</strong>.',
                'Masukkan Kode Perusahaan (Biller Code): <strong>' . e($billerLabel) . '</strong>.',
                'Masukkan Kode Pembayaran (Bill Key): <strong>' . e($billKeyLabel) . '</strong>.',
                'Pastikan detail tagihan sebesar <strong>IDR ' . e($nominalFormatted) . '</strong> sudah sesuai, lalu konfirmasi dengan PIN Anda.',
            ]],
        ],
        'bri' => [
            ['title' => 'BRImo (Mobile Banking BRI)', 'steps' => [
                'Buka aplikasi BRImo, lalu masuk dengan akun Anda.',
                'Pilih menu <strong>BRIVA</strong>.',
                'Masukkan nomor Virtual Account: <strong>' . e($vaLabel) . '</strong> lalu pilih Lanjutkan.',
                'Pastikan informasi nama penerima dan nominal tagihan <strong>IDR ' . e($nominalFormatted) . '</strong> sesuai.',
                'Masukkan PIN BRImo Anda untuk menyelesaikan pembayaran.',
            ]],
            ['title' => 'ATM BRI', 'steps' => [
                'Masukkan kartu ATM BRI dan PIN Anda.',
                'Pilih <strong>Transaksi Lain &gt; Pembayaran &gt; Lainnya &gt; BRIVA</strong>.',
                'Masukkan nomor Virtual Account: <strong>' . e($vaLabel) . '</strong>.',
                'Periksa rincian tagihan dan konfirmasi pembayaran.',
            ]],
        ],
        'bni' => [
            ['title' => 'BNI Mobile Banking / ATM BNI', 'steps' => [
                'Buka aplikasi BNI Mobile Banking atau masukkan kartu di ATM BNI.',
                'Pilih menu <strong>Transfer &gt; Virtual Account Billing</strong>.',
                'Masukkan nomor Virtual Account BNI: <strong>' . e($vaLabel) . '</strong>.',
                'Pastikan rincian tagihan sebesar <strong>IDR ' . e($nominalFormatted) . '</strong> sudah cocok dan masukkan Password Transaksi / PIN.',
            ]],
        ],
        'bsi' => [
            ['title' => 'BSI Mobile (BYOND by BSI)', 'steps' => [
                'Buka aplikasi BSI Mobile / BYOND dan login.',
                'Pilih menu <strong>Bayar &gt; Institusi / Virtual Account</strong>.',
                'Masukkan nomor Virtual Account BSI: <strong>' . e($vaLabel) . '</strong>.',
                'Konfirmasi nominal <strong>IDR ' . e($nominalFormatted) . '</strong> dan masukkan PIN BSI Anda.',
            ]],
            ['title' => 'ATM BSI', 'steps' => [
                'Masukkan kartu ATM BSI dan PIN Anda.',
                'Pilih menu <strong>Pembayaran/Pembelian &gt; Institusi</strong>.',
                'Masukkan nomor Virtual Account BSI: <strong>' . e($vaLabel) . '</strong>.',
                'Konfirmasi pembayaran dan simpan struk.',
            ]],
        ],
        'cimb' => [
            ['title' => 'OCTO Mobile / OCTO Clicks CIMB Niaga', 'steps' => [
                'Buka aplikasi <strong>OCTO Mobile</strong> atau masuk ke <strong>OCTO Clicks</strong>.',
                'Pilih menu <strong>Transfer &gt; Virtual Account / Bill Payment</strong>.',
                'Masukkan nomor Virtual Account CIMB Niaga: <strong>' . e($vaLabel) . '</strong>.',
                'Pastikan nominal pembayaran sebesar <strong>IDR ' . e($nominalFormatted) . '</strong> sesuai, lalu konfirmasi transaksi dengan PIN.',
            ]],
            ['title' => 'ATM CIMB Niaga / Transfer Antar Bank', 'steps' => [
                'Pilih menu <strong>Pembayaran &gt; Lanjut &gt; Virtual Account</strong> (atau Transfer ke Bank CIMB Niaga kode <strong>022</strong>).',
                'Masukkan nomor Virtual Account: <strong>' . e($vaLabel) . '</strong>.',
                'Konfirmasi nominal tagihan <strong>IDR ' . e($nominalFormatted) . '</strong> dan selesaikan transaksi.',
            ]],
        ],
        'permata' => [
            ['title' => 'PermataMobile X &amp; PermataNet', 'steps' => [
                'Buka aplikasi <strong>PermataMobile X</strong> lalu pilih menu <strong>Pay Bills / Pembayaran Tagihan &gt; Virtual Account</strong>.',
                'Masukkan nomor Virtual Account PermataBank: <strong>' . e($vaLabel) . '</strong>.',
                'Periksa rincian tagihan sebesar <strong>IDR ' . e($nominalFormatted) . '</strong>, lalu konfirmasi pembayaran.',
            ]],
            ['title' => 'Transfer Antar Bank (ATM / Mobile Banking Lain)', 'steps' => [
                'Pilih menu <strong>Transfer Antar Bank</strong> pada ATM/Mobile Banking Anda.',
                'Pilih bank tujuan: <strong>PermataBank (Kode Bank: 013)</strong>.',
                'Masukkan nomor Virtual Account: <strong>' . e($vaLabel) . '</strong> sebagai rekening tujuan.',
                'Masukkan nominal pembayaran tepat sebesar <strong>IDR ' . e($nominalFormatted) . '</strong> dan konfirmasi transaksi.',
            ]],
        ],
    ];

    $instructions = $instructionsMap[$bankKey] ?? $instructionsMap['bni'];
@endphp

<div class="va-page">
    @include('payment.partials.header')

    <div class="max-w-7xl mx-auto px-4 py-2 relative z-10">
        <a href="{{ $backUrl }}" class="pay-back">← Kembali</a>

        <div class="pay-grid">
            <div class="pay-main-col">
                @include('payment.partials.timer-alert')

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem;">Mohon transfer ke</h3>

                <div class="va-card">
                    <div class="va-title">
                        <span id="dynVaName">{{ $bankMeta['title'] }}</span>
                        <div style="height:36px; display:flex; align-items:center; justify-content:flex-end;">
                            <img id="dynVaLogo" src="{{ asset('images/partner-pembayaran/' . $bankMeta['logo']) }}" alt="{{ $bankMeta['title'] }}" style="height:{{ $bankMeta['h'] }}; object-fit:contain;">
                        </div>
                    </div>

                    @if($isSnapMode)
                        <div style="background:#fff; border:1px solid #dfd4be; border-radius:0.65rem; padding:1.15rem; text-align:center;">
                            <p style="font-size:0.9rem; color:#444; margin-bottom:1rem;">
                                Klik tombol di bawah untuk menampilkan nomor Virtual Account {{ $bankMeta['title'] }} sesuai nominal tagihan Anda.
                            </p>
                            <button type="button" class="va-btn-primary" onclick="openSnapFallback(@json($paymentData['snap_token']), @json($paymentData['redirect_url'] ?? null))">
                                Tampilkan Nomor {{ $bankMeta['title'] }}
                            </button>
                            @if(!empty($paymentData['redirect_url']))
                                <div style="margin-top:0.75rem; font-size:0.82rem;">
                                    <a href="{{ $paymentData['redirect_url'] }}" target="_blank" rel="noopener noreferrer" style="color:#3a523a; text-decoration:underline; font-weight:600;">
                                        Atau buka halaman pembayaran resmi Midtrans →
                                    </a>
                                </div>
                            @endif
                        </div>
                    @elseif($bankKey === 'mandiri' && ($billerCode || $billKey))
                        <div class="va-cred-grid">
                            <div class="va-input-group">
                                <label>Kode Perusahaan (Biller Code)</label>
                                <div class="va-input-wrapper">
                                    <input type="text" class="va-input" id="dynBillerCode" value="{{ $billerCode }}" readonly>
                                    <button type="button" class="va-copy-btn" onclick="copyText('dynBillerCode')" title="Salin Biller Code">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375H9.75" /></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="va-input-group">
                                <label>Kode Pembayaran (Bill Key)</label>
                                <div class="va-input-wrapper">
                                    <input type="text" class="va-input" id="dynVaNumber" value="{{ $billKey }}" readonly>
                                    <button type="button" class="va-copy-btn" onclick="copyText('dynVaNumber')" title="Salin Bill Key">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375H9.75" /></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="va-input-group" style="margin-top:0.5rem;">
                            <label>Nama Penerima</label>
                            <input type="text" class="va-input no-copy" id="dynNamaPenerima" value="OVY RESIYANA" readonly>
                        </div>
                    @elseif($vaNumber)
                        <div class="va-cred-grid">
                            <div class="va-input-group">
                                <label>No. Virtual Account</label>
                                <div class="va-input-wrapper">
                                    <input type="text" class="va-input" id="dynVaNumber" value="{{ $vaNumber }}" readonly>
                                    <button type="button" class="va-copy-btn" onclick="copyText('dynVaNumber')" title="Salin Nomor VA">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375H9.75" /></svg>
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
                            Nomor Virtual Account belum tersedia. Silakan kembali ke halaman pemilihan metode pembayaran untuk membuat transaksi Midtrans yang valid.
                        </div>
                    @endif
                </div>

                <div class="va-card" style="padding:1.2rem 1.5rem; margin-bottom:1.5rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                        <label style="font-size:0.95rem; font-weight:700; color:#333; margin:0; white-space:nowrap;">Jumlah Transfer</label>
                        <div class="va-input-wrapper" style="flex:1; min-width:200px; max-width:380px;">
                            <input type="text" class="va-input" id="dynTransferAmount" value="{{ $nominalFormatted }}" readonly style="font-size:1.05rem; font-weight:700; color:#333;">
                            <button type="button" class="va-copy-btn" onclick="copyText('dynTransferAmount')" title="Salin Nominal">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375H9.75" /></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <h3 style="font-size:1.15rem; font-weight:800; color:#333; margin-bottom:0.8rem;">Bagaimana Cara Transfer</h3>
                <div class="va-card" id="dynInstructions" style="padding: 0.5rem 1.5rem">
                    @foreach($instructions as $idx => $inst)
                        <div class="inst-item {{ $idx === 0 ? 'open' : '' }}">
                            <div class="inst-header" onclick="toggleInst(this)">
                                <span>{!! $inst['title'] !!}</span>
                                <svg class="chevron" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            <div class="inst-content">
                                <ol>
                                    @foreach($inst['steps'] as $step)
                                        <li>{!! $step !!}</li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                    @endforeach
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
@include('payment.partials.scripts', ['defaultMethod' => $bankMeta['title']])
@endpush
@endsection
