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
     * Lock all inventory records in the resolved scope inside an active DB transaction.
     */
    public static function lockInventoryScope(array $scope): void
    {
        if (!empty($scope['accommodation_ids'])) {
            Accommodation::whereIn('id', $scope['accommodation_ids'])
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);
        }
        if (!empty($scope['corporate_package_ids'])) {
            CorporatePackage::whereIn('id', $scope['corporate_package_ids'])
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);
        }
    }

    /**
     * Normalize an array of dates into sorted unique 'Y-m-d' strings.
     *
     * @param  iterable<mixed>  $dates
     * @return string[]
     */
    public static function normalizeDateList($dates): array
    {
        if (is_string($dates)) {
            $decoded = json_decode($dates, true);
            $dates = is_array($decoded) ? $decoded : explode(',', $dates);
        }
        if (!is_iterable($dates)) {
            return [];
        }

        $normalized = [];
        foreach ($dates as $item) {
            $raw = trim((string) $item);
            if ($raw === '') {
                continue;
            }
            try {
                $ymd = Carbon::parse($raw)->format('Y-m-d');
                $normalized[$ymd] = $ymd;
            } catch (\Throwable $e) {
                continue;
            }
        }
        $list = array_values($normalized);
        sort($list);

        return $list;
    }

    /**
     * Expand [checkIn, checkOut) into individual night 'Y-m-d' strings.
     *
     * @return string[]
     */
    public static function expandNightRange(Carbon $checkIn, Carbon $checkOut): array
    {
        $nights = [];
        for ($d = $checkIn->copy()->startOfDay(); $d->lt($checkOut->copy()->startOfDay()); $d->addDay()) {
            $nights[] = $d->format('Y-m-d');
        }

        return $nights;
    }

    /**
     * Group sorted 'Y-m-d' night dates into contiguous [start, end_exclusive) blocks.
     *
     * @param  string[]  $nightDates
     * @return array<int, array{start: string, end_exclusive: string, nights: int}>
     */
    public static function groupContiguousRanges(array $nightDates): array
    {
        $sorted = static::normalizeDateList($nightDates);
        if (empty($sorted)) {
            return [];
        }

        $ranges = [];
        $blockStart = Carbon::parse($sorted[0]);
        $prev = $blockStart->copy();

        for ($i = 1, $len = count($sorted); $i < $len; $i++) {
            $cur = Carbon::parse($sorted[$i]);
            if ($cur->equalTo($prev->copy()->addDay())) {
                $prev = $cur;
                continue;
            }
            $ranges[] = [
                'start' => $blockStart->format('Y-m-d'),
                'end_exclusive' => $prev->copy()->addDay()->format('Y-m-d'),
                'nights' => $blockStart->diffInDays($prev) + 1,
            ];
            $blockStart = $cur->copy();
            $prev = $cur;
        }

        $ranges[] = [
            'start' => $blockStart->format('Y-m-d'),
            'end_exclusive' => $prev->copy()->addDay()->format('Y-m-d'),
            'nights' => $blockStart->diffInDays($prev) + 1,
        ];

        return $ranges;
    }

    /**
     * Classify a date into 'weekday', 'weekend', or 'highseason' consistently with DateSetting rules.
     */
    public static function classifyDateType(string|Carbon $dateValue, ?Collection $settings = null): string
    {
        $settings ??= DateSetting::all();
        $date = $dateValue instanceof Carbon ? $dateValue->copy() : Carbon::parse($dateValue);
        $dateStr = $date->format('Y-m-d');
        $daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', "Jum'at", 'Sabtu'];
        $dayName = $daysIndo[$date->dayOfWeek];

        foreach ($settings->where('type', 'highseason') as $hs) {
            if ($hs->dates && str_contains($hs->dates, $dateStr)) {
                return 'highseason';
            }
        }

        $weSetting = $settings->firstWhere('type', 'weekend');
        if ($weSetting && $weSetting->dates) {
            $altDayName = $date->dayOfWeek === 5 ? 'Jumat' : $dayName;
            if (str_contains($weSetting->dates, $dateStr)
                || str_contains($weSetting->dates, $dayName)
                || str_contains($weSetting->dates, $altDayName)) {
                return 'weekend';
            }
        }

        return 'weekday';
    }

    /**
     * Count night dates per tariff category ('weekday', 'weekend', 'highseason').
     *
     * @param  string[]  $nightDates
     * @return array{weekday: int, weekend: int, highseason: int}
     */
    public static function countByCategory(array $nightDates, ?Collection $settings = null): array
    {
        $settings ??= DateSetting::all();
        $counts = ['weekday' => 0, 'weekend' => 0, 'highseason' => 0];

        foreach (static::normalizeDateList($nightDates) as $ymd) {
            $type = static::classifyDateType($ymd, $settings);
            $counts[$type] = ($counts[$type] ?? 0) + 1;
        }

        return $counts;
    }

    /**
     * Format night dates into a readable Indonesian summary string.
     *
     * @param  string[]  $nightDates
     */
    public static function formatNightsSummary(array $nightDates): string
    {
        $sorted = static::normalizeDateList($nightDates);
        if (empty($sorted)) {
            return '-';
        }

        return collect($sorted)
            ->map(fn (string $d) => Carbon::parse($d)->locale('id')->isoFormat('D MMM YYYY'))
            ->implode(', ');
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
            ->get(['id', 'check_in_date', 'check_out_date', 'booked_dates'])
            ->contains(fn (Booking $b) => $b->coversDate($dateYmd));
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
            ->get(['id', 'check_in_date', 'check_out_date', 'booked_dates'])
            ->filter(fn (Booking $b) => $b->coversDate($dateYmd))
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
            return $b->coversDate($dateYmd);
        });

        if ($hasCorpConflict) {
            return false;
        }

        $unitCount = $unitBookings->filter(function ($b) use ($dateYmd, $excludeBookingId) {
            if ($excludeBookingId && (int) $b->id === $excludeBookingId) {
                return false;
            }
            return $b->coversDate($dateYmd);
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
        BookingPaymentSchema::ensureColumns();

        $now = Carbon::now();
        $cutoff = $now->copy()->subMinutes(MidtransService::PAYMENT_TIMEOUT_MINUTES);

        return Booking::where('status', 'pending')
            ->where(function ($q) use ($cutoff, $now) {
                $q->where(function ($q1) use ($now) {
                    $q1->whereNotNull('payment_expired_at')
                        ->where('payment_expired_at', '<=', $now);
                })->orWhere(function ($q2) use ($cutoff) {
                    $q2->whereNull('payment_expired_at')
                        ->where('created_at', '<=', $cutoff);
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

        $corpDigest = md5((string) CorporatePackage::orderBy('id')
            ->get(['id', 'jenis', 'jenis_akomodasi', 'accommodation_ids', 'blocked_dates', 'updated_at'])
            ->toJson());

        $accomDigest = md5((string) Accommodation::orderBy('id')
            ->get(['id', 'jenis', 'slot', 'blocked_dates', 'updated_at'])
            ->toJson());

        $dateSettingsDigest = md5((string) DateSetting::orderBy('id')
            ->get(['id', 'type', 'dates', 'updated_at'])
            ->toJson());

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
            $corpDigest,
            $accomDigest,
            $dateSettingsDigest,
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
                ->select(['id', 'accommodation_id', 'check_in_date', 'check_out_date', 'booked_dates', 'status']);
        }])->get(['id', 'jenis', 'slot', 'blocked_dates']);

        $activeCorpBookings = Booking::whereNotNull('corporate_package_id')
            ->whereNotIn('status', ['failed', 'refunded'])
            ->get(['id', 'corporate_package_id', 'check_in_date', 'check_out_date', 'booked_dates', 'status'])
            ->groupBy('corporate_package_id');

        $expandRanges = static function (Booking $b): array {
            $ranges = static::groupContiguousRanges($b->nightDates());
            if (!empty($ranges)) {
                return $ranges;
            }
            $ci = $b->check_in_date instanceof Carbon ? $b->check_in_date->format('Y-m-d') : substr((string) $b->check_in_date, 0, 10);
            $co = $b->check_out_date instanceof Carbon ? $b->check_out_date->format('Y-m-d') : substr((string) $b->check_out_date, 0, 10);

            return [['start' => $ci, 'end_exclusive' => $co, 'nights' => 1]];
        };

        $payload = [
            'libur_landeuh' => DateSetting::where('type', 'libur_landeuh')
                ->get(['id', 'type', 'name', 'dates'])
                ->toArray(),
        ];

        if ($scope === 'all' || $scope === 'akomodasi') {
            $accomMap = [];
            foreach ($accommodations as $item) {
                $unitBookings = [];
                foreach ($item->bookings as $b) {
                    foreach ($expandRanges($b) as $range) {
                        $unitBookings[] = [
                            'check_in_date' => $range['start'],
                            'check_out_date' => $range['end_exclusive'],
                            'status' => $b->status,
                        ];
                    }
                }

                $matchingPackages = CorporatePackage::matchingAccommodation($item, $packages);
                $matchedCorp = collect();
                foreach ($matchingPackages as $mp) {
                    $matchedCorp = $matchedCorp->merge($activeCorpBookings->get($mp->id, collect()));
                }
                $slotCount = max(1, (int) $item->slot);
                foreach ($matchedCorp->unique('id') as $cb) {
                    foreach ($expandRanges($cb) as $range) {
                        for ($i = 0; $i < $slotCount; $i++) {
                            $unitBookings[] = [
                                'check_in_date' => $range['start'],
                                'check_out_date' => $range['end_exclusive'],
                                'status' => 'success',
                            ];
                        }
                    }
                }

                $accomMap[(string) $item->id] = [
                    'bookings' => $unitBookings,
                    'blocked_dates' => CorporatePackage::effectiveBlockedDatesForAccommodation($item, $packages),
                ];
            }
            $payload['accommodations'] = $accomMap;
        }

        if ($scope === 'all' || $scope === 'corporate') {
            $allAccomsKeyed = $accommodations->keyBy('id');
            $individualBookings = Booking::whereNotNull('accommodation_id')
                ->whereNotIn('status', ['failed', 'refunded'])
                ->get(['id', 'accommodation_id', 'check_in_date', 'check_out_date', 'booked_dates', 'status']);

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

                $corpBookingsList = [];
                foreach ($relatedCorp->unique('id') as $b) {
                    foreach ($expandRanges($b) as $range) {
                        $corpBookingsList[] = [
                            'ci' => $range['start'],
                            'co' => $range['end_exclusive'],
                            'st' => $b->status,
                        ];
                    }
                }

                $indBookingsList = [];
                foreach ($relatedInd as $b) {
                    foreach ($expandRanges($b) as $range) {
                        $indBookingsList[] = [
                            'ci' => $range['start'],
                            'co' => $range['end_exclusive'],
                            'st' => $b->status,
                        ];
                    }
                }

                $corpMap['pkg_' . $pkg->id] = [
                    'id' => (int) $pkg->id,
                    'maxUnits' => $totalUnitSlots > 0 ? $totalUnitSlots : (int) $pkg->slot,
                    'bookings' => $corpBookingsList,
                    'indBookings' => $indBookingsList,
                    'blockedDates' => $pkg->effectiveBlockedDatesWithUnits($packages, $allAccomsKeyed),
                ];
            }
            $payload['corporate'] = $corpMap;
        }

        $payload['version'] = $version;

        return $payload;
    }
}
