@php
    $partners = [
        ['file'=>'bsi.webp',     'name'=>'BSI',          'hClass'=>'h-[30px]'],
        ['file'=>'cimb.svg',     'name'=>'CIMB Niaga',   'hClass'=>'h-[24px]'],
        ['file'=>'qris.webp',    'name'=>'QRIS',         'hClass'=>'h-[26px]'],
        ['file'=>'bni.webp',     'name'=>'BNI',          'hClass'=>'h-[24px]'],
        ['file'=>'bri.webp',     'name'=>'BRI',          'hClass'=>'h-[25px]'],
        ['file'=>'gopay.webp',   'name'=>'GoPay',        'hClass'=>'h-[26px]'],
        ['file'=>'mandiri.webp', 'name'=>'Bank Mandiri', 'hClass'=>'h-[28px]'],
        ['file'=>'permata.svg',  'name'=>'PermataBank',  'hClass'=>'h-[26px]'],
    ];
@endphp
<section id="partner-pembayaran" class="partner-pembayaran-section relative z-0 py-16 overflow-x-clip bg-[#F8EDD8]">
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

        <div class="marquee-wrapper partner-marquee-mask">
            <div class="marquee-track marquee-row1 flex flex-row flex-nowrap items-center gap-10 w-max">
                @foreach ([1, 2] as $c)
                    @foreach ($partners as $p)
                        @php
                            $logoPath = 'images/partner-pembayaran/'.$p['file'];
                            $logoVer = 'r' . substr(md5((string) (@filemtime(public_path($logoPath)) ?: '20261217')), 0, 8);
                        @endphp
                        <div class="shrink-0 flex items-center justify-center h-[44px] px-1" title="{{ $p['name'] }}">
                            <img loading="lazy" decoding="async"
                                 src="{{ asset($logoPath) }}?v={{ $logoVer }}"
                                 alt="{{ $p['name'] }}"
                                 draggable="false"
                                 class="block w-auto max-w-[140px] object-contain opacity-85 hover:opacity-100 transition-opacity select-none {{ $p['hClass'] }}">
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</section>
