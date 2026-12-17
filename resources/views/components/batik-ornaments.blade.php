@props([
    'topClass' => 'top-20',
])
@php
    $batikVersion = 'r' . substr(md5((string) (@filemtime(public_path('images/assets_lain/batik.webp')) ?: '20261217')), 0, 8);
    $batikSrc = asset('images/assets_lain/batik.webp') . '?v=' . $batikVersion;
@endphp
<div class="pointer-events-none select-none absolute inset-0 overflow-hidden z-0" aria-hidden="true">
    {{-- Top-left peeking batik cloud --}}
    <img src="{{ $batikSrc }}"
         alt=""
         width="288"
         height="148"
         decoding="async"
         class="absolute {{ $topClass }} -left-6 w-52 md:w-72 opacity-60 rotate-6">

    {{-- Mid-right sweeping batik cloud behind sidebar/cards --}}
    <img src="{{ $batikSrc }}"
         alt=""
         width="320"
         height="165"
         decoding="async"
         class="absolute top-[36%] -right-8 w-56 md:w-80 opacity-55 -rotate-6 scale-x-[-1]">

    {{-- Bottom-left accent batik cloud --}}
    <img src="{{ $batikSrc }}"
         alt=""
         width="288"
         height="148"
         decoding="async"
         class="absolute bottom-8 -left-6 w-52 md:w-72 opacity-50 -rotate-12">
</div>
