<?php

namespace App\Support;

use App\Models\Accommodation;
use App\Models\Booking;
use App\Models\CorporatePackage;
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
}
