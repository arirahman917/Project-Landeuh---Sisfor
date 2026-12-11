@php
    $daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $monthsIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    $isCorpSidebar = isset($booking) && !is_null($booking->corporate_package_id);
    $unitSidebar = isset($booking) ? ($isCorpSidebar ? $booking->corporatePackage : $booking->accommodation) : null;

    if (isset($booking) && $booking->check_in_date && $booking->check_out_date) {
        $ciCarbon = \Carbon\Carbon::parse($booking->check_in_date);
        $coCarbon = \Carbon\Carbon::parse($booking->check_out_date);
        $ciFormatted = ($daysIndo[$ciCarbon->dayOfWeek] ?? 'Senin') . ', ' . $ciCarbon->day . ' ' . ($monthsIndo[$ciCarbon->month - 1] ?? 'Januari') . ' ' . $ciCarbon->year;
        $coFormatted = ($daysIndo[$coCarbon->dayOfWeek] ?? 'Selasa') . ', ' . $coCarbon->day . ' ' . ($monthsIndo[$coCarbon->month - 1] ?? 'Januari') . ' ' . $coCarbon->year;
        $malamLabel = $booking->malam . ' malam';
    } else {
        $ciFormatted = '-';
        $coFormatted = '-';
        $malamLabel = '1 malam';
    }

    $fasilitasList = $unitSidebar && is_array($unitSidebar->fasilitas) ? $unitSidebar->fasilitas : [];
    $makananList = $unitSidebar && is_array($unitSidebar->makanan) ? $unitSidebar->makanan : [];
    $fasSplit = (int) ceil(count($fasilitasList) / 2);
    $fasCol1 = array_slice($fasilitasList, 0, $fasSplit);
    $fasCol2 = array_slice($fasilitasList, $fasSplit);

    if (isset($booking)) {
        if ($isCorpSidebar) {
            $paxVal = $booking->jumlah_pax ?: ($unitSidebar ? $unitSidebar->max_orang : 0);
            $guestLabel = $paxVal . ' Pax';
        } else {
            $guestLabel = ($unitSidebar ? $unitSidebar->max_orang : 0) . ' Dewasa';
            if ((int) $booking->tambahan_anak > 0) {
                $guestLabel .= ' + ' . $booking->tambahan_anak . ' Anak (>5 thn)';
            }
            if ((int) $booking->tambahan_dewasa > 0) {
                $guestLabel .= ' + ' . $booking->tambahan_dewasa . ' Dewasa (>17 thn)';
            }
        }
    } else {
        $guestLabel = '-';
    }
@endphp

<div class="pay-side-col">
    <div class="sidebar-card-cream">
        <h3>
            <iconify-icon icon="lucide:clipboard-list" class="text-xl"></iconify-icon> Rincian Reservasi
        </h3>

        <div class="sb-accom-title" id="dynSidebarJudul">{{ $unitSidebar->judul ?? '-' }}</div>

        <div class="sb-checkin">
            <div>
                <div class="label green">Check-in</div>
                <div class="date" id="dynCheckin">{{ $ciFormatted }}</div>
                <div class="time">Dari 14.00</div>
            </div>
            <div style="text-align:center;color:#888">
                <div id="dynMalam" style="font-size:0.75rem;font-weight:600">{{ $malamLabel }}</div>
                <div style="font-size:1.2rem;margin-top:-4px">→</div>
            </div>
            <div style="text-align:right">
                <div class="label red">Check-out</div>
                <div class="date" id="dynCheckout">{{ $coFormatted }}</div>
                <div class="time">Hingga 12.00</div>
            </div>
        </div>

        @if(!$isCorpSidebar && $unitSidebar)
        <div class="sb-bed">
            <div id="dynBed"><iconify-icon icon="lucide:bed-double" class="text-lg"></iconify-icon> {{ $unitSidebar->kasur ?? 'Queen Bed' }}</div>
            <div class="divider"></div>
            <div id="dynSmoking">
                <iconify-icon icon="{{ !empty($unitSidebar->merokok) ? 'lucide:cigarette' : 'lucide:cigarette-off' }}" class="text-lg"></iconify-icon>
                {{ !empty($unitSidebar->merokok) ? 'Boleh merokok di kamar' : 'Dilarang merokok' }}
            </div>
        </div>
        @endif

        <div class="sb-fasilitas">
            <div>
                <div class="col-title">Fasilitas {{ $isCorpSidebar ? 'Paket' : 'Kamar' }}:</div>
                <ul id="dynFasilitas1">
                    @foreach($fasCol1 as $f)
                        <li>{{ $f }}</li>
                    @endforeach
                </ul>
            </div>
            <div style="padding-top:1.4rem">
                <ul id="dynFasilitas2">
                    @foreach($fasCol2 as $f)
                        <li>{{ $f }}</li>
                    @endforeach
                </ul>
            </div>
            <div>
                <div class="col-title">Makanan &amp; Minuman:</div>
                <ul id="dynMakanan">
                    @foreach($makananList as $m)
                        <li>{{ $m }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="sb-guest">
            <iconify-icon icon="lucide:user" class="text-lg"></iconify-icon>
            <span id="dynGuestInfo">{{ $guestLabel }}</span>
        </div>

        <div class="sb-identity">
            <div>
                <div class="title">Identitas Pemesan:</div>
                <div class="row">
                    <iconify-icon icon="lucide:user-check" class="text-base mt-1"></iconify-icon>
                    <div class="details">
                        <div id="dynNama">{{ $booking->pemesan_nama ?? '-' }}</div>
                        <div id="dynHp">{{ $booking->pemesan_telp ?? '-' }}</div>
                        <div id="dynEmail">{{ $booking->pemesan_email ?? '-' }}</div>
                    </div>
                </div>
            </div>
            <div style="text-align:right">
                <div class="title">Nama Tamu:</div>
                <div class="row" style="justify-content:flex-end">
                    <iconify-icon icon="lucide:book-user" class="text-base mt-0.5"></iconify-icon>
                    <div class="details">
                        <div id="dynTamu">{{ $booking->nama_tamu ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
