@props([
    'topClass' => 'top-20',
])
@php
    $batikSrc = asset('images/assets_lain/batik.webp') . '?v=' . (@filemtime(public_path('images/assets_lain/batik.webp')) ?: '1');
@endphp
<div class="pointer-events-none select-none absolute inset-0 overflow-hidden z-0" aria-hidden="true">
    {{-- Top-left peeking batik cloud --}}
    <img src="{{ $batikSrc }}"
         alt=""
         width="256"
         height="132"
         decoding="async"
         class="absolute {{ $topClass }} -left-10 w-44 md:w-60 opacity-55 rotate-6">

    {{-- Mid-right sweeping batik cloud behind sidebar/cards --}}
    <img src="{{ $batikSrc }}"
         alt=""
         width="320"
         height="165"
         decoding="async"
         class="absolute top-[38%] -right-14 w-52 md:w-72 opacity-50 -rotate-6 scale-x-[-1]">

    {{-- Bottom-left accent batik cloud --}}
    <img src="{{ $batikSrc }}"
         alt=""
         width="256"
         height="132"
         decoding="async"
         class="absolute bottom-10 -left-10 w-44 md:w-60 opacity-45 -rotate-12">
</div>
