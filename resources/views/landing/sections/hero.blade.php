@php
    $blankGif = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
@endphp
<section id="hero" class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4" style="margin-bottom: 1rem;">
    <!-- Ornamen Batik -->
    <div class="absolute -top-6 -left-6 opacity-50 pointer-events-none w-32 md:w-48 rotate-12 z-0" aria-hidden="true">
        <img loading="lazy" decoding="async" width="192" height="99" src="{{ asset('images/assets_lain/batik.webp') }}" alt="">
    </div>
    <div class="absolute top-100 -right-8 opacity-40 pointer-events-none w-32 md:w-52 -rotate-12 scale-x-[-1] z-0" aria-hidden="true">
        <img loading="lazy" decoding="async" width="208" height="107" src="{{ asset('images/assets_lain/batik.webp') }}" alt="">
    </div>

    <!-- Hero Content Wrapper -->
    <div class="relative w-full flex flex-col items-center">
        <!-- Carousel Container -->
        <div class="relative w-full h-[400px] md:h-[420px] md:rounded-[1.8rem] rounded-[1rem] overflow-hidden shadow-2xl group z-10">
            <!-- Carousel Images: Slide #1 is LCP with responsive mobile/desktop crop; Slides #2 & #3 hydrate progressively -->
            <div id="hero-carousel" class="relative w-full h-full bg-[#2c382c]">
                <picture class="slide-item absolute inset-0 w-full h-full transition-opacity duration-1000 opacity-100" data-hydrated="1">
                    <source media="(max-width: 640px)" srcset="{{ asset('images/landing/hero-a-mobile.webp') }}" width="600" height="560">
                    <img src="{{ asset('images/landing/hero-a-1440.webp') }}"
                         srcset="{{ asset('images/landing/hero-a-1024.webp') }} 1024w, {{ asset('images/landing/hero-a-1440.webp') }} 1440w"
                         sizes="(max-width: 1024px) 95vw, 1280px"
                         alt="Glamping Tepi Sungai Landeuh Village Riverside Bogor - Pemandangan Alam Asri"
                         width="1440" height="576" fetchpriority="high" decoding="sync"
                         class="w-full h-full object-cover object-bottom">
                </picture>
                <picture class="slide-item absolute inset-0 w-full h-full transition-opacity duration-1000 opacity-0">
                    <source media="(max-width: 640px)" data-srcset="{{ asset('images/landing/hero-b-mobile.webp') }}" width="600" height="560">
                    <img src="{{ $blankGif }}"
                         data-src="{{ asset('images/landing/hero-b-1440.webp') }}"
                         data-srcset="{{ asset('images/landing/hero-b-1024.webp') }} 1024w, {{ asset('images/landing/hero-b-1440.webp') }} 1440w"
                         sizes="(max-width: 1024px) 95vw, 1280px"
                         alt="Kabin Kayu dan Villa Industrial Tepi Sungai Landeuh Village Bogor"
                         width="1440" height="576" decoding="async"
                         class="w-full h-full object-cover">
                </picture>
                <picture class="slide-item absolute inset-0 w-full h-full transition-opacity duration-1000 opacity-0">
                    <source media="(max-width: 640px)" data-srcset="{{ asset('images/landing/hero-c-mobile.webp') }}" width="600" height="560">
                    <img src="{{ $blankGif }}"
                         data-src="{{ asset('images/landing/hero-c-1440.webp') }}"
                         data-srcset="{{ asset('images/landing/hero-c-1024.webp') }} 1024w, {{ asset('images/landing/hero-c-1440.webp') }} 1440w"
                         sizes="(max-width: 1024px) 95vw, 1280px"
                         alt="Suasana Penginapan Riverside dan Area Api Unggun Landeuh Village Bogor"
                         width="1440" height="576" decoding="async"
                         class="w-full h-full object-cover object-bottom">
                </picture>
            </div>

            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>

            <div class="absolute bottom-20 md:bottom-24 left-0 w-full px-6 md:px-14 text-white">
                <h1 class="text-3xl md:text-[2.8rem] font-bold mb-3 md:mb-4 max-w-4xl leading-tight">Glamping Tepi Sungai di Bogor: Udara Sejuk &amp; Suasana Asri Pegunungan</h1>
                <p class="text-base md:text-xl text-gray-100 font-medium tracking-wide">Penginapan kabin kayu &amp; villa industrial yang nyaman di Landeuh Village Riverside</p>
            </div>
        </div>

        <!-- Search Panel -->
        <div class="w-[95%] lg:w-[95%] max-w-[94%] z-20 -mt-10 md:-mt-16 relative">
            <div class="grid grid-cols-2 md:flex md:flex-row items-stretch justify-between gap-3 md:gap-2 md:bg-white/80 md:backdrop-blur-xl md:rounded-[1.5rem] md:shadow-xl md:p-3 md:border md:border-white/50">

                <!-- Jenis Akomodasi -->
                <div class="col-span-1 order-1 md:order-1 flex-1 w-full px-3 md:px-5 py-3 md:py-4 bg-white md:bg-transparent rounded-xl md:rounded-none shadow-md md:shadow-none border border-gray-100 md:border-0 md:border-r md:border-gray-300 relative" id="akomodasiPickerContainer">
                    <label class="block text-xs md:text-sm font-semibold text-gray-800 mb-1">Jenis Akomodasi</label>
                    <div class="relative cursor-pointer" id="akomodasiPickerTrigger">
                        <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                            </svg>
                        </div>
                        <div class="w-full pl-8 pr-8 py-1 md:py-2 text-sm md:text-base text-gray-600 select-none truncate" id="akomodasiPickerLabel">
                            Semua Akomodasi
                        </div>
                        <div class="absolute inset-y-0 right-0 flex items-center pointer-events-none text-gray-400 transition-transform duration-300" id="akomodasiPickerChevron">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </div>

                    <div class="absolute top-[calc(100%+0.5rem)] left-0 w-full lg:min-w-[220px] bg-white rounded-xl shadow-[0_15px_40px_-10px_rgba(0,0,0,0.2)] border border-gray-100 py-2 opacity-0 invisible translate-y-[-10px] transition-[opacity,transform] duration-300 ease-out z-50" id="akomodasiPickerDropdown">
                        <div class="flex flex-col">
                            <button type="button" class="akomodasi-opt w-full text-left px-5 py-3 hover:bg-blue-600 hover:text-white text-gray-700 text-sm md:text-base font-medium cursor-pointer" data-value="Semua Akomodasi">Semua Akomodasi</button>
                            <button type="button" class="akomodasi-opt w-full text-left px-5 py-3 hover:bg-blue-600 hover:text-white text-gray-700 text-sm md:text-base font-medium cursor-pointer" data-value="Cabin">Cabin</button>
                            <button type="button" class="akomodasi-opt w-full text-left px-5 py-3 hover:bg-blue-600 hover:text-white text-gray-700 text-sm md:text-base font-medium cursor-pointer" data-value="Rumah Industrial">Rumah Industrial</button>
                            <button type="button" class="akomodasi-opt w-full text-left px-5 py-3 hover:bg-blue-600 hover:text-white text-gray-700 text-sm md:text-base font-medium cursor-pointer" data-value="Glamping">Glamping</button>
                        </div>
                    </div>
                    <input type="hidden" name="jenis_akomodasi" id="jenisAkomodasiInput" value="Semua Akomodasi">
                </div>

                <!-- Tanggal Check-in & Check-out -->
                <div class="col-span-2 order-3 md:order-2 flex-[1.5] w-full px-5 py-4 bg-white md:bg-transparent rounded-xl md:rounded-none shadow-md md:shadow-none border border-gray-100 md:border-0 md:border-r md:border-gray-300">
                    <label for="dateRangePicker" class="block text-xs md:text-sm font-semibold text-gray-800 mb-1">Tanggal Check-in &amp; Check-out</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </div>
                        <input type="text" id="dateRangePicker" readonly class="w-full pl-8 pr-4 py-1 md:py-2 bg-transparent text-sm md:text-base text-gray-600 outline-none cursor-pointer placeholder-gray-500" placeholder="Pilih tanggal">
                    </div>
                </div>

                <!-- Tamu -->
                <div class="col-span-1 order-2 md:order-3 flex-1 w-full px-3 md:px-5 py-3 md:py-4 bg-white md:bg-transparent rounded-xl md:rounded-none shadow-md md:shadow-none border border-gray-100 md:border-0 md:border-r md:border-gray-300 relative" id="guestPickerContainer">
                    <label class="block text-xs md:text-sm font-semibold text-gray-800 mb-1">Tamu &amp; Kamar</label>
                    <div class="relative cursor-pointer" id="guestPickerTrigger">
                        <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                        </div>
                        <div class="w-full pl-8 pr-8 py-1 md:py-2 text-sm md:text-base text-gray-600 select-none truncate" id="guestPickerLabel">
                            2 Tamu
                        </div>
                        <div class="absolute inset-y-0 right-0 flex items-center pointer-events-none text-gray-400 transition-transform duration-300" id="guestPickerChevron">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>
                    </div>

                    <div class="absolute top-[calc(100%+0.5rem)] left-0 md:right-0 mt-2 w-full lg:min-w-[320px] bg-white rounded-xl shadow-[0_15px_40px_-10px_rgba(0,0,0,0.2)] border border-gray-100 py-4 px-4 hidden z-50 md:left-auto" id="guestPickerDropdown">
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold text-gray-800">Tamu</span>
                                <div class="flex items-center gap-3">
                                    <button type="button" id="btn-min-dewasa" aria-label="Kurangi jumlah tamu" class="w-8 h-8 flex items-center justify-center rounded-full border border-gray-300 text-gray-500 hover:bg-gray-50 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" /></svg>
                                    </button>
                                    <span class="text-sm font-semibold w-4 text-center" id="val-dewasa">2</span>
                                    <button type="button" id="btn-plus-dewasa" aria-label="Tambah jumlah tamu" class="w-8 h-8 flex items-center justify-center rounded-full border border-[#3a523a] text-[#3a523a] hover:bg-[#3a523a]/10 cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-2 text-right border-t border-gray-100 pt-3">
                                <button type="button" id="btn-selesai-guest" class="text-sm font-bold text-[#3a523a] hover:text-[#2c402c] cursor-pointer">Selesai</button>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="dewasa" id="heroDewasaInput" value="2">
                </div>

                <!-- Tombol Cari -->
                <div class="col-span-2 order-4 md:order-4 w-full md:w-auto mt-2 md:mt-0 md:px-4 flex items-center justify-center">
                    <button type="button" id="btnCariHero" class="w-full md:w-auto bg-[#3a523a] hover:bg-[#2c402c] text-white font-bold px-10 py-4 md:py-3.5 rounded-xl flex items-center justify-center gap-2 shadow-lg text-lg cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        Cari
                    </button>
                </div>

            </div>
        </div>
    </div>
</section>
