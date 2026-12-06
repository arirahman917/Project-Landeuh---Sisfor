<div class="copy-tooltip" id="copyTooltip">Tersalin ke papan klip!</div>

<script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
@if(!empty($paymentData['snap_token']))
    <script type="text/javascript" src="{{ $midtransConfig['snap_script_url'] ?? 'https://app.midtrans.com/snap/snap.js' }}" data-client-key="{{ $midtransConfig['client_key'] ?? '' }}"></script>
@endif
<script>
function copyText(id) {
    const el = document.getElementById(id);
    if (!el) return;
    const value = (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') ? el.value : el.textContent.trim();
    if (!value) return;

    const showCopied = () => {
        const tooltip = document.getElementById('copyTooltip');
        if (tooltip) {
            tooltip.style.display = 'block';
            setTimeout(() => { tooltip.style.display = 'none'; }, 2000);
        }
    };

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(value).then(showCopied).catch(() => {
            if (el.select) {
                el.select();
                document.execCommand('copy');
                showCopied();
            }
        });
    } else if (el.select) {
        el.select();
        document.execCommand('copy');
        showCopied();
    }
}

function toggleInst(el) {
    const item = el.closest ? el.closest('.inst-item') : el.parentElement;
    if (item) item.classList.toggle('open');
}

(function () {
    @if(isset($booking))
        @php
            $formattedBookingTotal = number_format((float) $booking->total, 0, ',', '.');
        @endphp
        sessionStorage.setItem('res_booking_no', @json($booking->no_pesanan));
        sessionStorage.setItem('res_nama', @json($booking->pemesan_nama));
        sessionStorage.setItem('res_hp', @json($booking->pemesan_telp));
        sessionStorage.setItem('res_email', @json($booking->pemesan_email));
        sessionStorage.setItem('res_tamu', @json($booking->nama_tamu));
        sessionStorage.setItem('res_total', @json($formattedBookingTotal));
        sessionStorage.setItem('res_malam', @json((string) $booking->malam));
        sessionStorage.setItem('res_payment_method', @json($booking->metode_pembayaran));
    @endif

    let seconds = {{ max(0, (int) ($remainingSeconds ?? 1800)) }};
    const timerEl = document.getElementById('countdownTimer');
    const renderClock = () => {
        if (!timerEl) return;
        const m = String(Math.floor(seconds / 60)).padStart(2, '0');
        const s = String(seconds % 60).padStart(2, '0');
        timerEl.textContent = '00.' + m + '.' + s;
    };
    renderClock();

    const bookingNo = @json($booking->no_pesanan ?? '') || sessionStorage.getItem('res_booking_no') || '';
    const timerHandle = setInterval(() => {
        if (seconds <= 0) {
            clearInterval(timerHandle);
            if (bookingNo) {
                cekStatusPembayaran(null);
            }
            return;
        }
        seconds--;
        renderClock();
    }, 1000);
})();

function openSnapFallback(snapToken, fallbackRedirectUrl) {
    const bookingNo = @json($booking->no_pesanan ?? '') || sessionStorage.getItem('res_booking_no') || '';
    const method = @json($booking->metode_pembayaran ?? '') || sessionStorage.getItem('res_payment_method') || 'Midtrans';
    if (window.snap && snapToken) {
        window.snap.pay(snapToken, {
            onSuccess: function () {
                cekStatusPembayaran(null);
            },
            onPending: function () {
                cekStatusPembayaran(null);
            },
            onError: function () {
                cekStatusPembayaran(null);
            },
            onClose: function () {
                // Tetap di halaman instruksi sehingga pengguna dapat memeriksa status atau membuka ulang
            }
        });
    } else if (fallbackRedirectUrl) {
        window.open(fallbackRedirectUrl, '_blank');
    } else if (bookingNo) {
        alert('Popup Midtrans belum siap. Silakan muat ulang halaman untuk melanjutkan pembayaran ' + method + '.');
    }
}

function cekStatusPembayaran(btn) {
    if (btn) {
        btn.disabled = true;
        btn.style.opacity = '0.7';
        btn.innerText = 'Memeriksa Status Pembayaran...';
    }

    const bookingNo = @json($booking->no_pesanan ?? '') || sessionStorage.getItem('res_booking_no') || '';
    const method = @json($booking->metode_pembayaran ?? '') || sessionStorage.getItem('res_payment_method') || @json($defaultMethod ?? 'Midtrans');

    if (!bookingNo) {
        window.location.href = '/reservasi/konfirmasi?status=pending';
        return;
    }

    fetch('/reservasi/check-payment-status', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            no_pesanan: bookingNo,
            metode_pembayaran: method
        })
    })
    .then(res => res.json())
    .then(data => {
        const st = (data.status === 'success') ? 'success' : (data.status === 'failed' ? 'failed' : 'pending');
        sessionStorage.setItem('res_payment_status', st);
        window.location.href = `/reservasi/konfirmasi?booking_no=${encodeURIComponent(bookingNo)}&status=${st}`;
    })
    .catch(() => {
        sessionStorage.setItem('res_payment_status', 'pending');
        window.location.href = `/reservasi/konfirmasi?booking_no=${encodeURIComponent(bookingNo)}&status=pending`;
    });
}
</script>
