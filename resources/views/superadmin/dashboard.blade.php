@extends('layouts.blank')
@section('content')

<script src="{{ asset('vendor/iconify/iconify-icon.min.js') }}"></script>

<div class="min-h-screen bg-[#f5eed9] text-stone-800 font-sans flex flex-col md:flex-row">

    {{-- ── MOBILE HEADER ──────────────────────────────────────── --}}
    <div class="md:hidden flex items-center justify-between bg-stone-900 text-stone-100 px-6 py-4 border-b border-stone-850 z-20 shadow-md">
        <button id="btnSuperSidebarToggle" type="button" class="w-9 h-9 flex items-center justify-center text-stone-300 hover:text-white bg-stone-800 hover:bg-stone-750 rounded-xl transition duration-200 cursor-pointer" aria-label="Toggle Sidebar">
            <iconify-icon icon="lucide:menu" class="text-xl"></iconify-icon>
        </button>

        <div class="flex items-center gap-3 text-right">
            <div>
                <h2 class="font-extrabold text-stone-100 tracking-tight leading-tight text-sm">Landeuh Village</h2>
                <span class="text-[9px] text-amber-500 uppercase tracking-widest font-bold block text-right">Superadmin</span>
            </div>
            <img src="{{ asset('images/logo-landeuh.webp') }}" alt="Logo" class="w-8 h-8 object-contain rounded-full bg-white p-1">
        </div>
    </div>

    {{-- Mobile Sidebar Overlay --}}
    <div id="superSidebarOverlay" class="hidden fixed inset-0 z-30 bg-black/60 md:hidden"></div>

    {{-- ── SIDEBAR ────────────────────────────────────────────── --}}
    <aside
        id="superSidebar"
        class="-translate-x-full md:translate-x-0 fixed inset-y-0 left-0 z-40 w-64 h-screen bg-stone-900 text-stone-300 flex flex-col justify-between shrink-0 border-r border-stone-800 transition-transform duration-300"
    >
        <div class="flex-1 overflow-y-auto">
            <div class="px-6 py-6 border-b border-stone-800 flex items-center gap-3">
                <img src="{{ asset('images/logo-landeuh.webp') }}" alt="Logo" class="w-10 h-10 object-contain rounded-full bg-white p-1">
                <div>
                    <h2 class="font-extrabold text-stone-100 tracking-tight leading-tight">Landeuh Village</h2>
                    <span class="text-[10px] text-amber-500 uppercase tracking-widest font-bold">Superadmin Panel</span>
                </div>
            </div>

            <nav class="px-4 py-6 space-y-1.5">
                <a
                    href="{{ route('superadmin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 bg-amber-600/10 text-amber-500 font-bold rounded-xl border border-amber-600/20 transition-all duration-200"
                >
                    <iconify-icon icon="lucide:layout-dashboard" class="text-xl"></iconify-icon>
                    <span>Kelola Admin</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-stone-800 shrink-0 mt-auto bg-stone-900">
            <div class="flex items-center gap-3 mb-4 px-2">
                <div class="w-9 h-9 rounded-full bg-amber-500/10 border border-amber-500/30 flex items-center justify-center text-amber-500 font-bold text-sm uppercase">
                    {{ substr(Auth::guard('admin')->user()->name ?? 'S', 0, 1) }}
                </div>
                <div class="truncate">
                    <h4 class="text-xs font-bold text-stone-200 truncate">{{ Auth::guard('admin')->user()->name }}</h4>
                    <span class="text-[10px] text-stone-500 truncate block">{{ Auth::guard('admin')->user()->email }}</span>
                </div>
            </div>

            <form action="{{ route('superadmin.logout') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="w-full flex items-center justify-center gap-2 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition duration-200 shadow-sm border border-red-500/20 active:scale-[0.98] cursor-pointer"
                >
                    <iconify-icon icon="lucide:log-out" class="text-white text-sm"></iconify-icon>
                    <span class="text-white">Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ── MAIN CONTENT ────────────────────────────────────────── --}}
    <main class="flex-1 md:ml-64 min-w-0 px-3 sm:px-6 md:px-8 py-5 sm:py-6 md:py-8">

        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 sm:mb-8 border-b border-stone-300/80 pb-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-stone-850 font-serif">
                    Dashboard Superadmin
                </h1>
                <p class="text-[11px] sm:text-xs text-stone-500 mt-1">Konfigurasi persetujuan akun pengelola dan pengawasan aktivitas.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto sm:text-right bg-amber-50/70 sm:bg-transparent px-3 py-1.5 sm:p-0 rounded-xl border border-amber-200/50 sm:border-0">
                <iconify-icon icon="lucide:calendar-days" class="text-amber-700 sm:hidden text-sm"></iconify-icon>
                <div>
                    <p class="text-[10px] text-stone-400 font-medium uppercase tracking-wider hidden sm:block">Tanggal Hari Ini</p>
                    <p class="text-xs sm:text-sm font-bold text-stone-700 whitespace-nowrap">{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-800 rounded-2xl text-sm font-semibold flex items-center gap-2">
                <iconify-icon icon="lucide:check-circle" class="text-lg shrink-0"></iconify-icon>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @php
            $statCards = [
                [
                    'short_label' => 'Aktif',
                    'full_label' => 'Admin Aktif',
                    'count' => $admins->where('status', 'approved')->count(),
                    'icon' => 'lucide:shield-check',
                    'icon_classes' => 'bg-green-500/10 border-green-500/20 text-green-700',
                ],
                [
                    'short_label' => 'Menunggu',
                    'full_label' => 'Menunggu Persetujuan',
                    'count' => $admins->where('status', 'pending')->count(),
                    'icon' => 'lucide:clock-3',
                    'icon_classes' => 'bg-amber-500/10 border-amber-500/20 text-amber-700',
                ],
                [
                    'short_label' => 'Ditolak',
                    'full_label' => 'Admin Ditolak',
                    'count' => $admins->where('status', 'rejected')->count(),
                    'icon' => 'lucide:user-x',
                    'icon_classes' => 'bg-red-500/10 border-red-500/20 text-red-700',
                ],
            ];
        @endphp

        <div class="grid grid-cols-3 gap-2 sm:gap-4 lg:gap-6 mb-6 sm:mb-8">
            @foreach($statCards as $card)
                <div class="bg-[#fdf6e3]/80 backdrop-blur-sm rounded-xl sm:rounded-2xl border border-amber-200/60 shadow-sm p-2.5 sm:p-4 lg:p-5 grid grid-cols-[auto_1fr] items-center gap-x-2 gap-y-2 sm:gap-x-3 lg:gap-x-4 lg:gap-y-0.5 min-w-0">
                    <div class="lg:row-span-2 w-7 h-7 sm:w-9 sm:h-9 lg:w-12 lg:h-12 rounded-lg lg:rounded-xl border flex items-center justify-center shrink-0 {{ $card['icon_classes'] }}">
                        <iconify-icon icon="{{ $card['icon'] }}" class="text-sm sm:text-lg lg:text-2xl"></iconify-icon>
                    </div>
                    <p class="lg:col-start-2 lg:row-start-2 lg:self-start text-lg sm:text-xl lg:text-2xl font-black text-stone-850 leading-none lg:leading-tight text-right lg:text-left tabular-nums">
                        {{ $card['count'] }}
                    </p>
                    <p class="col-span-2 lg:col-span-1 lg:col-start-2 lg:row-start-1 lg:self-end text-[9.5px] sm:text-[10px] font-bold text-stone-500 tracking-wider lg:tracking-widest uppercase leading-snug">
                        <span class="lg:hidden">{{ $card['short_label'] }}</span>
                        <span class="hidden lg:inline">{{ $card['full_label'] }}</span>
                    </p>
                </div>
            @endforeach
        </div>

        {{-- ── SECTION 1: PERMOHONAN REGISTER (PENDING) ─────────── --}}
        <section class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden mb-6 sm:mb-8">
            <div class="px-4 py-3.5 sm:px-6 sm:py-5 bg-[#fcf9f2] border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                <div>
                    <h3 class="font-extrabold text-stone-850 text-sm sm:text-base font-serif">Permohonan Persetujuan Admin</h3>
                    <p class="text-[11px] text-stone-500 mt-0.5">Akun pendaftar admin baru yang memerlukan verifikasi superadmin.</p>
                </div>
                <span class="self-start sm:self-auto px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-xs font-bold whitespace-nowrap border border-amber-200/60">
                    {{ $admins->where('status', 'pending')->count() }} Pendaftaran
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead>
                        <tr class="bg-stone-50 border-b border-stone-100 text-[11px] font-bold uppercase tracking-wider text-stone-500 whitespace-nowrap">
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">Nama Lengkap</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">Jenis Kelamin</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">No. WhatsApp</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">Email</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">Tanggal Daftar</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-xs whitespace-nowrap">
                        @forelse($admins->where('status', 'pending') as $pendingAdmin)
                            @php
                                $phoneClean = preg_replace('/[^0-9]/', '', $pendingAdmin->phone);
                                if (str_starts_with($phoneClean, '0')) {
                                    $phoneClean = '62' . substr($phoneClean, 1);
                                }
                            @endphp
                            <tr class="hover:bg-stone-50/50 transition duration-150">
                                <td class="px-6 py-4 font-bold text-stone-800">{{ $pendingAdmin->name }}</td>
                                <td class="px-6 py-4 text-stone-600">{{ $pendingAdmin->gender ?? '—' }}</td>
                                <td class="px-6 py-4 text-stone-600">
                                    <a
                                        href="https://wa.me/{{ $phoneClean }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="inline-flex items-center gap-1 text-green-700 hover:text-green-900 font-semibold"
                                    >
                                        <iconify-icon icon="lucide:phone-call" class="text-sm"></iconify-icon>
                                        <span>{{ $pendingAdmin->phone }}</span>
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-stone-600 font-mono">{{ $pendingAdmin->email }}</td>
                                <td class="px-6 py-4 text-stone-500">{{ $pendingAdmin->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                    <form action="{{ route('superadmin.admins.approve', $pendingAdmin->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="px-3.5 py-1.5 bg-green-600 hover:bg-green-700 text-white rounded-lg font-bold text-[11px] transition shadow-sm cursor-pointer"
                                        >
                                            Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('superadmin.admins.reject', $pendingAdmin->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="px-3.5 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-bold text-[11px] transition shadow-sm cursor-pointer"
                                        >
                                            Tolak
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-stone-400 font-medium">
                                    Tidak ada permohonan pendaftaran baru saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- ── SECTION 2: DAFTAR ADMIN AKTIF (APPROVED) ─────────── --}}
        <section class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden mb-6 sm:mb-8">
            <div class="px-4 py-3.5 sm:px-6 sm:py-5 bg-[#fcf9f2] border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                <div>
                    <h3 class="font-extrabold text-stone-850 text-sm sm:text-base font-serif">Daftar Admin Aktif</h3>
                    <p class="text-[11px] text-stone-500 mt-0.5">Seluruh administrator pengelola yang saat ini terdaftar aktif.</p>
                </div>
                <button
                    id="btnRefreshDashboard"
                    type="button"
                    class="self-start sm:self-auto inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold bg-white hover:bg-stone-100 text-stone-700 border border-stone-200 shadow-2xs transition active:scale-95 cursor-pointer whitespace-nowrap"
                    title="Segarkan data tabel admin"
                >
                    <iconify-icon icon="lucide:refresh-cw" class="text-xs text-stone-600"></iconify-icon>
                    <span>Segarkan Data</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[850px]">
                    <thead>
                        <tr class="bg-stone-50 border-b border-stone-100 text-[11px] font-bold uppercase tracking-wider text-stone-500 whitespace-nowrap">
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">Nama Admin</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">Jenis Kelamin</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">Email</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">Terdaftar</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">Login Terakhir</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4">Aktivitas Terbaru</th>
                            <th class="px-5 sm:px-6 py-3.5 sm:py-4 text-right font-bold text-amber-800">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-xs">
                        @forelse($admins->where('status', 'approved') as $admin)
                            @php
                                $adminPhone = preg_replace('/[^0-9]/', '', $admin->phone);
                                if (str_starts_with($adminPhone, '0')) {
                                    $adminPhone = '62' . substr($adminPhone, 1);
                                }
                                $latestLog = $admin->activityLogs->first();
                            @endphp
                            <tr class="hover:bg-stone-50/50 transition duration-150">
                                <td class="px-5 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                                    <div class="font-bold text-stone-800">{{ $admin->name }}</div>
                                    <div class="text-[10px] text-stone-400 mt-0.5">{{ $admin->phone }}</div>
                                </td>
                                <td class="px-5 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-stone-600">{{ $admin->gender ?? '—' }}</td>
                                <td class="px-5 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-stone-600 font-mono">{{ $admin->email }}</td>
                                <td class="px-5 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-stone-500">{{ $admin->created_at->format('d M Y') }}</td>
                                <td class="px-5 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap text-stone-600">
                                    {{ $admin->last_login_at ? $admin->last_login_at->locale('id')->isoFormat('D MMM YYYY, HH:mm') : 'Belum pernah login' }}
                                </td>
                                <td class="px-5 sm:px-6 py-3.5 sm:py-4 min-w-[200px]">
                                    @if($latestLog)
                                        <div class="truncate max-w-[220px] font-medium text-stone-700" title="{{ $latestLog->activity }}">
                                            {{ $latestLog->activity }}
                                        </div>
                                        <span class="text-[9px] text-stone-400 block mt-0.5">{{ $latestLog->created_at->diffForHumans() }}</span>
                                    @else
                                        <span class="text-stone-400 italic">Tidak ada aktivitas</span>
                                    @endif
                                </td>
                                <td class="px-5 sm:px-6 py-3.5 sm:py-4 text-right space-x-1.5 whitespace-nowrap">
                                    <a
                                        href="https://wa.me/{{ $adminPhone }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-green-50 hover:bg-green-100 text-green-700 hover:text-green-800 border border-green-200/50 transition"
                                        title="Hubungi WhatsApp"
                                    >
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.118.554 4.107 1.523 5.83L.057 23.5l5.805-1.52A11.945 11.945 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 0 1-5.006-1.367l-.36-.214-3.724.976.994-3.624-.235-.373A9.818 9.818 0 1 1 12 21.818z"/>
                                        </svg>
                                    </a>

                                    <button
                                        type="button"
                                        data-open-logs="{{ $admin->id }}"
                                        data-admin-name="{{ $admin->name }}"
                                        data-initial-logs="{{ json_encode($admin->activityLogs) }}"
                                        class="btn-open-admin-logs inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 hover:text-blue-800 border border-blue-200/50 transition cursor-pointer"
                                        title="Lihat Log Aktivitas"
                                    >
                                        <iconify-icon icon="lucide:clipboard-list" class="text-base"></iconify-icon>
                                    </button>

                                    <form
                                        action="{{ route('superadmin.admins.destroy', $admin->id) }}"
                                        method="POST"
                                        class="inline js-confirm-submit"
                                        data-confirm-message="Apakah Anda yakin ingin menghapus akun admin {{ $admin->name }}? Semua data log aktivitas admin ini juga akan dihapus."
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 hover:bg-red-100 text-red-650 hover:text-red-750 border border-red-200/50 transition cursor-pointer"
                                            title="Hapus Akun Admin"
                                        >
                                            <iconify-icon icon="lucide:trash-2" class="text-base"></iconify-icon>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-stone-400 font-medium">
                                    Belum ada akun admin yang aktif saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- ── SECTION 3: DAFTAR ADMIN DITOLAK (REJECTED) ─────────── --}}
        @if($admins->where('status', 'rejected')->count() > 0)
            <section class="bg-white rounded-2xl sm:rounded-3xl border border-stone-200/80 shadow-sm overflow-hidden mb-6 sm:mb-8">
                <div class="px-4 py-3.5 sm:px-6 sm:py-4 bg-[#fcf9f2] border-b border-stone-200">
                    <h3 class="font-extrabold text-stone-700 text-sm font-serif">Daftar Pendaftaran Admin Ditolak</h3>
                </div>

                <div class="overflow-x-auto font-sans text-xs">
                    <table class="w-full text-left border-collapse min-w-[700px]">
                        <thead>
                            <tr class="bg-stone-50 border-b border-stone-100 text-[10px] font-bold uppercase tracking-wider text-stone-500 whitespace-nowrap">
                                <th class="px-5 sm:px-6 py-3 sm:py-3.5">Nama</th>
                                <th class="px-5 sm:px-6 py-3 sm:py-3.5">Email</th>
                                <th class="px-5 sm:px-6 py-3 sm:py-3.5">Jenis Kelamin</th>
                                <th class="px-5 sm:px-6 py-3 sm:py-3.5">No. WA</th>
                                <th class="px-5 sm:px-6 py-3 sm:py-3.5 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 whitespace-nowrap">
                            @foreach($admins->where('status', 'rejected') as $rejectedAdmin)
                                <tr class="hover:bg-stone-50/50">
                                    <td class="px-5 sm:px-6 py-3 sm:py-3.5 font-semibold text-stone-700">{{ $rejectedAdmin->name }}</td>
                                    <td class="px-5 sm:px-6 py-3 sm:py-3.5 font-mono text-stone-600">{{ $rejectedAdmin->email }}</td>
                                    <td class="px-5 sm:px-6 py-3 sm:py-3.5 text-stone-500">{{ $rejectedAdmin->gender ?? '—' }}</td>
                                    <td class="px-5 sm:px-6 py-3 sm:py-3.5 text-stone-500">{{ $rejectedAdmin->phone }}</td>
                                    <td class="px-5 sm:px-6 py-3 sm:py-3.5 text-right space-x-2">
                                        <form action="{{ route('superadmin.admins.approve', $rejectedAdmin->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="px-3 py-1 bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 rounded-lg font-bold text-[10px] transition cursor-pointer"
                                            >
                                                Pindahkan ke Setujui
                                            </button>
                                        </form>
                                        <form
                                            action="{{ route('superadmin.admins.destroy', $rejectedAdmin->id) }}"
                                            method="POST"
                                            class="inline js-confirm-submit"
                                            data-confirm-message="Hapus permanen pendaftaran admin {{ $rejectedAdmin->name }}?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="px-3 py-1 bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 rounded-lg font-bold text-[10px] transition cursor-pointer"
                                            >
                                                Hapus Permanen
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

    </main>

    {{-- ══════════════════════════════════════════════════════════
         MODAL POPUP: LOG AKTIVITAS ADMIN
         ══════════════════════════════════════════════════════════ --}}
    <div id="superLogsOverlay" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-3 sm:p-4">
        <div id="superLogsDialog" class="w-full max-w-2xl bg-white rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden border border-stone-200 flex flex-col max-h-[90vh]">
            <div class="px-4 sm:px-6 py-3.5 sm:py-5 bg-[#fcf9f2] border-b border-stone-200 flex items-center justify-between gap-3 shrink-0">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h3 class="font-extrabold text-stone-850 text-sm sm:text-base whitespace-nowrap font-serif">
                            Log Aktivitas Admin
                        </h3>
                        <span id="superLogsCountBadge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200/60 whitespace-nowrap">0 aktivitas</span>
                    </div>
                    <p class="text-[11px] text-stone-500 mt-0.5 truncate">
                        Histori untuk <span id="superLogsAdminName" class="font-bold text-stone-800"></span>
                    </p>
                </div>
                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <button
                        id="btnRefreshModalLogs"
                        type="button"
                        class="inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl text-xs font-semibold bg-white hover:bg-stone-100 text-stone-700 border border-stone-200 shadow-2xs transition disabled:opacity-50 cursor-pointer active:scale-95"
                        title="Segarkan Log"
                    >
                        <iconify-icon id="refreshModalLogsIcon" icon="lucide:refresh-cw" class="text-sm text-stone-500"></iconify-icon>
                        <span id="refreshModalLogsText" class="hidden sm:inline">Segarkan</span>
                        <span id="refreshModalLogsDot" class="hidden w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    </button>
                    <button
                        id="btnCloseModalLogsTop"
                        type="button"
                        class="w-8 h-8 flex items-center justify-center text-stone-400 hover:text-stone-700 hover:bg-stone-100 rounded-full transition cursor-pointer"
                        title="Tutup Modal"
                    >
                        <iconify-icon icon="lucide:x" class="text-xl"></iconify-icon>
                    </button>
                </div>
            </div>

            <div class="p-3.5 sm:p-6 overflow-y-auto font-sans flex-1">
                <div id="superLogsLoadingState" class="hidden py-12 text-center text-stone-500 flex flex-col items-center justify-center gap-2">
                    <iconify-icon icon="lucide:loader-2" class="text-3xl animate-spin text-amber-600"></iconify-icon>
                    <p class="text-xs font-medium">Mengambil riwayat log terbaru...</p>
                </div>

                <div id="superLogsListWrapper" class="hidden">
                    <div id="superLogsMobileList" class="sm:hidden space-y-2.5"></div>

                    <div class="hidden sm:block border border-stone-200/80 rounded-2xl overflow-hidden shadow-2xs">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-stone-50/90 border-b border-stone-200/80 text-[10px] font-bold uppercase tracking-wider text-stone-500">
                                    <th class="px-4 py-3 w-[140px] whitespace-nowrap">Waktu</th>
                                    <th class="px-4 py-3">Aktivitas / Tindakan</th>
                                </tr>
                            </thead>
                            <tbody id="superLogsDesktopBody" class="divide-y divide-stone-100 bg-white"></tbody>
                        </table>
                    </div>
                </div>

                <div id="superLogsEmptyState" class="hidden py-12 text-center text-stone-400 italic">
                    Belum ada riwayat aktivitas yang tercatat untuk admin ini.
                </div>
            </div>

            <div class="px-4 sm:px-6 py-3 sm:py-4 bg-stone-50 border-t border-stone-100 flex items-center justify-between gap-3 shrink-0">
                <span id="superLogsFooterNote" class="text-[10px] sm:text-[11px] text-stone-500 font-medium leading-tight truncate hidden">
                    Histori tersinkronisasi otomatis dari database.
                </span>
                <span id="superLogsFooterSpacer"></span>
                <button
                    id="btnCloseModalLogsBottom"
                    type="button"
                    class="px-5 py-2 bg-stone-900 hover:bg-stone-850 text-white rounded-xl font-bold text-xs transition shadow-sm cursor-pointer whitespace-nowrap shrink-0"
                >
                    Tutup
                </button>
            </div>
        </div>
    </div>

</div>

<script nonce="{{ $cspNonce ?? '' }}">
    (function () {
        const sidebar = document.getElementById('superSidebar');
        const sidebarOverlay = document.getElementById('superSidebarOverlay');
        const sidebarToggle = document.getElementById('btnSuperSidebarToggle');
        const btnRefreshDashboard = document.getElementById('btnRefreshDashboard');

        const logsOverlay = document.getElementById('superLogsOverlay');
        const logsDialog = document.getElementById('superLogsDialog');
        const logsCountBadge = document.getElementById('superLogsCountBadge');
        const logsAdminName = document.getElementById('superLogsAdminName');
        const btnRefreshLogs = document.getElementById('btnRefreshModalLogs');
        const refreshIcon = document.getElementById('refreshModalLogsIcon');
        const refreshText = document.getElementById('refreshModalLogsText');
        const refreshDot = document.getElementById('refreshModalLogsDot');
        const loadingState = document.getElementById('superLogsLoadingState');
        const listWrapper = document.getElementById('superLogsListWrapper');
        const mobileList = document.getElementById('superLogsMobileList');
        const desktopBody = document.getElementById('superLogsDesktopBody');
        const emptyState = document.getElementById('superLogsEmptyState');
        const footerNote = document.getElementById('superLogsFooterNote');
        const footerSpacer = document.getElementById('superLogsFooterSpacer');

        let sidebarOpen = false;
        let activeAdminId = null;
        let activeAdminLogs = [];
        let loadingLogs = false;

        function setSidebarOpen(open) {
            sidebarOpen = open;
            sidebar.classList.toggle('translate-x-0', open);
            sidebar.classList.toggle('-translate-x-full', !open);
            sidebarOverlay.classList.toggle('hidden', !open);
        }

        sidebarToggle?.addEventListener('click', function () {
            setSidebarOpen(!sidebarOpen);
        });
        sidebarOverlay?.addEventListener('click', function () {
            setSidebarOpen(false);
        });
        btnRefreshDashboard?.addEventListener('click', function () {
            window.location.reload();
        });

        document.querySelectorAll('.js-confirm-submit').forEach(function (form) {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                const msg = form.dataset.confirmMessage || 'Yakin melanjutkan aksi ini?';
                const isDestructive = /hapus|tolak|reject|delete/i.test(msg);
                const confirmed = await window.showAdminConfirmModal?.({
                    type: isDestructive ? 'danger' : 'info',
                    title: isDestructive ? 'Konfirmasi Tindakan' : 'Konfirmasi Persetujuan',
                    message: msg,
                    confirmText: isDestructive ? 'Ya, Lanjutkan' : 'Ya, Setujui',
                    cancelText: 'Batal'
                });
                if (confirmed) {
                    form.submit();
                }
            });
        });

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (ch) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
            });
        }

        function getActivityMeta(activityText) {
            const act = String(activityText || '');
            let colorClass = 'text-stone-500';
            if (act.includes('Login')) colorClass = 'text-blue-600';
            else if (act.includes('Logout')) colorClass = 'text-stone-500';
            else if (act.includes('Menambah') || act.includes('Menyetujui')) colorClass = 'text-emerald-600';
            else if (act.includes('Mengubah') || act.includes('Meliburkan') || act.includes('Memperbarui')) colorClass = 'text-amber-600';
            else if (act.includes('Menghapus') || act.includes('Menolak') || act.includes('failed')) colorClass = 'text-red-600';
            else if (act.includes('Reschedule')) colorClass = 'text-purple-600';

            let icon = 'lucide:activity';
            if (act.includes('Login')) icon = 'lucide:log-in';
            else if (act.includes('Logout')) icon = 'lucide:log-out';
            else if (act.includes('Menambah')) icon = 'lucide:plus-circle';
            else if (act.includes('Mengubah') || act.includes('Memperbarui')) icon = 'lucide:edit-3';
            else if (act.includes('Menghapus')) icon = 'lucide:trash-2';
            else if (act.includes('Reschedule')) icon = 'lucide:calendar-clock';
            else if (act.includes('Meliburkan')) icon = 'lucide:calendar-off';

            return { colorClass: colorClass, icon: icon };
        }

        function formatLogTime(rawDate) {
            return new Date(rawDate).toLocaleString('id-ID', {
                day: 'numeric',
                month: 'short',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function renderLogs() {
            const count = activeAdminLogs.length;
            logsCountBadge.textContent = count + ' aktivitas';

            const showLoading = loadingLogs && count === 0;
            const hasLogs = count > 0;

            loadingState.classList.toggle('hidden', !showLoading);
            listWrapper.classList.toggle('hidden', !hasLogs);
            emptyState.classList.toggle('hidden', showLoading || hasLogs);
            footerNote.classList.toggle('hidden', !hasLogs);
            footerSpacer.classList.toggle('hidden', hasLogs);

            if (!hasLogs) {
                mobileList.innerHTML = '';
                desktopBody.innerHTML = '';
                return;
            }

            mobileList.innerHTML = activeAdminLogs.map(function (log) {
                const meta = getActivityMeta(log.activity);
                const formatted = formatLogTime(log.created_at);
                return '<div class="p-3 bg-stone-50/70 rounded-xl border border-stone-200/70 hover:bg-white transition-all space-y-1.5">' +
                    '<div class="flex items-center justify-between gap-2">' +
                        '<span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-white font-mono text-[10.5px] text-stone-600 border border-stone-200/60 shadow-2xs">' +
                            '<iconify-icon icon="lucide:clock" class="text-xs text-stone-400"></iconify-icon>' +
                            '<span>' + escapeHtml(formatted) + '</span>' +
                        '</span>' +
                    '</div>' +
                    '<div class="flex items-start gap-2 pt-0.5">' +
                        '<span class="mt-0.5 shrink-0 ' + meta.colorClass + '">' +
                            '<iconify-icon icon="' + meta.icon + '" class="text-base"></iconify-icon>' +
                        '</span>' +
                        '<p class="text-xs text-stone-800 font-medium leading-relaxed break-words flex-1">' + escapeHtml(log.activity) + '</p>' +
                    '</div>' +
                '</div>';
            }).join('');

            desktopBody.innerHTML = activeAdminLogs.map(function (log) {
                const meta = getActivityMeta(log.activity);
                const formatted = formatLogTime(log.created_at);
                return '<tr class="hover:bg-amber-50/30 transition-colors">' +
                    '<td class="px-4 py-3 text-stone-500 font-medium whitespace-nowrap align-top">' +
                        '<span class="inline-block px-2 py-0.5 rounded-md bg-stone-100 font-mono text-[11px] text-stone-600 border border-stone-200/50">' + escapeHtml(formatted) + '</span>' +
                    '</td>' +
                    '<td class="px-4 py-3 text-stone-800 font-semibold leading-relaxed align-top">' +
                        '<div class="flex items-start gap-2">' +
                            '<span class="mt-0.5 shrink-0 ' + meta.colorClass + '">' +
                                '<iconify-icon icon="' + meta.icon + '" class="text-base"></iconify-icon>' +
                            '</span>' +
                            '<span class="text-xs text-stone-800">' + escapeHtml(log.activity) + '</span>' +
                        '</div>' +
                    '</td>' +
                '</tr>';
            }).join('');
        }

        function setRefreshLoading(loading, synced) {
            loadingLogs = loading;
            btnRefreshLogs.disabled = loading;
            refreshIcon.classList.toggle('animate-spin', loading);
            refreshIcon.classList.toggle('text-amber-600', loading);
            refreshIcon.classList.toggle('text-stone-500', !loading);
            refreshText.textContent = loading ? 'Memuat...' : (synced ? 'Tersinkron!' : 'Segarkan');
            refreshDot.classList.toggle('hidden', !synced);
        }

        async function refreshLogs() {
            if (!activeAdminId) return;
            setRefreshLoading(true, false);
            renderLogs();
            try {
                const timestamp = Date.now();
                const res = await fetch('/superadmin/admins/' + encodeURIComponent(activeAdminId) + '/logs?_t=' + timestamp, {
                    method: 'GET',
                    cache: 'no-store',
                    headers: {
                        'Accept': 'application/json',
                        'Cache-Control': 'no-cache, no-store, must-revalidate',
                        'Pragma': 'no-cache'
                    }
                });
                if (res.ok) {
                    const data = await res.json();
                    activeAdminLogs = Array.isArray(data) ? data : (data.logs || []);
                    setRefreshLoading(false, true);
                    renderLogs();
                    setTimeout(function () {
                        setRefreshLoading(false, false);
                    }, 2000);
                    return;
                }
            } catch (err) {
                console.error('Failed to fetch activity logs:', err);
            }
            setRefreshLoading(false, false);
            renderLogs();
        }

        function closeLogsModal() {
            logsOverlay.classList.add('hidden');
        }

        document.querySelectorAll('.btn-open-admin-logs').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeAdminId = btn.dataset.openLogs;
                logsAdminName.textContent = btn.dataset.adminName || '';
                try {
                    const parsed = JSON.parse(btn.dataset.initialLogs || '[]');
                    activeAdminLogs = Array.isArray(parsed) ? parsed : [];
                } catch (e) {
                    activeAdminLogs = [];
                }
                setRefreshLoading(false, false);
                renderLogs();
                logsOverlay.classList.remove('hidden');
                refreshLogs();
            });
        });

        btnRefreshLogs?.addEventListener('click', refreshLogs);
        document.getElementById('btnCloseModalLogsTop')?.addEventListener('click', closeLogsModal);
        document.getElementById('btnCloseModalLogsBottom')?.addEventListener('click', closeLogsModal);
        logsOverlay?.addEventListener('click', function (e) {
            if (logsDialog && !logsDialog.contains(e.target)) {
                closeLogsModal();
            }
        });
    })();
</script>

@include('admin.components._modal-alert')

@endsection
