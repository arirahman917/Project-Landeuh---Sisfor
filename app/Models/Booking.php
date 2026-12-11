<?php

namespace App\Models;

use App\Support\ReservationAvailability;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_pesanan',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'accommodation_id',
        'corporate_package_id',
        'pemesan_nama',
        'pemesan_telp',
        'pemesan_email',
        'nama_tamu',
        'check_in_date',
        'check_out_date',
        'booked_dates',
        'reschedule_check_in',
        'reschedule_check_out',
        'reschedule_dates',
        'malam',
        'jumlah_pax',
        'tambahan_anak',
        'tambahan_dewasa',
        'total',
        'metode_pembayaran',
        'payment_payload',
        'payment_expired_at',
        'status',
    ];

    protected $casts = [
        'check_in_date' => 'date:Y-m-d',
        'check_out_date' => 'date:Y-m-d',
        'booked_dates' => 'array',
        'reschedule_check_in' => 'date:Y-m-d',
        'reschedule_check_out' => 'date:Y-m-d',
        'reschedule_dates' => 'array',
        'payment_payload' => 'array',
        'payment_expired_at' => 'datetime',
    ];

    public function accommodation()
    {
        return $this->belongsTo(Accommodation::class);
    }

    public function corporatePackage()
    {
        return $this->belongsTo(CorporatePackage::class);
    }

    /**
     * Resolve the authoritative payment expiration timestamp for this booking.
     */
    public function resolvePaymentExpiry(int $timeoutMinutes = 30): ?Carbon
    {
        if ($this->payment_expired_at) {
            return $this->payment_expired_at instanceof Carbon
                ? $this->payment_expired_at->copy()
                : Carbon::parse($this->payment_expired_at);
        }

        if (!$this->created_at) {
            return null;
        }

        return $this->created_at instanceof Carbon
            ? $this->created_at->copy()->addMinutes($timeoutMinutes)
            : Carbon::parse($this->created_at)->addMinutes($timeoutMinutes);
    }

    /**
     * Return sorted unique night dates ('Y-m-d') occupied by this booking.
     *
     * @return string[]
     */
    public function nightDates(): array
    {
        $explicit = ReservationAvailability::normalizeDateList($this->booked_dates ?? []);
        if (!empty($explicit)) {
            return $explicit;
        }

        if (!$this->check_in_date || !$this->check_out_date) {
            return [];
        }

        return ReservationAvailability::expandNightRange(
            Carbon::parse($this->check_in_date),
            Carbon::parse($this->check_out_date)
        );
    }

    /**
     * Return sorted unique night dates ('Y-m-d') requested for pending reschedule.
     *
     * @return string[]
     */
    public function rescheduleNightDates(): array
    {
        $explicit = ReservationAvailability::normalizeDateList($this->reschedule_dates ?? []);
        if (!empty($explicit)) {
            return $explicit;
        }

        if (!$this->reschedule_check_in || !$this->reschedule_check_out) {
            return [];
        }

        return ReservationAvailability::expandNightRange(
            Carbon::parse($this->reschedule_check_in),
            Carbon::parse($this->reschedule_check_out)
        );
    }

    /**
     * Determine whether this booking covers the given night ('Y-m-d').
     */
    public function coversDate(string $dateYmd): bool
    {
        $explicit = ReservationAvailability::normalizeDateList($this->booked_dates ?? []);
        if (!empty($explicit)) {
            return in_array($dateYmd, $explicit, true);
        }

        if (!$this->check_in_date || !$this->check_out_date) {
            return false;
        }

        $ci = $this->check_in_date instanceof Carbon
            ? $this->check_in_date->format('Y-m-d')
            : substr((string) $this->check_in_date, 0, 10);
        $co = $this->check_out_date instanceof Carbon
            ? $this->check_out_date->format('Y-m-d')
            : substr((string) $this->check_out_date, 0, 10);

        return $ci <= $dateYmd && $co > $dateYmd;
    }

    /**
     * Whether the booking's occupied nights form a single unbroken contiguous span.
     */
    public function isContiguousSchedule(): bool
    {
        $nights = $this->nightDates();
        if (empty($nights)) {
            return true;
        }

        return count(ReservationAvailability::groupContiguousRanges($nights)) <= 1;
    }

    /**
     * Format occupied night dates into compact Indonesian human-readable label.
     */
    public function formattedNightsSummary(bool $forReschedule = false): string
    {
        $nights = $forReschedule ? $this->rescheduleNightDates() : $this->nightDates();
        return ReservationAvailability::formatNightsSummary($nights);
    }

    /**
     * Map each booking ID to its root order group and earliest group ID
     * so split reschedule orders stay grouped cleanly under newest-first sorting.
     *
     * @return array{0: array<int, string>, 1: array<string, int>}
     */
    public static function resolveGroupRootMap(Collection $bookings): array
    {
        $existingNos = $bookings->pluck('no_pesanan')->filter()->flip()->all();
        $prefixCounts = [];
        $candidateRoots = [];

        foreach ($bookings as $b) {
            $no = (string) $b->no_pesanan;
            if (preg_match('/^(.+)-(\d+)$/', $no, $matches)) {
                $base = $matches[1];
                $candidateRoots[$b->id] = $base;
                $prefixCounts[$base] = ($prefixCounts[$base] ?? 0) + 1;
            }
        }

        $rootByBookingId = [];
        $minIdByRoot = [];

        foreach ($bookings as $b) {
            $no = (string) $b->no_pesanan;
            $base = $candidateRoots[$b->id] ?? null;
            $isSplitSibling = $base !== null && (isset($existingNos[$base]) || ($prefixCounts[$base] ?? 0) > 1);
            $root = $isSplitSibling ? $base : $no;

            $rootByBookingId[$b->id] = $root;
            if (!isset($minIdByRoot[$root]) || (int) $b->id < $minIdByRoot[$root]) {
                $minIdByRoot[$root] = (int) $b->id;
            }
        }

        return [$rootByBookingId, $minIdByRoot];
    }

    /**
     * Sort bookings by newest booking creation timestamp first while keeping
     * split reschedule children grouped together in chronological check-in order.
     */
    public static function sortByNewestOrder(Collection $bookings): Collection
    {
        if ($bookings->count() <= 1) {
            return $bookings->values();
        }

        [$rootByBookingId, $minIdByRoot] = static::resolveGroupRootMap($bookings);

        return $bookings->sort(function (self $a, self $b) use ($rootByBookingId, $minIdByRoot): int {
            $tsA = $a->created_at ? $a->created_at->timestamp : 0;
            $tsB = $b->created_at ? $b->created_at->timestamp : 0;
            if ($tsA !== $tsB) {
                return $tsB <=> $tsA;
            }

            $rootA = $rootByBookingId[$a->id] ?? (string) $a->no_pesanan;
            $rootB = $rootByBookingId[$b->id] ?? (string) $b->no_pesanan;
            $groupIdA = $minIdByRoot[$rootA] ?? (int) $a->id;
            $groupIdB = $minIdByRoot[$rootB] ?? (int) $b->id;
            if ($groupIdA !== $groupIdB) {
                return $groupIdB <=> $groupIdA;
            }

            $ciA = $a->check_in_date ? $a->check_in_date->format('Y-m-d') : '';
            $ciB = $b->check_in_date ? $b->check_in_date->format('Y-m-d') : '';
            if ($ciA !== $ciB) {
                return strcmp($ciA, $ciB);
            }

            return (int) $a->id <=> (int) $b->id;
        })->values();
    }

    /**
     * Find all sibling orders belonging to the same split reschedule group,
     * sorted chronologically by check-in date.
     */
    public static function findSplitSiblings(self $booking): Collection
    {
        $no = (string) $booking->no_pesanan;
        if ($no === '') {
            return collect([$booking]);
        }

        $root = $no;
        if (preg_match('/^(.+)-(\d+)$/', $no, $matches)) {
            $base = $matches[1];
            $hasParentOrSibling = static::where('no_pesanan', $base)->exists()
                || static::where('no_pesanan', 'like', $base . '-%')
                    ->where('id', '!=', $booking->id)
                    ->exists();
            if ($hasParentOrSibling) {
                $root = $base;
            }
        }

        $pattern = '/^' . preg_quote($root, '/') . '(?:-\d+)?$/';
        $candidates = static::with(['accommodation', 'corporatePackage'])
            ->where(function ($q) use ($root) {
                $q->where('no_pesanan', $root)
                    ->orWhere('no_pesanan', 'like', $root . '-%');
            })
            ->whereNotIn('status', ['failed', 'refunded'])
            ->orderBy('check_in_date', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->filter(fn (self $item) => preg_match($pattern, (string) $item->no_pesanan) === 1)
            ->values();

        return $candidates->isNotEmpty() ? $candidates : collect([$booking]);
    }
}
