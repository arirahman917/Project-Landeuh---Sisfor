@php
    $partners = [
        ['file'=>'bsi.png',     'name'=>'BSI',          'h'=>30],
        ['file'=>'cimb.svg',    'name'=>'CIMB Niaga',   'h'=>24],
        ['file'=>'qris.png',    'name'=>'QRIS',         'h'=>26],
        ['file'=>'bni.png',     'name'=>'BNI',          'h'=>24],
        ['file'=>'bri.png',     'name'=>'BRI',          'h'=>25],
        ['file'=>'gopay.png',   'name'=>'GoPay',        'h'=>26],
        ['file'=>'mandiri.png', 'name'=>'Bank Mandiri', 'h'=>28],
        ['file'=>'permata.svg', 'name'=>'PermataBank',  'h'=>26],
    ];
@endphp
<section id="partner-pembayaran" class="partner-pembayaran-section relative z-0 py-16 overflow-x-clip" style="background-color: #F8EDD8;">
    <div class="relative z-10 max-w-6xl mx-auto px-6">
        <div class="text-center mb-10" data-partner-heading>
            <h2 class="font-sans text-3xl md:text-4xl font-bold text-[#2C1810] tracking-tight mb-2">
                Partner Pembayaran
            </h2>
            <div class="flex items-center justify-center gap-3">
                <span class="pline block h-px w-12 bg-[#B5793A] origin-right"></span>
                <span class="text-[#B5793A] text-sm">✦</span>
                <span class="pline-r block h-px w-12 bg-[#B5793A] origin-left"></span>
            </div>
            <p class="text-xs md:text-sm text-stone-500 mt-2">Mendukung berbagai metode pembayaran instan, aman, dan terpercaya</p>
        </div>

        <div class="marquee-wrapper" style="overflow:hidden; -webkit-mask-image:linear-gradient(to right,transparent 0%,black 7%,black 93%,transparent 100%); mask-image:linear-gradient(to right,transparent 0%,black 7%,black 93%,transparent 100%);">
            <div class="marquee-track marquee-row1 flex flex-row flex-nowrap items-center gap-10 w-max">
                @foreach ([1, 2] as $c)
                    @foreach ($partners as $p)
                        @php $logoPath = 'images/partner-pembayaran/'.$p['file']; @endphp
                        <div class="shrink-0 flex items-center justify-center h-[44px] px-1" title="{{ $p['name'] }}">
                            <img loading="lazy" decoding="async"
                                 src="{{ asset($logoPath) }}?v={{ @filemtime(public_path($logoPath)) ?: '20261207' }}"
                                 alt="{{ $p['name'] }}"
                                 draggable="false"
                                 style="height: {{ $p['h'] }}px; width: auto;"
                                 class="block max-w-[140px] object-contain opacity-85 hover:opacity-100 transition-opacity select-none">
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</section>
