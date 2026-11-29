@php
    $isLanding = request()->is('/');
    $viteBuildDir = str_contains(public_path(), 'public_html') ? '' : 'build';
    $lodgingSchema = [
        chr(64) . 'context' => 'https://schema.org',
        chr(64) . 'type' => 'LodgingBusiness',
        chr(64) . 'id' => 'https://landeuhvillage.com/#lodging',
        'name' => 'Landeuh Village Riverside',
        'alternateName' => ['Landeuh Village', 'Landeuh Riverside Glamping'],
        'description' => 'Penginapan glamping tepi sungai, kabin kayu alami, dan villa industrial asri di Babakan Madang, Kabupaten Bogor.',
        'url' => 'https://landeuhvillage.com',
        'telephone' => '+6282114640277',
        'email' => 'landeuhvillage@gmail.com',
        'image' => [
            asset('images/akomodasi/carousel/a.webp'),
            asset('images/akomodasi/glamping_vip/c.webp'),
            asset('images/akomodasi/cabin5/a.webp'),
        ],
        'address' => [
            chr(64) . 'type' => 'PostalAddress',
            'streetAddress' => 'Kp. Wangun Landeuh, Karang Tengah',
            'addressLocality' => 'Babakan Madang',
            'addressRegion' => 'Jawa Barat',
            'postalCode' => '16810',
            'addressCountry' => 'ID',
        ],
        'geo' => [
            chr(64) . 'type' => 'GeoCoordinates',
            'latitude' => -6.587150,
            'longitude' => 106.927528,
        ],
        'hasMap' => 'https://maps.google.com/?cid=11001886129881104457',
        'priceRange' => 'Rp 350.000 - Rp 2.500.000',
        'amenityFeature' => [
            [chr(64) . 'type' => 'LocationFeatureSpecification', 'name' => 'Aliran Sungai Alami', 'value' => true],
            [chr(64) . 'type' => 'LocationFeatureSpecification', 'name' => 'Area Api Unggun', 'value' => true],
            [chr(64) . 'type' => 'LocationFeatureSpecification', 'name' => 'Fasilitas BBQ', 'value' => true],
            [chr(64) . 'type' => 'LocationFeatureSpecification', 'name' => 'Kedai Makan & Kopi', 'value' => true],
            [chr(64) . 'type' => 'LocationFeatureSpecification', 'name' => 'Area Bermain Anak', 'value' => true],
            [chr(64) . 'type' => 'LocationFeatureSpecification', 'name' => 'Parkir Gratis', 'value' => true],
        ],
        'checkinTime' => '14:00',
        'checkoutTime' => '12:00',
        'sameAs' => [
            'https://instagram.com/landeuhvillageriverside',
            'https://tiktok.com/@landeuh',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="overflow-x-clip w-full">
<head>
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Landeuh Village Riverside - Glamping & Villa Tepi Sungai di Bogor')</title>
    <meta name="description" content="@yield('meta_description', 'Nikmati glamping tepi sungai di Bogor dengan kabin industrial asri. Tempat liburan keluarga, api unggun, & paket gathering kantor. Cek jadwal & reservasi online sekarang!')">
    <meta name="keywords" content="@yield('meta_keywords', 'glamping bogor, glamping booking, glamping di bogor, arena glamping, landeuh village riverside, landeuh village riverside glamping & villa, glamping terdekat, glamping tepi sungai, glamping sungai, glamping dekat sungai, penginapan tepi sungai, penginapan di tepi sungai, vila di pinggir sungai bogor, villa di pinggir sungai, penginapan di pinggir sungai bogor, glamping keluarga, glamping keluarga di bogor, glamping keren di bogor, villa glamping di bogor, penginapan glamping bogor, villa glamping bogor, tempat glamping, lokasi glamping, penginapan glamping, glamping mewah, glamping kayu, kemah mewah, paket glamping, paket corporate, cabin bogor, rumah industrial bogor, tempat acara keluarga di bogor, tempat kegiatan gathering')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <meta name="author" content="Landeuh Village Riverside">

    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    <meta name="geo.region" content="ID-JB">
    <meta name="geo.placename" content="Babakan Madang, Kabupaten Bogor">
    <meta name="geo.position" content="-6.587150;106.927528">
    <meta name="ICBM" content="-6.587150, 106.927528">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', View::yieldContent('title', 'Landeuh Village Riverside - Glamping & Villa Tepi Sungai di Bogor'))">
    <meta property="og:description" content="@yield('og_description', View::yieldContent('meta_description', 'Nikmati glamping tepi sungai di Bogor dengan kabin industrial asri. Cocok untuk liburan keluarga & acara gathering.'))">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:site_name" content="Landeuh Village Riverside">
    <meta property="og:image" content="@yield('og_image', asset('images/akomodasi/carousel/a.webp'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Landeuh Village Riverside Glamping Tepi Sungai Bogor">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', View::yieldContent('title', 'Landeuh Village Riverside - Glamping & Villa Tepi Sungai di Bogor'))">
    <meta name="twitter:description" content="@yield('og_description', View::yieldContent('meta_description', 'Nikmati glamping tepi sungai di Bogor dengan kabin industrial asri. Cocok untuk liburan keluarga & acara gathering.'))">
    <meta name="twitter:image" content="@yield('og_image', asset('images/akomodasi/carousel/a.webp'))">

    <script type="application/ld+json">{!! json_encode($lodgingSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')

    <!-- Self-hosted Variable Font Preload -->
    <link rel="preload" href="{{ asset('fonts/instrument-sans-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    @if($isLanding)
        <!-- Responsive LCP Hero Image Preload (mobile vs desktop) -->
        <link rel="preload" as="image" href="{{ asset('images/landing/hero-a-mobile.webp') }}" media="(max-width: 640px)" fetchpriority="high">
        <link rel="preload" as="image" href="{{ asset('images/landing/hero-a-1440.webp') }}" imagesrcset="{{ asset('images/landing/hero-a-1024.webp') }} 1024w, {{ asset('images/landing/hero-a-1440.webp') }} 1440w" imagesizes="(max-width: 1024px) 95vw, 1280px" media="(min-width: 641px)" fetchpriority="high">

        @php
            $inlineLandingCss = null;
            if (!\Illuminate\Support\Facades\Vite::isRunningHot()) {
                $manifestPath = $viteBuildDir ? public_path($viteBuildDir . '/manifest.json') : public_path('manifest.json');
                if (!file_exists($manifestPath)) {
                    $manifestPath = public_path('build/manifest.json');
                }
                if (file_exists($manifestPath)) {
                    $manifest = json_decode(file_get_contents($manifestPath), true);
                    $cssRel = $manifest['resources/css/landing.css']['file'] ?? null;
                    if ($cssRel) {
                        $cssCandidates = [
                            dirname($manifestPath) . '/' . $cssRel,
                            public_path($cssRel),
                            public_path('build/' . $cssRel),
                        ];
                        foreach ($cssCandidates as $cssFull) {
                            if (file_exists($cssFull)) {
                                $inlineLandingCss = file_get_contents($cssFull);
                                break;
                            }
                        }
                    }
                }
            }
        @endphp

        @if($inlineLandingCss)
            <style>{!! $inlineLandingCss !!}</style>
            @vite(['resources/js/landing.js'], $viteBuildDir)
        @else
            @vite(['resources/css/landing.css', 'resources/js/landing.js'], $viteBuildDir)
        @endif
    @else
        <!-- Self-hosted Flatpickr CSS for booking/catalog pages -->
        <link rel="stylesheet" href="{{ asset('vendor/flatpickr/flatpickr.min.css') }}" media="print" onload="this.media='all'">
        <noscript><link rel="stylesheet" href="{{ asset('vendor/flatpickr/flatpickr.min.css') }}"></noscript>

        @vite(['resources/css/app.css', 'resources/js/app.js'], $viteBuildDir)
    @endif
    @stack('styles')
</head>
<body class="bg-[#F8EDD8] font-sans text-gray-800 antialiased overflow-x-clip w-full min-h-screen flex flex-col">@include('components.header')

    <main class="flex-1">
        @yield('content')
    </main>

    @unless(trim($__env->yieldContent('hide_footer')))
        @include('components.footer')
    @endunless

    @guest
        @include('components.modal-login')
        @include('components.modal-register')
    @endguest

    @unless($isLanding)
        <script src="{{ asset('vendor/flatpickr/flatpickr.min.js') }}"></script>
        <script src="{{ asset('vendor/flatpickr/id.js') }}"></script>
    @endunless

    @stack('scripts')
</body>
</html>
