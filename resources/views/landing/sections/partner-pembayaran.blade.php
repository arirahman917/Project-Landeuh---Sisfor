@php
    $row1 = [
        ['file'=>'bsi.png',           'name'=>'BSI',                'w'=>100, 'h'=>38],
        ['file'=>'cimb.svg',          'name'=>'CIMB Niaga',         'w'=>120, 'h'=>34],
        ['file'=>'webp/qris.webp',    'name'=>'GoPay Dynamic QRIS', 'w'=>52,  'h'=>36],
        ['file'=>'webp/bni.webp',     'name'=>'BNI',                'w'=>74,  'h'=>25],
        ['file'=>'webp/bri.webp',     'name'=>'BRI',                'w'=>105, 'h'=>38],
        ['file'=>'webp/gopay.webp',   'name'=>'GoPay',              'w'=>105, 'h'=>38],
        ['file'=>'webp/mandiri.webp', 'name'=>'Bank Mandiri',       'w'=>108, 'h'=>38],
        ['file'=>'permata.svg',       'name'=>'PermataBank',        'w'=>120, 'h'=>34],
    ];
    $row2 = [
        ['file'=>'webp/mandiri.webp', 'name'=>'Bank Mandiri',       'w'=>108, 'h'=>38],
        ['file'=>'permata.svg',       'name'=>'PermataBank',        'w'=>120, 'h'=>34],
        ['file'=>'webp/gopay.webp',   'name'=>'GoPay',              'w'=>105, 'h'=>38],
        ['file'=>'webp/bri.webp',     'name'=>'BRI',                'w'=>105, 'h'=>38],
        ['file'=>'webp/bni.webp',     'name'=>'BNI',                'w'=>74,  'h'=>25],
        ['file'=>'webp/qris.webp',    'name'=>'GoPay Dynamic QRIS', 'w'=>52,  'h'=>36],
        ['file'=>'cimb.svg',          'name'=>'CIMB Niaga',         'w'=>120, 'h'=>34],
        ['file'=>'bsi.png',           'name'=>'BSI',                'w'=>100, 'h'=>38],
    ];
@endphp
<section id="partner-pembayaran" class="partner-pembayaran-section relative py-16 overflow-hidden" style="background-color: #F8EDD8;">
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

        <div class="marquee-wrapper" style="overflow:hidden; margin-bottom:20px; -webkit-mask-image:linear-gradient(to right,transparent 0%,black 7%,black 93%,transparent 100%); mask-image:linear-gradient(to right,transparent 0%,black 7%,black 93%,transparent 100%);">
            <div class="marquee-track marquee-row1 flex flex-row flex-nowrap items-center gap-10 w-max">
                @foreach ([1, 2] as $c)
                    @foreach ($row1 as $p)
                        <div class="shrink-0 flex items-center justify-center w-[120px] h-[40px]" title="{{ $p['name'] }}">
                            <img loading="lazy" decoding="async" width="{{ $p['w'] }}" height="{{ $p['h'] }}"
                                 src="{{ asset('images/partner-pembayaran/'.$p['file']) }}"
                                 alt="{{ $p['name'] }}"
                                 draggable="false"
                                 class="block max-w-full max-h-[36px] w-auto h-auto object-contain opacity-80 hover:opacity-100 transition-opacity select-none">
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>

        <div class="marquee-wrapper" style="overflow:hidden; -webkit-mask-image:linear-gradient(to right,transparent 0%,black 7%,black 93%,transparent 100%); mask-image:linear-gradient(to right,transparent 0%,black 7%,black 93%,transparent 100%);">
            <div class="marquee-track marquee-row2 flex flex-row flex-nowrap items-center gap-10 w-max">
                @foreach ([1, 2] as $c)
                    @foreach ($row2 as $p)
                        <div class="shrink-0 flex items-center justify-center w-[120px] h-[40px]" title="{{ $p['name'] }}">
                            <img loading="lazy" decoding="async" width="{{ $p['w'] }}" height="{{ $p['h'] }}"
                                 src="{{ asset('images/partner-pembayaran/'.$p['file']) }}"
                                 alt="{{ $p['name'] }}"
                                 draggable="false"
                                 class="block max-w-full max-h-[36px] w-auto h-auto object-contain opacity-80 hover:opacity-100 transition-opacity select-none">
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</section>
