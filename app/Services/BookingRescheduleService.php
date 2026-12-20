<?php

namespace App\Services;

use App\Mail\BookingSuccessMail;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\DateSetting;
use App\Support\ReservationAvailability;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingRescheduleService
{
    /**
     * Apply a validated reschedule date list to a booking.
     * Contiguous dates stay as 1 booking; non-contiguous dates split into
     * one booking per contiguous check-in/check-out block while preserving
     * original booking timestamp (`created_at`) and exact total sum.
     *
     * @param  string[]  $selectedDates  Sorted unique 'Y-m-d' night dates
     */
    public function applyReschedule(
        Booking $booking,
        array $selectedDates,
        $target,
        bool $isCorporate,
        ?Collection $dateSettings = null
    ): Collection {
        $sortedDates = ReservationAvailability::normalizeDateList($selectedDates);
        $ranges = ReservationAvailability::groupContiguousRanges($sortedDates);
        if (empty($ranges)) {
            throw new \InvalidArgumentException('Tanggal reschedule tidak boleh kosong.');
        }

        $settings = $dateSettings ?? DateSetting::all();
        $originalCreatedAt = $booking->created_at ? $booking->created_at->copy() : Carbon::now();
        $originalTotal = (float) $booking->total;
        $originalNoPesanan = (string) $booking->no_pesanan;
        $resolvedStatus = $booking->status === 'pending' ? 'pending' : 'rescheduled';

        $allocatedTotals = $this->allocateSplitTotals(
            $originalTotal,
            $ranges,
            $target,
            $isCorporate,
            (int) ($booking->tambahan_anak ?? 0),
            (int) ($booking->tambahan_dewasa ?? 0),
            $booking->jumlah_pax ? (int) $booking->jumlah_pax : null,
            $settings
        );

        $firstRange = $ranges[0];
        $booking->booked_dates = null;
        $booking->check_in_date = $firstRange['start'];
        $booking->check_out_date = $firstRange['end_exclusive'];
        $booking->malam = $firstRange['nights'];
        $booking->total = $allocatedTotals[0];
        $booking->reschedule_dates = null;
        $booking->reschedule_check_in = null;
        $booking->reschedule_check_out = null;
        $booking->status = $resolvedStatus;
        $booking->save();

        $resultingBookings = collect([$booking]);

        if (count($ranges) === 1) {
            return $resultingBookings;
        }

        $splitNumbers = $this->generateSplitBookingNumbers($originalNoPesanan, count($ranges) - 1);
        $syncedUpdatedAt = $booking->updated_at ? $booking->updated_at->copy() : Carbon::now();

        for ($i = 1, $totalRanges = count($ranges); $i < $totalRanges; $i++) {
            $range = $ranges[$i];
            $child = new Booking([
                'no_pesanan' => $splitNumbers[$i - 1],
                'midtrans_order_id' => $booking->midtrans_order_id,
                'midtrans_transaction_id' => $booking->midtrans_transaction_id,
                'accommodation_id' => $booking->accommodation_id,
                'corporate_package_id' => $booking->corporate_package_id,
                'pemesan_nama' => $booking->pemesan_nama,
                'pemesan_telp' => $booking->pemesan_telp,
                'pemesan_email' => $booking->pemesan_email,
                'nama_tamu' => $booking->nama_tamu,
                'check_in_date' => $range['start'],
                'check_out_date' => $range['end_exclusive'],
                'booked_dates' => null,
                'reschedule_check_in' => null,
                'reschedule_check_out' => null,
                'reschedule_dates' => null,
                'malam' => $range['nights'],
                'jumlah_pax' => $booking->jumlah_pax,
                'tambahan_anak' => (int) ($booking->tambahan_anak ?? 0),
                'tambahan_dewasa' => (int) ($booking->tambahan_dewasa ?? 0),
                'total' => $allocatedTotals[$i],
                'metode_pembayaran' => $booking->metode_pembayaran,
                'payment_payload' => $booking->payment_payload,
                'payment_expired_at' => $booking->payment_expired_at,
                'status' => $resolvedStatus,
            ]);
            $child->created_at = $originalCreatedAt;
            $child->updated_at = $syncedUpdatedAt;
            $child->save(['timestamps' => false]);

            $resultingBookings->push($child);
        }

        return $resultingBookings;
    }

    /**
     * Validate that all selected dates are free of inventory locks and holidays.
     */
    public function findUnavailableReason(
        array $selectedDates,
        $target,
        bool $isCorporate,
        ?int $excludeBookingId,
        array $scope,
        ?Collection $allPackages = null,
        ?Collection $globalLibur = null
    ): ?string {
        $globalHolidays = $globalLibur ?? DateSetting::where('type', 'libur_landeuh')->get();
        $packages = $allPackages ?? CorporatePackage::all();
        $effectiveBlocked = $isCorporate
            ? $target->effectiveBlockedDatesWithUnits($packages)
            : CorporatePackage::effectiveBlockedDatesForAccommodation($target, $packages);

        foreach ($selectedDates as $currentDate) {
            if (!ReservationAvailability::isNightAvailable($target, $isCorporate, $currentDate, $excludeBookingId, $scope)) {
                return $isCorporate
                    ? 'Maaf, tanggal ' . $currentDate . ' tidak tersedia karena paket corporate atau unit akomodasi terkait sudah terisi.'
                    : 'Maaf, tanggal ' . $currentDate . ' sudah penuh atau sedang dibooking melalui paket corporate.';
            }

            if (CorporatePackage::isDateInGlobalHoliday($currentDate, $globalHolidays)) {
                return 'Maaf, tanggal ' . $currentDate . ' diliburkan (Libur Global).';
            }

            if (CorporatePackage::isDateInBlockedList($effectiveBlocked, $currentDate)) {
                return 'Maaf, tanggal ' . $currentDate . ' diliburkan untuk kamar/paket ini.';
            }
        }

        return null;
    }

    /**
     * Regenerate E-Invoice PDFs and send consolidated Email & WhatsApp reschedule notifications.
     */
    public function notifyRescheduleSuccess(Collection $bookings): void
    {
        $primary = $bookings->first();
        if (!$primary instanceof Booking) {
            return;
        }

        $invoicesDir = storage_path('app/private/invoices');
        if (!file_exists($invoicesDir)) {
            @mkdir($invoicesDir, 0755, true);
        }

        $pdfAttachments = [];
        $primaryPdfContent = null;

        foreach ($bookings as $item) {
            try {
                $item->loadMissing(['accommodation', 'corporatePackage']);
                if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['booking' => $item])
                        ->setPaper('a4', 'portrait');
                    $pdfContent = $pdf->output();
                    $filename = 'Invoice_' . $item->no_pesanan . '.pdf';
                    @file_put_contents($invoicesDir . '/' . $filename, $pdfContent);

                    $pdfAttachments[$filename] = $pdfContent;
                    if ($primaryPdfContent === null) {
                        $primaryPdfContent = $pdfContent;
                    }
                }
            } catch (\Throwable $pdfEx) {
                Log::error('Failed to regenerate PDF on reschedule for #' . $item->no_pesanan . ': ' . $pdfEx->getMessage());
            }
        }

        if (!empty($primary->pemesan_email)) {
            try {
                Mail::to($primary->pemesan_email)->send(
                    new BookingSuccessMail(
                        $primary,
                        $primaryPdfContent,
                        true,
                        $bookings->count() > 1 ? $bookings : null,
                        $bookings->count() > 1 ? $pdfAttachments : []
                    )
                );
                Log::info('Email konfirmasi reschedule berhasil dikirim ke ' . $primary->pemesan_email . ' untuk pesanan #' . $primary->no_pesanan);
            } catch (\Throwable $mailEx) {
                Log::error('Failed to send email on reschedule: ' . $mailEx->getMessage());
            }
        }

        try {
            WhatsAppService::sendRescheduleApproved(
                $primary,
                $bookings->count() > 1 ? $bookings : null
            );
        } catch (\Throwable $waEx) {
            Log::error('Failed to send WA on reschedule: ' . $waEx->getMessage());
        }
    }

    /**
     * Format a human-readable activity log summary for single or split reschedules.
     */
    public function formatScheduleLogSummary(Collection $bookings): string
    {
        if ($bookings->count() <= 1) {
            $first = $bookings->first();
            return $first ? $first->formattedNightsSummary() : '-';
        }

        return $bookings->map(function (Booking $b) {
            return '#' . $b->no_pesanan . ' (' . $b->formattedNightsSummary() . ')';
        })->implode(', ');
    }

    /**
     * Allocate the original booking total across contiguous split blocks so that
     * each block reflects its night rate + extra guests and the sum matches exactly.
     *
     * @param  array<int, array{start: string, end_exclusive: string, nights: int}>  $ranges
     * @return float[]
     */
    private function allocateSplitTotals(
        float $originalTotal,
        array $ranges,
        $target,
        bool $isCorporate,
        int $tambahanAnak,
        int $tambahanDewasa,
        ?int $jumlahPax,
        Collection $settings
    ): array {
        if (count($ranges) <= 1) {
            return [$originalTotal];
        }

        $rawCosts = [];
        foreach ($ranges as $idx => $range) {
            $nights = ReservationAvailability::expandNightRange(
                Carbon::parse($range['start']),
                Carbon::parse($range['end_exclusive'])
            );
            $rawCosts[$idx] = $this->calculateRangeTotal(
                $nights,
                $target,
                $isCorporate,
                $tambahanAnak,
                $tambahanDewasa,
                $jumlahPax,
                $settings
            );
        }

        $sumRaw = array_sum($rawCosts);
        if (abs($sumRaw - $originalTotal) < 0.01) {
            return array_map(static fn ($c) => round($c, 2), $rawCosts);
        }

        $weights = $sumRaw > 0
            ? $rawCosts
            : array_map(static fn ($r) => max(1, (int) $r['nights']), $ranges);
        $weightSum = max(1.0, (float) array_sum($weights));

        $allocated = [];
        $running = 0.0;
        $lastIdx = count($ranges) - 1;

        for ($i = 0; $i < $lastIdx; $i++) {
            $part = round($originalTotal * ($weights[$i] / $weightSum));
            $allocated[$i] = $part;
            $running += $part;
        }
        $allocated[$lastIdx] = round($originalTotal - $running, 2);

        return $allocated;
    }

    /**
     * Compute authoritative night + extra guest total for a contiguous block.
     *
     * @param  string[]  $nightYmds
     */
    private function calculateRangeTotal(
        array $nightYmds,
        $target,
        bool $isCorporate,
        int $tambahanAnak,
        int $tambahanDewasa,
        ?int $jumlahPax,
        Collection $settings
    ): float {
        $hargaWeekday = (float) ($target->harga_weekday ?? 0);
        $hargaWeekend = (float) ($target->harga_weekend ?? 0);
        $hargaHighseason = (float) ($target->harga_highseason ?? 0);
        $isCorporatePricing = ($isCorporate || in_array($target->jenis ?? '', ['Corporate Glamping', 'Corporate Cabin'], true))
            && !empty($jumlahPax);

        $roomTotal = 0.0;
        foreach ($nightYmds as $ymd) {
            $type = ReservationAvailability::classifyDateType($ymd, $settings);
            $nightPrice = match ($type) {
                'highseason' => $hargaHighseason,
                'weekend' => $hargaWeekend,
                default => $hargaWeekday,
            };
            if ($isCorporatePricing) {
                $nightPrice *= $jumlahPax;
            }
            $roomTotal += $nightPrice;
        }

        $nightCount = count($nightYmds);
        $extraAnak = $tambahanAnak * 75000 * $nightCount;
        $extraDewasa = $tambahanDewasa * 100000 * $nightCount;

        return $roomTotal + $extraAnak + $extraDewasa;
    }

    /**
     * Generate collision-free split booking numbers derived from the original booking number.
     *
     * @return string[]
     */
    private function generateSplitBookingNumbers(string $currentNoPesanan, int $neededCount): array
    {
        $prefix = $currentNoPesanan;
        if (preg_match('/^(.+)-(\d+)$/', $currentNoPesanan, $matches)) {
            $base = $matches[1];
            $hasSiblingOrParent = Booking::where('no_pesanan', $base)->exists()
                || Booking::where('no_pesanan', 'like', $base . '-%')
                    ->where('no_pesanan', '!=', $currentNoPesanan)
                    ->exists();
            if ($hasSiblingOrParent) {
                $prefix = $base;
            }
        }

        $generated = [];
        $suffix = 2;
        while (count($generated) < $neededCount) {
            $candidate = $prefix . '-' . $suffix;
            $suffix++;

            if (in_array($candidate, $generated, true)) {
                continue;
            }
            if (Booking::where('no_pesanan', $candidate)->exists()) {
                continue;
            }

            $generated[] = $candidate;
        }

        return $generated;
    }
}
