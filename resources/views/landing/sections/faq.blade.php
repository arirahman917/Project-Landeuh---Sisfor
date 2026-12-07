@php
    $faqs = [
        [
            'q' => 'Di mana lokasi Landeuh Village Riverside dan kapan waktu check-in?',
            'a' => 'Landeuh Village Riverside berlokasi di Karang Tengah, Babakan Madang, Kabupaten Bogor. Lokasi glamping dan villa di pinggir sungai ini sangat asri dan sejuk. Waktu check-in dimulai pukul 14.00 – 21.00 WIB dan check-out maksimal pukul 12.00 WIB.',
        ],
        [
            'q' => 'Jenis penginapan apa saja yang tersedia di Landeuh Village Riverside Glamping & Villa?',
            'a' => 'Kami menyediakan pilihan penginapan glamping mewah, glamping kayu tepi sungai, cabin bogor bernuansa alam, serta rumah industrial modern yang nyaman. Setiap unit dirancang dekat aliran sungai alami dengan fasilitas lengkap.',
        ],
        [
            'q' => 'Apakah Landeuh Village cocok untuk glamping keluarga dan tempat acara keluarga di Bogor?',
            'a' => 'Sangat cocok! Landeuh Village merupakan arena glamping keluarga di Bogor yang ramah anak dan aman untuk bermain air di sungai. Area yang luas menjadikannya tempat acara keluarga di Bogor yang favorit untuk liburan santai, arisan, maupun staycation.',
        ],
        [
            'q' => 'Apakah tersedia paket gathering kantor, outbound, atau paket corporate?',
            'a' => 'Tentu. Landeuh Village Riverside menyediakan paket corporate dan paket glamping khusus tempat kegiatan gathering kantor, outing perusahaan, komunitas, dan retret. Paket sudah lengkap dengan akomodasi, konsumsi 3 kali makan, perlengkapan BBQ, dan area api unggun di pinggir sungai.',
        ],
        [
            'q' => 'Apa saja daya tarik dan fasilitas penginapan tepi sungai di sini?',
            'a' => 'Daya tarik utama adalah penginapan di pinggir sungai dengan suasana alam sejuk dan udara pegunungan. Fasilitas yang tersedia meliputi akses langsung bermain air di sungai, perlengkapan BBQ, area api unggun, area bermain anak, Kedai Wangun, dan area parkir gratis.',
        ],
        [
            'q' => 'Bagaimana cara glamping booking di Landeuh Village Riverside?',
            'a' => 'Proses glamping booking dapat dilakukan langsung secara online melalui website resmi landeuhvillage.com. Anda dapat mengecek jadwal ketersediaan unit glamping keren dan cabin secara realtime dengan proses reservasi yang mudah dan aman.',
        ],
    ];
@endphp
<section class="faq-section relative z-[5] py-16 md:py-20" id="faq" style="background-color: #F5EDD8;">
    <div class="absolute inset-0 pointer-events-none select-none z-0" aria-hidden="true">
        <img loading="lazy" decoding="async" width="328" height="169" src="{{ asset('images/assets_lain/batik.webp') }}" alt=""
             class="absolute top-100 -right-45 w-82 opacity-40 translate-x-6 -translate-y-4 rotate-[12deg] scale-x-[-1]">
        <img loading="lazy" decoding="async" width="176" height="90" src="{{ asset('images/assets_lain/batik.webp') }}" alt=""
             class="absolute bottom-0 left-0 w-44 opacity-40 -translate-x-4 translate-y-4 rotate-[6deg]">
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6">
        <div class="flex flex-col md:flex-row gap-12 md:gap-16 items-start">
            <div class="md:w-72 flex-shrink-0 md:sticky md:top-28" data-faq-heading>
                <h2 class="faq-title font-sans text-3xl md:text-4xl font-bold text-[#2C1810] leading-tight">
                    Pertanyaan yang Sering Diajukan
                </h2>
                <div class="mt-5 flex items-center gap-2">
                    <span class="faq-line block h-0.5 w-10 bg-[#B5793A] origin-left"></span>
                    <span class="text-[#B5793A] text-sm">✦</span>
                </div>
            </div>

            <div class="flex-1 min-w-0">
                <div class="faq-list space-y-3" id="faqAccordion">
                    @foreach ($faqs as $index => $faq)
                        @php $isFirst = ($index === 0); @endphp
                        <div class="faq-item{{ $isFirst ? ' is-open' : '' }}" data-faq-item>
                            <button type="button"
                                    class="faq-trigger w-full flex items-center justify-between gap-4 text-left px-6 py-5 rounded-2xl bg-white/50 border border-[#D9C49A]/40 hover:bg-white/80 hover:border-[#B5793A]/40 group cursor-pointer"
                                    aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                                    data-faq-trigger>
                                <span class="faq-question font-sans text-[#2C1810] text-base md:text-[0.95rem] font-semibold leading-snug group-hover:text-[#8B4A1A]">
                                    {{ $faq['q'] }}
                                </span>
                                <span class="faq-icon flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center bg-[#F0E2C4] border border-[#D9C49A]/60 group-hover:bg-[#B5793A]/15 group-hover:border-[#B5793A]/40" aria-hidden="true">
                                    <svg class="faq-chevron w-4 h-4 text-[#B5793A]" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4 6L8 10L12 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </button>

                            <div class="faq-panel" data-faq-panel>
                                <div class="faq-panel-inner">
                                    <div class="faq-panel-content px-6 pt-3 pb-5">
                                        <p class="text-[#5C3D2A]/80 text-sm md:text-[0.9rem] leading-relaxed font-sans">
                                            {{ $faq['a'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
