<?php

namespace App\Support;

use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\DateSetting;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReservationAvailability
{
    /**
     * Resolve corporate packages and individual accommodations that compete for the same inventory.
     *
     * @return array{corporate_package_ids: int[], accommodation_ids: int[], total_unit_slots: int}
     */
    public static function resolveScope(
        $target,
        bool $isCorporate,
        ?Collection $allPackages = null,
        ?Collection $allAccommodations = null
    ): array {
        $packages = $allPackages ?? CorporatePackage::all();
        $accommodations = $allAccommodations ?? Accommodation::all(['id', 'jenis', 'slot']);

        if ($isCorporate) {
            /** @var CorporatePackage $target */
            $overlappingPackages = $target->overlappingPackages($packages);
            $relatedAccomIds = $target->relatedAccommodationIds($packages, $accommodations);
            $totalUnitSlots = !empty($relatedAccomIds)
                ? (int) $accommodations->whereIn('id', $relatedAccomIds)->sum('slot')
                : (int) $target->slot;

            return [
                'corporate_package_ids' => $overlappingPackages->pluck('id')->map(fn ($id) => (int) $id)->all(),
                'accommodation_ids' => $relatedAccomIds,
                'total_unit_slots' => $totalUnitSlots,
            ];
        }

        /** @var Accommodation $target */
        $matchingPackages = CorporatePackage::matchingAccommodation($target, $packages);

        return [
            'corporate_package_ids' => $matchingPackages->pluck('id')->map(fn ($id) => (int) $id)->all(),
            'accommodation_ids' => [(int) $target->id],
            'total_unit_slots' => (int) $target->slot,
        ];
    }

    /**
     * Determine whether any conflicting active corporate booking covers the given night.
     */
    private static function hasCorporateConflict(array $corpIds, string $dateYmd, ?int $excludeBookingId = null): bool
    {
        if (empty($corpIds)) {
            return false;
        }

        return Booking::whereIn('corporate_package_id', $corpIds)
            ->when($excludeBookingId, fn ($q) => $q->where('id', '!=', $excludeBookingId))
            ->whereNotIn('status', ['failed', 'refunded'])
            ->whereDate('check_in_date', '<=', $dateYmd)
            ->whereDate('check_out_date', '>', $dateYmd)
            ->exists();
    }

    /**
     * Count active unit bookings across the given accommodation IDs covering the given night.
     */
    private static function countUnitBookingsForNight(array $accomIds, string $dateYmd, ?int $excludeBookingId = null): int
    {
        if (empty($accomIds)) {
            return 0;
        }

        return Booking::whereIn('accommodation_id', $accomIds)
            ->when($excludeBookingId, fn ($q) => $q->where('id', '!=', $excludeBookingId))
            ->whereNotIn('status', ['failed', 'refunded'])
            ->whereDate('check_in_date', '<=', $dateYmd)
            ->whereDate('check_out_date', '>', $dateYmd)
            ->count();
    }

    /**
     * Check whether a single night (YYYY-MM-DD) has available capacity for the target unit or corporate package.
     */
    public static function isNightAvailable(
        $target,
        bool $isCorporate,
        string $dateYmd,
        ?int $excludeBookingId = null,
        ?array $scope = null
    ): bool {
        $scope ??= static::resolveScope($target, $isCorporate);

        if (static::hasCorporateConflict($scope['corporate_package_ids'], $dateYmd, $excludeBookingId)) {
            return false;
        }

        if ($isCorporate) {
            $totalUnitSlots = $scope['total_unit_slots'];
            if (empty($scope['accommodation_ids']) || $totalUnitSlots <= 0) {
                return true;
            }

            return static::countUnitBookingsForNight($scope['accommodation_ids'], $dateYmd, $excludeBookingId) < $totalUnitSlots;
        }

        return static::countUnitBookingsForNight([(int) $target->id], $dateYmd, $excludeBookingId) < (int) $target->slot;
    }

    /**
     * Compute the minimum remaining slot count across every night in [checkIn, checkOut).
     */
    public static function remainingSlotsForRange(
        $target,
        bool $isCorporate,
        Carbon $checkIn,
        Carbon $checkOut,
        ?int $excludeBookingId = null
    ): int {
        $scope = static::resolveScope($target, $isCorporate);
        $corpIds = $scope['corporate_package_ids'];
        $totalSlots = (int) $target->slot;
        $minRemaining = $isCorporate && $scope['total_unit_slots'] > 0
            ? $scope['total_unit_slots']
            : $totalSlots;

        for ($d = $checkIn->copy(); $d->lt($checkOut); $d->addDay()) {
            $dateYmd = $d->format('Y-m-d');

            if (static::hasCorporateConflict($corpIds, $dateYmd, $excludeBookingId)) {
                return 0;
            }

            if ($isCorporate) {
                $unitSlots = $scope['total_unit_slots'] > 0 ? $scope['total_unit_slots'] : $totalSlots;
                $regularCount = static::countUnitBookingsForNight($scope['accommodation_ids'], $dateYmd, $excludeBookingId);
                $remaining = max(0, $unitSlots - $regularCount);
            } else {
                $unitCount = static::countUnitBookingsForNight([(int) $target->id], $dateYmd, $excludeBookingId);
                $remaining = max(0, $totalSlots - $unitCount);
            }

            if ($remaining < $minRemaining) {
                $minRemaining = $remaining;
            }
        }

        return max(0, $minRemaining);
    }

    /**
     * Evaluate availability for a single night using pre-fetched booking collections (used in 365-day calendar loops).
     */
    public static function isNightAvailableFromCollections(
        bool $isCorporate,
        string $dateYmd,
        Collection $corpBookings,
        Collection $unitBookings,
        int $targetSlots,
        int $totalUnitSlots,
        ?int $excludeBookingId = null
    ): bool {
        $hasCorpConflict = $corpBookings->contains(function ($b) use ($dateYmd, $excludeBookingId) {
            if ($excludeBookingId && (int) $b->id === $excludeBookingId) {
                return false;
            }
            return $b->check_in_date->format('Y-m-d') <= $dateYmd
                && $b->check_out_date->format('Y-m-d') > $dateYmd;
        });

        if ($hasCorpConflict) {
            return false;
        }

        $unitCount = $unitBookings->filter(function ($b) use ($dateYmd, $excludeBookingId) {
            if ($excludeBookingId && (int) $b->id === $excludeBookingId) {
                return false;
            }
            return $b->check_in_date->format('Y-m-d') <= $dateYmd
                && $b->check_out_date->format('Y-m-d') > $dateYmd;
        })->count();

        if ($isCorporate) {
            return $totalUnitSlots <= 0 || $unitCount < $totalUnitSlots;
        }

        return $unitCount < $targetSlots;
    }

    /**
     * Mark pending bookings past the 30-minute window as 'failed' so abandoned overview/payment drafts unlock.
     */
    public static function expireStalePendingBookings(): int
    {
        $now = Carbon::now();
        $cutoff = $now->copy()->subMinutes(MidtransService::PAYMENT_TIMEOUT_MINUTES);

        return Booking::where('status', 'pending')
            ->where(function ($q) use ($cutoff, $now) {
                $q->where('created_at', '<=', $cutoff)
                    ->orWhere(function ($q2) use ($now) {
                        $q2->whereNotNull('payment_expired_at')
                            ->where('payment_expired_at', '<=', $now);
                    });
            })
            ->update(['status' => 'failed']);
    }

    /**
     * Compute a fast database version token covering inventory, booking state transitions, and holiday dates.
     */
    public static function computeCatalogVersion(string $scope = 'all'): string
    {
        $activeQuery = Booking::whereNotIn('status', ['failed', 'refunded']);

        return md5(implode('|', [
            $scope,
            (string) Booking::count(),
            (string) (Booking::max('id') ?? 0),
            (string) (Booking::max('updated_at') ?? ''),
            (string) (clone $activeQuery)->count(),
            (string) ((clone $activeQuery)->sum('id') ?? 0),
            (string) Booking::where('status', 'pending')->count(),
            (string) ((clone $activeQuery)->max('check_in_date') ?? ''),
            (string) ((clone $activeQuery)->max('check_out_date') ?? ''),
            (string) CorporatePackage::count(),
            (string) (CorporatePackage::max('updated_at') ?? ''),
            (string) Accommodation::count(),
            (string) (Accommodation::max('updated_at') ?? ''),
            (string) DateSetting::count(),
            (string) (DateSetting::max('updated_at') ?? ''),
        ]));
    }

    /**
     * Build a compact live availability payload for /akomodasi and /paket-corporate realtime polling.
     */
    public static function buildCatalogSnapshot(string $scope = 'all'): array
    {
        static::expireStalePendingBookings();
        $version = static::computeCatalogVersion($scope);

        $packages = CorporatePackage::all();
        $accommodations = Accommodation::with(['bookings' => function ($q) {
            $q->whereNotIn('status', ['failed', 'refunded'])
                ->select(['id', 'accommodation_id', 'check_in_date', 'check_out_date', 'status']);
        }])->get(['id', 'jenis', 'slot', 'blocked_dates']);

        $activeCorpBookings = Booking::whereNotNull('corporate_package_id')
            ->whereNotIn('status', ['failed', 'refunded'])
            ->get(['id', 'corporate_package_id', 'check_in_date', 'check_out_date', 'status'])
            ->groupBy('corporate_package_id');

        $formatYmd = static function ($value): string {
            return is_object($value) ? $value->format('Y-m-d') : substr((string) $value, 0, 10);
        };

        $payload = [
            'libur_landeuh' => DateSetting::where('type', 'libur_landeuh')
                ->get(['id', 'type', 'name', 'dates'])
                ->toArray(),
        ];

        if ($scope === 'all' || $scope === 'akomodasi') {
            $accomMap = [];
            foreach ($accommodations as $item) {
                $myBlocked = $item->blocked_dates ?: [];
                foreach ($packages as $cp) {
                    if (in_array((int) $item->id, array_map('intval', (array) ($cp->accommodation_ids ?? [])), true)) {
                        $myBlocked = array_merge($myBlocked, $cp->effectiveBlockedDates($packages));
                    }
                }

                $unitBookings = $item->bookings->map(static function ($b) use ($formatYmd): array {
                    return [
                        'check_in_date' => $formatYmd($b->check_in_date),
                        'check_out_date' => $formatYmd($b->check_out_date),
                        'status' => $b->status,
                    ];
                })->values()->all();

                $matchingPackages = CorporatePackage::matchingAccommodation($item, $packages);
                $matchedCorp = collect();
                foreach ($matchingPackages as $mp) {
                    $matchedCorp = $matchedCorp->merge($activeCorpBookings->get($mp->id, collect()));
                }
                $slotCount = max(1, (int) $item->slot);
                foreach ($matchedCorp->unique('id') as $cb) {
                    $ci = $formatYmd($cb->check_in_date);
                    $co = $formatYmd($cb->check_out_date);
                    for ($i = 0; $i < $slotCount; $i++) {
                        $unitBookings[] = [
                            'check_in_date' => $ci,
                            'check_out_date' => $co,
                            'status' => 'success',
                        ];
                    }
                }

                $accomMap[(string) $item->id] = [
                    'bookings' => $unitBookings,
                    'blocked_dates' => CorporatePackage::deduplicateBlockedDates($myBlocked),
                ];
            }
            $payload['accommodations'] = $accomMap;
        }

        if ($scope === 'all' || $scope === 'corporate') {
            $allAccomsKeyed = $accommodations->keyBy('id');
            $individualBookings = Booking::whereNotNull('accommodation_id')
                ->whereNotIn('status', ['failed', 'refunded'])
                ->get(['id', 'accommodation_id', 'check_in_date', 'check_out_date', 'status']);

            $effectiveBlockedByCat = [];
            foreach ($packages as $pkg) {
                $cat = $pkg->categoryKey();
                if (!isset($effectiveBlockedByCat[$cat])) {
                    $effectiveBlockedByCat[$cat] = $pkg->effectiveBlockedDates($packages);
                }
            }

            $corpMap = [];
            foreach ($packages as $pkg) {
                $overlapping = $pkg->overlappingPackages($packages);
                $relatedCorp = collect();
                foreach ($overlapping as $op) {
                    $relatedCorp = $relatedCorp->merge($activeCorpBookings->get($op->id, collect()));
                }

                $relatedAccomIds = $pkg->relatedAccommodationIds($packages, $allAccomsKeyed);
                $relatedInd = $individualBookings->filter(
                    static fn ($b) => in_array((int) $b->accommodation_id, $relatedAccomIds, true)
                );

                $totalUnitSlots = (int) $allAccomsKeyed->only($relatedAccomIds)->sum('slot');
                $pkgBlocked = $effectiveBlockedByCat[$pkg->categoryKey()] ?? ($pkg->blocked_dates ?? []);
                $assocBlocked = $allAccomsKeyed->only(array_map('intval', (array) ($pkg->accommodation_ids ?? [])))
                    ->pluck('blocked_dates')
                    ->filter()
                    ->flatten(1)
                    ->toArray();

                $corpMap['pkg_' . $pkg->id] = [
                    'id' => (int) $pkg->id,
                    'maxUnits' => $totalUnitSlots > 0 ? $totalUnitSlots : (int) $pkg->slot,
                    'bookings' => $relatedCorp->unique('id')->values()->map(static function ($b) use ($formatYmd): array {
                        return [
                            'ci' => $formatYmd($b->check_in_date),
                            'co' => $formatYmd($b->check_out_date),
                            'st' => $b->status,
                        ];
                    })->all(),
                    'indBookings' => $relatedInd->values()->map(static function ($b) use ($formatYmd): array {
                        return [
                            'ci' => $formatYmd($b->check_in_date),
                            'co' => $formatYmd($b->check_out_date),
                            'st' => $b->status,
                        ];
                    })->all(),
                    'blockedDates' => array_merge($pkgBlocked, $assocBlocked),
                ];
            }
            $payload['corporate'] = $corpMap;
        }

        $payload['version'] = $version;

        return $payload;
    }
}
