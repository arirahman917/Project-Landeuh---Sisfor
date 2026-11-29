@php
    $items = [
        [
            'label' => 'Cabin',
            'image' => asset('images/landing/jelajahi-cabin.webp'),
            'href'  => '/akomodasi?jenis=Cabin',
        ],
        [
            'label' => 'Rumah Industrial',
            'image' => asset('images/landing/jelajahi-industrial.webp'),
            'href'  => '/akomodasi?jenis=Rumah Industrial',
        ],
        [
            'label' => 'Glamping',
            'image' => asset('images/landing/jelajahi-glamping.webp'),
            'href'  => '/akomodasi?jenis=Glamping',
        ],
        [
            'label' => 'Paket Corporate',
            'image' => asset('images/landing/jelajahi-corporate.webp'),
            'href'  => '/paket-corporate',
        ],
    ];
@endphp
<section class="jelajahi-section relative py-20" style="background-color: #F5EDD8;">
    <div class="absolute inset-0 pointer-events-none select-none z-0" aria-hidden="true">
        <img loading="lazy" decoding="async" width="208" height="107" src="{{ asset('images/assets_lain/batik.webp') }}" alt=""
             class="absolute top-0 left-0 w-52 opacity-40 -translate-x-6 -translate-y-6 rotate-[-12deg]">
        <img loading="lazy" decoding="async" width="192" height="99" src="{{ asset('images/assets_lain/batik.webp') }}" alt=""
             class="absolute bottom-0 left-0 w-48 opacity-40 -translate-x-4 translate-y-4 rotate-[8deg]">
        <img loading="lazy" decoding="async" width="208" height="107" src="{{ asset('images/assets_lain/batik.webp') }}" alt=""
             class="absolute top-0 right-0 w-52 opacity-40 translate-x-6 -translate-y-6 rotate-[12deg] scale-x-[-1]">
        <img loading="lazy" decoding="async" width="192" height="99" src="{{ asset('images/assets_lain/batik.webp') }}" alt=""
             class="absolute bottom-0 right-0 w-48 opacity-40 translate-x-4 translate-y-4 rotate-[-8deg] scale-x-[-1]">
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-8">
        <div class="flex flex-col md:flex-row items-center md:items-center gap-10 md:gap-16">
            <div class="jelajahi-title-wrap flex-shrink-0 text-center md:text-left" data-jelajahi-title>
                <h2 class="jelajahi-heading font-sans text-5xl md:text-6xl font-bold text-[#2C1810] leading-tight tracking-tight">
                    Jelajahi
                </h2>
                <div class="mt-4 flex items-center gap-2 justify-center md:justify-start">
                    <span class="jelajahi-line block h-0.5 w-10 bg-[#B5793A] origin-left"></span>
                    <span class="text-[#B5793A] text-base">✦</span>
                </div>
            </div>

            <div class="relative w-full md:w-auto flex-1 min-w-0">
                <div id="jelajahiCards" class="jelajahi-cards flex gap-5 overflow-x-auto overflow-y-hidden pb-4 pt-1 snap-x snap-mandatory w-full scroll-smooth select-none cursor-grab active:cursor-grabbing">
                    @foreach ($items as $item)
                        <a href="{{ $item['href'] }}"
                           class="jelajahi-card group relative flex-shrink-0 snap-center w-[220px] md:w-[240px] h-[200px] md:h-[220px] rounded-2xl overflow-hidden cursor-pointer shadow-md hover:shadow-xl"
                           data-jelajahi-card>
                            <img loading="lazy" decoding="async" width="240" height="220" src="{{ $item['image'] }}"
                                 alt="{{ $item['label'] }} Landeuh Village Riverside - Glamping Tepi Sungai Bogor"
                                 class="absolute inset-0 w-full h-full object-cover scale-100 group-hover:scale-105 transition-transform duration-500 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent group-hover:from-black/70"></div>
                            <div class="absolute bottom-0 left-0 right-0 px-4 pb-4 text-center">
                                <span class="jelajahi-label block font-sans text-white text-lg font-semibold drop-shadow-md tracking-wide translate-y-0 group-hover:-translate-y-1 transition-transform duration-300">
                                    {{ $item['label'] }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
