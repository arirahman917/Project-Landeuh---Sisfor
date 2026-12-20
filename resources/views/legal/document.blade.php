@extends('layouts.app')

@php
    $isPrivacy = ($docType ?? 'privacy') === 'privacy';

    $meta = $isPrivacy
        ? [
            'title' => 'Kebijakan Privasi — Landeuh Village Riverside',
            'description' => 'Kebijakan privasi resmi Landeuh Village Riverside terkait pengumpulan, penggunaan, keamanan data reservasi, dan autentikasi Google OAuth.',
            'canonical' => route('legal.privacy'),
            'badge' => 'Kebijakan Privasi',
            'heading' => 'Kebijakan Privasi',
            'subtitle' => 'Bagaimana Landeuh Village Riverside mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda saat mengakses layanan reservasi kami.',
            'partial' => 'legal.partials._privacy',
        ]
        : [
            'title' => 'Syarat & Ketentuan Layanan — Landeuh Village Riverside',
            'description' => 'Syarat dan ketentuan layanan reservasi online, kebijakan reschedule, aturan menginap, serta ketentuan pembayaran di Landeuh Village Riverside.',
            'canonical' => route('legal.terms'),
            'badge' => 'Ketentuan Layanan',
            'heading' => 'Syarat & Ketentuan Layanan',
            'subtitle' => 'Ketentuan pemesanan online, kebijakan penjadwalan ulang (reschedule), serta aturan menginap di area Landeuh Village Riverside.',
            'partial' => 'legal.partials._terms',
        ];
@endphp

@section('title', $meta['title'])
@section('meta_description', $meta['description'])
@section('canonical_url', $meta['canonical'])

@section('content')
<div class="relative bg-[#F8EDD8] overflow-x-clip">
    <section class="relative z-10 bg-gradient-to-br from-[#2c3e2d] via-[#3a523a] to-[#4a6741] text-white pt-10 pb-20 sm:pt-14 sm:pb-24 px-4 sm:px-6">
        <div class="max-w-4xl mx-auto text-center">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/25 text-[11px] font-bold tracking-widest uppercase text-[#F8EDD8] mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-[#D4A853]" aria-hidden="true"></span>
                {{ $meta['badge'] }}
            </span>

            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight text-white mb-4">
                {{ $meta['heading'] }}
            </h1>

            <p class="text-white/85 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed mb-7">
                {{ $meta['subtitle'] }}
            </p>

            <nav aria-label="Navigasi dokumen legal" class="inline-flex flex-wrap items-center justify-center gap-2 p-1.5 rounded-2xl bg-black/20 border border-white/15">
                <a href="{{ route('legal.privacy') }}"
                   @if($isPrivacy) aria-current="page" @endif
                   class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-xl text-xs sm:text-sm font-semibold transition-colors {{ $isPrivacy ? 'bg-[#F8EDD8] text-[#2c3e2d] shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
                    Kebijakan Privasi
                </a>
                <a href="{{ route('legal.terms') }}"
                   @if(!$isPrivacy) aria-current="page" @endif
                   class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-xl text-xs sm:text-sm font-semibold transition-colors {{ !$isPrivacy ? 'bg-[#F8EDD8] text-[#2c3e2d] shadow-sm' : 'text-white/90 hover:bg-white/10' }}">
                    Syarat &amp; Ketentuan
                </a>
            </nav>
        </div>
    </section>

    <section class="relative pb-16 sm:pb-20 px-4 sm:px-6">
        <x-batik-ornaments top-class="top-10" />

        <div class="relative z-10 max-w-4xl mx-auto -mt-10 sm:-mt-12">
            <article class="bg-white rounded-2xl border border-[#ebdcc4] shadow-sm p-6 sm:p-10 md:p-12">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-6 mb-8 border-b border-[#ebdcc4] text-xs text-stone-600">
                    <span>Penyelenggara: <strong class="text-stone-900">Landeuh Village Riverside</strong></span>
                    <span>Berlaku untuk situs <strong class="text-stone-900">landeuhvillage.com</strong></span>
                </div>

                @include($meta['partial'])

                <div class="mt-10 pt-6 border-t border-[#ebdcc4] bg-[#FAF7F0] rounded-xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="space-y-1">
                        <h2 class="text-sm font-bold text-stone-900">Pertanyaan atau Permintaan Data?</h2>
                        <p class="text-xs sm:text-sm text-stone-700">
                            Hubungi kami melalui email
                            <a href="mailto:landeuhvillage@gmail.com" class="font-semibold text-[#165b40] hover:underline">landeuhvillage@gmail.com</a>
                            atau WhatsApp
                            <a href="https://wa.me/6282114640277" target="_blank" rel="noopener" class="font-semibold text-[#165b40] hover:underline">+62 821-1464-0277</a>.
                        </p>
                    </div>

                    <a href="{{ route('home') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 min-h-[44px] rounded-xl bg-[#3a523a] hover:bg-[#2c3e2d] text-white text-xs sm:text-sm font-semibold transition-colors shrink-0">
                        Kembali ke Beranda
                    </a>
                </div>
            </article>
        </div>
    </section>
</div>
@endsection
