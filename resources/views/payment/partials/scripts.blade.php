<div class="copy-tooltip" id="copyTooltip">Tersalin ke papan klip!</div>

<script src="{{ asset('vendor/iconify/iconify-icon.min.js') }}"></script>
@if(!empty($paymentData['snap_token']))
    <script type="text/javascript" src="{{ $midtransConfig['snap_script_url'] ?? 'https://app.midtrans.com/snap/snap.js' }}" data-client-key="{{ $midtransConfig['client_key'] ?? '' }}"></script>
@endif
<script nonce="{{ $cspNonce ?? '' }}">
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
    if (!item) return;
    const isOpen = item.classList.toggle('open');
    if (el && el.setAttribute) {
        el.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }
}

(function () {
    @if(isset($booking))
        @php
            $formattedBookingTotal = number_format((float) $booking->total, 0, ',', '.');
            $unitJudulScript = $booking->corporatePackage
                ? $booking->corporatePackage->judul
                : ($booking->accommodation ? $booking->accommodation->judul : null);
        @endphp
        sessionStorage.setItem('res_booking_no', @json($booking->no_pesanan));
        @if($unitJudulScript)
            sessionStorage.setItem('res_judul', @json($unitJudulScript));
        @endif
        sessionStorage.setItem('res_nama', @json($booking->pemesan_nama));
        sessionStorage.setItem('res_hp', @json($booking->pemesan_telp));
        sessionStorage.setItem('res_email', @json($booking->pemesan_email));
        sessionStorage.setItem('res_tamu', @json($booking->nama_tamu));
        sessionStorage.setItem('res_total', @json($formattedBookingTotal));
        sessionStorage.setItem('res_malam', @json((string) $booking->malam));
        sessionStorage.setItem('res_payment_method', @json($booking->metode_pembayaran));
    @endif

    const sidebarJudulEl = document.getElementById('dynSidebarJudul');
    if (sidebarJudulEl && (sidebarJudulEl.textContent.trim() === '' || sidebarJudulEl.textContent.trim() === '-')) {
        const storedJudul = sessionStorage.getItem('res_judul');
        if (storedJudul) {
            sidebarJudulEl.textContent = storedJudul;
        }
    }

    let seconds = {{ max(0, (int) ($remainingSeconds ?? 1800)) }};
    const timerEl = document.getElementById('countdownTimer');
    const renderClock = () => {
        if (!timerEl) return;
        const m = String(Math.floor(seconds / 60)).padStart(2, '0');
        const s = String(seconds % 60).padStart(2, '0');
        timerEl.textContent = '00:' + m + ':' + s;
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

(function mountMidtransSnapEmbed() {
    const target = document.getElementById('midtrans-snap-embed');
    const loadingEl = document.getElementById('snap-embed-loading');
    const snapToken = @json($paymentData['snap_token'] ?? null);
    if (!target || !snapToken) return;

    let attempts = 0;
    const tryEmbed = () => {
        attempts++;
        if (window.snap && typeof window.snap.embed === 'function') {
            try {
                if (loadingEl) loadingEl.style.display = 'none';
                window.snap.embed(snapToken, {
                    embedId: 'midtrans-snap-embed',
                    onSuccess: function () {
                        cekStatusPembayaran(null);
                    },
                    onPending: function () {
                        cekStatusPembayaran(null);
                    },
                    onError: function () {
                        cekStatusPembayaran(null);
                    },
                    onClose: function () {}
                });
                return;
            } catch (err) {
                if (window.snap && typeof window.snap.pay === 'function') {
                    window.snap.pay(snapToken, {
                        onSuccess: function () { cekStatusPembayaran(null); },
                        onPending: function () { cekStatusPembayaran(null); },
                        onError: function () { cekStatusPembayaran(null); }
                    });
                    return;
                }
                if (loadingEl) {
                    loadingEl.style.display = 'block';
                    loadingEl.textContent = 'Gagal memuat tampilan Midtrans otomatis. Silakan klik tautan di bawah untuk membuka halaman pembayaran.';
                }
                return;
            }
        }
        if (attempts < 40) {
            setTimeout(tryEmbed, 200);
        } else if (loadingEl) {
            loadingEl.textContent = 'Tampilan Midtrans membutuhkan waktu lebih lama. Klik tautan resmi Midtrans di bawah untuk melanjutkan.';
        }
    };

    tryEmbed();
})();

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

document.addEventListener('click', function (e) {
    const copyBtn = e.target.closest('[data-copy-target]');
    if (copyBtn) {
        copyText(copyBtn.dataset.copyTarget);
        return;
    }

    const instBtn = e.target.closest('[data-inst-toggle]');
    if (instBtn) {
        toggleInst(instBtn);
        return;
    }

    const checkBtn = e.target.closest('[data-check-payment]');
    if (checkBtn) {
        cekStatusPembayaran(checkBtn);
    }
});

document.querySelectorAll('img[data-hide-on-error]').forEach(function (img) {
    img.addEventListener('error', function () {
        this.classList.add('hidden');
    });
});
</script>
