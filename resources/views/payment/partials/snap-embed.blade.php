<div class="snap-embed-box">
    <div id="snap-embed-loading" class="snap-embed-loading">
        Memuat kode pembayaran resmi Midtrans ({{ $channelLabel ?? 'Midtrans' }})...
    </div>
    <div id="midtrans-snap-embed" class="snap-embed-target"></div>
    @if(!empty($paymentData['redirect_url']))
        <div class="snap-embed-fallback">
            <span>Halaman pembayaran tidak termuat?</span>
            <a href="{{ $paymentData['redirect_url'] }}" target="_blank" rel="noopener noreferrer">
                Buka halaman resmi Midtrans di tab baru →
            </a>
        </div>
    @endif
</div>
