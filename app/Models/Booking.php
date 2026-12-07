<?php

namespace App\Models;

use App\Support\ReservationAvailability;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
