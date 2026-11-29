@php
    $blankGif = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
    $segments = ['Tepi Sungai', 'Cabin & Rumah Industrial', 'Glamping', 'Paket Corporate', 'Kedai'];
    $tentangAlts = [
        1 => 'Penginapan Tepi Sungai Asri Landeuh Village Riverside Bogor',
        2 => 'Kabin Kayu dan Rumah Industrial Landeuh Village Bogor',
        3 => 'Tenda Glamping VIP Mewah Tepi Sungai Bogor',
        4 => 'Paket Gathering Corporate Kantor dan Outbound Landeuh Village',
        5 => 'Kedai Wangun Suasana Santai Tepi Sungai Landeuh Village',
    ];
@endphp
<section id="tentang-container" class="relative w-full h-[400vh] bg-[#F8EDD8]">
    <div id="tentang" class="sticky top-0 h-screen w-full overflow-hidden flex flex-col justify-center py-16 md:py-24">

        <div class="absolute top-10 md:top-20 left-4 md:left-20 opacity-50 pointer-events-none w-32 md:w-48 rotate-[15deg] z-0" aria-hidden="true">
            <img loading="lazy" decoding="async" width="192" height="99" src="{{ asset('images/assets_lain/batik.webp') }}" alt="">
        </div>
        <div class="absolute top-24 md:top-36 left-1/3 opacity-40 pointer-events-none w-28 md:w-40 hidden md:block -rotate-[15deg] z-0" aria-hidden="true">
            <img loading="lazy" decoding="async" width="160" height="82" src="{{ asset('images/assets_lain/batik.webp') }}" alt="">
        </div>
        <div class="absolute bottom-10 right-4 md:right-20 opacity-40 pointer-events-none w-32 md:w-48 rotate-[180deg] z-0" aria-hidden="true">
            <img loading="lazy" decoding="async" width="192" height="99" src="{{ asset('images/assets_lain/batik.webp') }}" alt="">
        </div>

        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 relative flex flex-col z-10 justify-center">
            <div class="flex flex-col justify-center">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 md:gap-10 lg:gap-16 items-center w-full">
                    <div class="flex flex-col justify-center">
                        <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-gray-900 mb-2 md:mb-3 tracking-tight leading-tight">
                            Tentang Akomodasi
                        </h2>
                        <div class="flex items-center gap-2 mb-5 md:mb-7 justify-start" aria-hidden="true">
                            <span class="block h-0.5 w-10 bg-[#B5793A] rounded-full"></span>
                            <svg class="w-3 h-3 shrink-0 select-none" viewBox="0 0 24 24" fill="#B5793A" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
                            </svg>
                        </div>

                        <div class="relative h-36 md:h-40 lg:h-44 w-full">
                            <div class="tentang-text-item absolute inset-0 transition-[opacity,transform] duration-700 opacity-100 translate-y-0" id="tentang-text-1">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-2 md:mb-3">Vila &amp; Penginapan di Pinggir Sungai</h3>
                                <p class="text-sm md:text-base text-gray-700 leading-relaxed max-w-lg font-medium">
                                    Landeuh Village Riverside menghadirkan pengalaman menginap tepi sungai dan vila di pinggir sungai Bogor yang tenang, asri, dan sejuk di kawasan Babakan Madang, dekat dengan alam pegunungan.
                                </p>
                            </div>
                            <div class="tentang-text-item absolute inset-0 transition-[opacity,transform] duration-700 opacity-0 translate-y-6 pointer-events-none" id="tentang-text-2">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-2 md:mb-3">Cabin Kayu &amp; Rumah Industrial Bogor</h3>
                                <p class="text-sm md:text-base text-gray-700 leading-relaxed max-w-lg font-medium">
                                    Pilihan cabin bogor berkonsep kayu alami estetik dan rumah industrial modern yang luas. Sangat ideal untuk staycation, liburan santai, dan tempat acara keluarga di Bogor.
                                </p>
                            </div>
                            <div class="tentang-text-item absolute inset-0 transition-[opacity,transform] duration-700 opacity-0 translate-y-6 pointer-events-none" id="tentang-text-3">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-2 md:mb-3">Glamping Mewah &amp; Kemah Tepi Sungai</h3>
                                <p class="text-sm md:text-base text-gray-700 leading-relaxed max-w-lg font-medium">
                                    Nikmati sensasi arena glamping keluarga dan kemah mewah dengan fasilitas lengkap di pinggir aliran sungai jernih. Tempat glamping di Bogor yang nyaman, aman, dan ramah anak.
                                </p>
                            </div>
                            <div class="tentang-text-item absolute inset-0 transition-[opacity,transform] duration-700 opacity-0 translate-y-6 pointer-events-none" id="tentang-text-4">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-2 md:mb-3">Paket Corporate &amp; Gathering Kantor</h3>
                                <p class="text-sm md:text-base text-gray-700 leading-relaxed max-w-lg font-medium">
                                    Tersedia paket glamping dan paket corporate khusus tempat kegiatan gathering kantor, outing instansi, komunitas, maupun reuni, lengkap dengan akomodasi, konsumsi 3x makan, dan area api unggun outdoor.
                                </p>
                            </div>
                            <div class="tentang-text-item absolute inset-0 transition-[opacity,transform] duration-700 opacity-0 translate-y-6 pointer-events-none" id="tentang-text-5">
                                <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-2 md:mb-3">Kedai Wangun Tepi Sungai</h3>
                                <p class="text-sm md:text-base text-gray-700 leading-relaxed max-w-lg font-medium">
                                    Bersantai menikmati sajian hidangan lezat dan kopi hangat di pinggir aliran sungai yang asri dengan gemercik suara air pegunungan yang menenangkan.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="relative h-[240px] md:h-[300px] lg:h-[380px] w-full rounded-2xl md:rounded-3xl overflow-hidden shadow-2xl group bg-[#e5dcc6]">
                        @foreach ($tentangAlts as $num => $alt)
                            @if ($num === 1)
                                <img loading="lazy" decoding="async" width="760" height="480" id="tentang-img-1"
                                     src="{{ asset('images/landing/tentang-1-lg.webp') }}"
                                     srcset="{{ asset('images/landing/tentang-1-sm.webp') }} 560w, {{ asset('images/landing/tentang-1-lg.webp') }} 760w"
                                     sizes="(max-width: 768px) 92vw, 600px"
                                     alt="{{ $alt }}"
                                     class="tentang-img-item absolute inset-0 w-full h-full object-cover transition-[opacity,transform] duration-1000 opacity-100 scale-100"
                                     data-hydrated="1">
                            @else
                                <img loading="lazy" decoding="async" width="760" height="480" id="tentang-img-{{ $num }}"
                                     src="{{ $blankGif }}"
                                     data-src="{{ asset("images/landing/tentang-{$num}-lg.webp") }}"
                                     data-srcset="{{ asset("images/landing/tentang-{$num}-sm.webp") }} 480w, {{ asset("images/landing/tentang-{$num}-lg.webp") }} 760w"
                                     sizes="(max-width: 768px) 92vw, 600px"
                                     alt="{{ $alt }}"
                                     class="tentang-img-item absolute inset-0 w-full h-full object-cover transition-[opacity,transform] duration-1000 opacity-0 scale-105">
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="w-full mt-6 md:mt-10">
                    <div class="flex w-full gap-1 sm:gap-2 md:gap-4 justify-between items-start pb-2">
                        @foreach ($segments as $i => $label)
                        <div class="tentang-segment flex-1 min-w-0 cursor-pointer select-none group"
                             data-segment="{{ $i }}"
                             onclick="window._tentangTimeline?.jumpTo({{ $i }})">
                            <div class="w-full h-[2px] md:h-[3px] bg-[#d5cebd] relative overflow-hidden mb-1.5 md:mb-2 rounded-full">
                                <div class="tentang-progress-bar absolute top-0 left-0 w-full h-full bg-[#1b1b18] rounded-full origin-left"
                                     id="tentang-progress-{{ $i + 1 }}"
                                     style="transform: scaleX(0);"></div>
                            </div>
                            <span class="tentang-seg-label text-[9px] sm:text-[10px] md:text-sm block text-center md:text-left leading-tight tracking-tighter sm:tracking-normal group-hover:text-gray-600 {{ $i === 0 ? 'text-[#1b1b18] font-bold' : 'text-gray-400 font-medium' }}"
                                  id="tentang-label-{{ $i + 1 }}">
                                {{ $label }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
