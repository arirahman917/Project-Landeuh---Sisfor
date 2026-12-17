@php
    $dynamicFields = [
        [
            'key' => 'fasilitas',
            'label' => 'Fasilitas Kamar',
            'buttonId' => 'btnAdd' . ucfirst($prefix) . 'UnitFasilitas',
            'buttonLabel' => 'Tambah Fasilitas',
        ],
        [
            'key' => 'makanan',
            'label' => 'Makanan & Minuman',
            'buttonId' => 'btnAdd' . ucfirst($prefix) . 'UnitMakanan',
            'buttonLabel' => 'Tambah Item',
        ],
        [
            'key' => 'catatan',
            'label' => 'Catatan Khusus',
            'buttonId' => 'btnAdd' . ucfirst($prefix) . 'UnitCatatan',
            'buttonLabel' => 'Tambah Catatan',
        ],
    ];
@endphp

@foreach ($dynamicFields as $field)
    <div class="md:col-span-2">
        <span class="block text-xs font-semibold text-stone-700 mb-1.5 tracking-wider uppercase">{{ $field['label'] }}</span>
        <div id="{{ $prefix }}_{{ $field['key'] }}_list" class="flex flex-col gap-2 empty:hidden"></div>
        <button type="button" id="{{ $field['buttonId'] }}"
            class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-amber-700 hover:text-amber-900 py-1 px-1.5 -ml-1.5 rounded-lg hover:bg-amber-100/60 transition cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-700">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            <span>{{ $field['buttonLabel'] }}</span>
        </button>
    </div>
@endforeach
