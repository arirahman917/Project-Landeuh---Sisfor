@php
    $remSec = max(0, (int) ($remainingSeconds ?? 1800));
    $initMins = str_pad((string) floor($remSec / 60), 2, '0', STR_PAD_LEFT);
    $initSecs = str_pad((string) ($remSec % 60), 2, '0', STR_PAD_LEFT);
@endphp

<div class="pay-timer-bar">
    <span>Harga sudah kami amankan. Selesaikan pembayaran dalam</span>
    <span class="timer" id="countdownTimer">00:{{ $initMins }}:{{ $initSecs }}</span>
</div>

<p class="pay-email-caption">
    Cek emailmu (<strong id="userEmailSpan">{{ $booking->pemesan_email ?? 'tamu@landeuh.com' }}</strong>) sekarang untuk detail cara bayar.
</p>

@if(!empty($paymentError))
    <div class="pay-error-bar">
        <strong>Gagal membuat tagihan Midtrans:</strong> {{ $paymentError }}
        <div style="margin-top:0.4rem;">Silakan kembali untuk memilih metode pembayaran lain atau cek konfigurasi Midtrans di <code>.env</code>.</div>
    </div>
@endif
