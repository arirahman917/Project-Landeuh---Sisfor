<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        return view('landing.index');
    }

    public function akomodasi()
    {
        $accommodations = Accommodation::with(['bookings' => function($query) {
                $query->whereNotIn('status', ['failed', 'refunded']);
            }])->get();
        $dateSettings = \App\Models\DateSetting::all();

        $corpPackages = \App\Models\CorporatePackage::all();

        // Group active corporate package bookings by corporate_package_id
        $corpBookingsByPkgId = \App\Models\Booking::whereNotNull('corporate_package_id')
            ->whereNotIn('status', ['failed', 'refunded'])
            ->get(['id', 'corporate_package_id', 'check_in_date', 'check_out_date', 'status'])
            ->groupBy('corporate_package_id');

        $accommodations->transform(function ($item) use ($corpBookingsByPkgId, $corpPackages) {
            $item->hargaWeekday    = $item->harga_weekday;
            $item->hargaWeekend    = $item->harga_weekend;
            $item->hargaHighseason = $item->harga_highseason;
            $item->maxOrang        = $item->max_orang;

            $myBlockedDates = $item->blocked_dates ?: [];
            foreach ($corpPackages as $cp) {
                if (in_array((int) $item->id, array_map('intval', (array) ($cp->accommodation_ids ?? [])), true)) {
                    $myBlockedDates = array_merge($myBlockedDates, $cp->effectiveBlockedDates($corpPackages));
                }
            }
            $item->blocked_dates = \App\Models\CorporatePackage::deduplicateBlockedDates($myBlockedDates);

            // Inject active corporate bookings for matching category / overlapping packages as full unit occupancy
            $matchingPackages = \App\Models\CorporatePackage::matchingAccommodation($item, $corpPackages);
            $matchedCorpBookings = collect();
            foreach ($matchingPackages as $mp) {
                $matchedCorpBookings = $matchedCorpBookings->merge($corpBookingsByPkgId->get($mp->id, collect()));
            }
            $matchedCorpBookings = $matchedCorpBookings->unique('id')->values();

            if ($matchedCorpBookings->isNotEmpty()) {
                $existingBookings = $item->bookings->toArray();
                $slotCount = max(1, (int) $item->slot);
                foreach ($matchedCorpBookings as $cb) {
                    $checkInIso = is_object($cb->check_in_date)
                        ? $cb->check_in_date->format('Y-m-d\TH:i:s.000000\Z')
                        : $cb->check_in_date;
                    $checkOutIso = is_object($cb->check_out_date)
                        ? $cb->check_out_date->format('Y-m-d\TH:i:s.000000\Z')
                        : $cb->check_out_date;

                    for ($i = 0; $i < $slotCount; $i++) {
                        $existingBookings[] = [
                            'check_in_date'  => $checkInIso,
                            'check_out_date' => $checkOutIso,
                            'status'         => 'success',
                        ];
                    }
                }
                $item->setRelation('bookings', collect($existingBookings));
            }

            $bookedDates = $item->bookings->map(function ($booking) {
                $cin  = is_array($booking) ? $booking['check_in_date']  : $booking->check_in_date;
                $cout = is_array($booking) ? $booking['check_out_date'] : $booking->check_out_date;
                return (is_object($cin) ? $cin->format('Y-m-d') : substr($cin, 0, 10))
                    . ' -> '
                    . (is_object($cout) ? $cout->format('Y-m-d') : substr($cout, 0, 10));
            });
            $item->bookedDates = $bookedDates;

            return $item;
        });

        return view('akomodasi.akomodasi_detail', compact('accommodations', 'dateSettings'));
    }

    public function corporate()
    {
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
            ->get(['id', 'corporate_package_id', 'check_in_date', 'check_out_date', 'status'])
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
            ->get(['id', 'accommodation_id', 'check_in_date', 'check_out_date', 'status']);

        $indBookingsPerPackage = [];

        $accommodations->transform(function ($item) use (
            $accommodations,
            $allIndividualAccoms,
            $corpBookingsByPkgId,
            $effectiveBlockedByCategory,
            $individualBookings,
            &$indBookingsPerPackage
        ) {
            $item->setAttribute('blocked_dates', $effectiveBlockedByCategory[$item->categoryKey()] ?? ($item->blocked_dates ?? []));

            $overlappingPackages = $item->overlappingPackages($accommodations);
            $relatedBookings = collect();
            foreach ($overlappingPackages as $op) {
                $relatedBookings = $relatedBookings->merge($corpBookingsByPkgId->get($op->id, collect()));
            }
            $relatedBookings = $relatedBookings->unique('id')->values();

            $bookedDates = $relatedBookings->map(function ($booking) {
                $cin  = is_object($booking->check_in_date) ? $booking->check_in_date->format('Y-m-d') : substr($booking->check_in_date, 0, 10);
                $cout = is_object($booking->check_out_date) ? $booking->check_out_date->format('Y-m-d') : substr($booking->check_out_date, 0, 10);
                return $cin . ' -> ' . $cout;
            });
            $item->bookedDates = $bookedDates;

            // Relasikan seluruh booking corporate yang tumpang-tindih ke item ini untuk kalender JS
            $item->setRelation('bookings', $relatedBookings);

            $relatedAccomIds = $item->relatedAccommodationIds($accommodations, $allIndividualAccoms);
            $indBookingsPerPackage[$item->id] = $individualBookings->filter(function ($b) use ($relatedAccomIds) {
                return in_array((int) $b->accommodation_id, $relatedAccomIds, true);
            })->values();

            $relatedUnitSlots = $allIndividualAccoms->only($relatedAccomIds)->sum('slot');
            $item->setAttribute('total_unit_slots', $relatedUnitSlots > 0 ? (int) $relatedUnitSlots : (int) $item->slot);
            $item->setAttribute(
                'assoc_blocked_dates',
                $allIndividualAccoms->only(array_map('intval', (array) ($item->accommodation_ids ?? [])))
                    ->pluck('blocked_dates')
                    ->filter()
                    ->flatten(1)
                    ->toArray()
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
}
