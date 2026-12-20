<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Support\ReservationAvailability;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing.index');
    }

    public function privacyPolicy()
    {
        return view('legal.document', [
            'docType' => 'privacy',
        ]);
    }

    public function termsOfService()
    {
        return view('legal.document', [
            'docType' => 'terms',
        ]);
    }

    public function akomodasi()
    {
        ReservationAvailability::expireStalePendingBookings();

        $accommodations = Accommodation::with(['bookings' => function($query) {
                $query->whereNotIn('status', ['failed', 'refunded']);
            }])->get();
        $dateSettings = \App\Models\DateSetting::all();

        $corpPackages = \App\Models\CorporatePackage::all();

        // Group active corporate package bookings by corporate_package_id
        $corpBookingsByPkgId = \App\Models\Booking::whereNotNull('corporate_package_id')
            ->whereNotIn('status', ['failed', 'refunded'])
            ->get(['id', 'corporate_package_id', 'check_in_date', 'check_out_date', 'booked_dates', 'status'])
            ->groupBy('corporate_package_id');

        $accommodations->transform(function ($item) use ($corpBookingsByPkgId, $corpPackages) {
            $item->gambar          = $this->normalizeWebpImages($item->gambar);
            $item->hargaWeekday    = $item->harga_weekday;
            $item->hargaWeekend    = $item->harga_weekend;
            $item->hargaHighseason = $item->harga_highseason;
            $item->maxOrang        = $item->max_orang;

            $item->blocked_dates = \App\Models\CorporatePackage::effectiveBlockedDatesForAccommodation($item, $corpPackages);

            // Inject active corporate bookings for matching category / overlapping packages as full unit occupancy
            $matchingPackages = \App\Models\CorporatePackage::matchingAccommodation($item, $corpPackages);
            $matchedCorpBookings = collect();
            foreach ($matchingPackages as $mp) {
                $matchedCorpBookings = $matchedCorpBookings->merge($corpBookingsByPkgId->get($mp->id, collect()));
            }
            $matchedCorpBookings = $matchedCorpBookings->unique('id')->values();

            $expandedBookings = [];
            foreach ($item->bookings as $b) {
                $ranges = ReservationAvailability::groupContiguousRanges($b->nightDates());
                foreach ($ranges as $r) {
                    $expandedBookings[] = [
                        'check_in_date'  => $r['start'],
                        'check_out_date' => $r['end_exclusive'],
                        'status'         => $b->status,
                    ];
                }
            }

            if ($matchedCorpBookings->isNotEmpty()) {
                $slotCount = max(1, (int) $item->slot);
                foreach ($matchedCorpBookings as $cb) {
                    foreach (ReservationAvailability::groupContiguousRanges($cb->nightDates()) as $r) {
                        for ($i = 0; $i < $slotCount; $i++) {
                            $expandedBookings[] = [
                                'check_in_date'  => $r['start'],
                                'check_out_date' => $r['end_exclusive'],
                                'status'         => 'success',
                            ];
                        }
                    }
                }
            }

            $item->setRelation('bookings', collect($expandedBookings));
            $item->bookedDates = collect($expandedBookings)->map(fn ($b) => $b['check_in_date'] . ' -> ' . $b['check_out_date']);

            return $item;
        });

        return view('akomodasi.akomodasi_detail', compact('accommodations', 'dateSettings'));
    }

    public function corporate()
    {
        ReservationAvailability::expireStalePendingBookings();

        // Pastikan 6 paket corporate tersedia di database
        if (\App\Models\CorporatePackage::count() < 6) {
            try {
                \Artisan::call('db:seed', ['--class' => 'CorporatePackageSeeder', '--force' => true]);
            } catch (\Throwable $e) {
                \Log::info('Auto-seed corporate package notice: ' . $e->getMessage());
            }
        }

        $accommodations = \App\Models\CorporatePackage::with(['bookings' => function($query) {
                $query->whereNotIn('status', ['failed', 'refunded']);
            }])->get();

        $dateSettings = \App\Models\DateSetting::all();
        $allIndividualAccoms = Accommodation::all(['id', 'jenis', 'slot', 'blocked_dates'])->keyBy('id');

        // Ambil semua corporate booking aktif agar seluruh paket sejenis atau beririsan unit saling memblokir
        $corpBookingsByPkgId = \App\Models\Booking::whereNotNull('corporate_package_id')
            ->whereNotIn('status', ['failed', 'refunded'])
            ->get(['id', 'corporate_package_id', 'check_in_date', 'check_out_date', 'booked_dates', 'status'])
            ->groupBy('corporate_package_id');

        $effectiveBlockedByCategory = [];
        foreach ($accommodations as $pkg) {
            $cat = $pkg->categoryKey();
            if (!isset($effectiveBlockedByCategory[$cat])) {
                $effectiveBlockedByCategory[$cat] = $pkg->effectiveBlockedDates($accommodations);
            }
        }

        // Get all active individual bookings once, then map to every package sharing that category or unit ID
        $individualBookings = \App\Models\Booking::whereNotNull('accommodation_id')
            ->whereNotIn('status', ['failed', 'refunded'])
            ->get(['id', 'accommodation_id', 'check_in_date', 'check_out_date', 'booked_dates', 'status']);

        $indBookingsPerPackage = [];

        $accommodations->transform(function ($item) use (
            $accommodations,
            $allIndividualAccoms,
            $corpBookingsByPkgId,
            $effectiveBlockedByCategory,
            $individualBookings,
            &$indBookingsPerPackage
        ) {
            $item->setAttribute('gambar', $this->normalizeWebpImages($item->gambar));
            $item->setAttribute('blocked_dates', $effectiveBlockedByCategory[$item->categoryKey()] ?? ($item->blocked_dates ?? []));

            $overlappingPackages = $item->overlappingPackages($accommodations);
            $relatedBookings = collect();
            foreach ($overlappingPackages as $op) {
                $relatedBookings = $relatedBookings->merge($corpBookingsByPkgId->get($op->id, collect()));
            }
            $relatedBookings = $relatedBookings->unique('id')->values();

            $expandedCorpBookings = collect();
            foreach ($relatedBookings as $booking) {
                foreach (ReservationAvailability::groupContiguousRanges($booking->nightDates()) as $r) {
                    $expandedCorpBookings->push((object) [
                        'check_in_date'  => $r['start'],
                        'check_out_date' => $r['end_exclusive'],
                        'status'         => $booking->status,
                    ]);
                }
            }
            $item->bookedDates = $expandedCorpBookings->map(fn ($b) => $b->check_in_date . ' -> ' . $b->check_out_date);
            $item->setRelation('bookings', $expandedCorpBookings);

            $relatedAccomIds = $item->relatedAccommodationIds($accommodations, $allIndividualAccoms);
            $expandedIndBookings = collect();
            foreach ($individualBookings->filter(fn ($b) => in_array((int) $b->accommodation_id, $relatedAccomIds, true)) as $ib) {
                foreach (ReservationAvailability::groupContiguousRanges($ib->nightDates()) as $r) {
                    $expandedIndBookings->push((object) [
                        'id'               => $ib->id,
                        'accommodation_id' => $ib->accommodation_id,
                        'check_in_date'    => $r['start'],
                        'check_out_date'   => $r['end_exclusive'],
                        'status'           => $ib->status,
                    ]);
                }
            }
            $indBookingsPerPackage[$item->id] = $expandedIndBookings->values();

            $relatedUnitSlots = $allIndividualAccoms->only($relatedAccomIds)->sum('slot');
            $item->setAttribute('total_unit_slots', $relatedUnitSlots > 0 ? (int) $relatedUnitSlots : (int) $item->slot);
            $item->setAttribute(
                'assoc_blocked_dates',
                \App\Models\CorporatePackage::deduplicateBlockedDates(
                    $allIndividualAccoms->only($relatedAccomIds)
                        ->pluck('blocked_dates')
                        ->filter()
                        ->flatten(1)
                        ->toArray()
                )
            );

            // Map keys for JS compatibility
            $item->hargaWeekday = $item->harga_weekday;
            $item->hargaWeekend = $item->harga_weekend;
            $item->hargaHighseason = $item->harga_highseason;
            $item->maxOrang = $item->max_orang;
            return $item;
        });

        return view('akomodasi.corporate', compact('accommodations', 'dateSettings', 'indBookingsPerPackage'));
    }

    /**
     * Prefer local .webp siblings over .jpg/.jpeg/.png to bypass CDN image proxy CORS injection.
     */
    private function normalizeWebpImages(mixed $images): array
    {
        $list = is_array($images)
            ? $images
            : (json_decode((string) ($images ?? '[]'), true) ?: []);

        return array_values(array_map(function ($path) {
            if (!is_string($path) || $path === '') {
                return $path;
            }
            if (preg_match('#^(?:https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
                return $path;
            }
            if (!preg_match('/\.(jpe?g|png)$/i', $path)) {
                return $path;
            }
            $webpPath = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);
            if ($webpPath !== null && file_exists(public_path(ltrim($webpPath, '/')))) {
                return $webpPath;
            }
            return $path;
        }, $list));
    }
}
