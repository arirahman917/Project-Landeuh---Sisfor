<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\ActivityLog;
use App\Models\Booking;
use App\Models\CorporatePackage;
use App\Models\DateSetting;
use App\Services\BookingRescheduleService;
use App\Support\BookingPaymentSchema;
use App\Support\ReservationAvailability;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        BookingPaymentSchema::ensureColumns();
        ReservationAvailability::expireStalePendingBookings();

        $rawBookings = Booking::with(['accommodation', 'corporatePackage'])
            ->whereIn('status', ['success', 'reschedule_rejected', 'rescheduled', 'reschedule_pending', 'pending'])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $bookings = Booking::sortByNewestOrder($rawBookings);
        [$rootByBookingId, $minIdByRoot] = Booking::resolveGroupRootMap($bookings);
        $dateSettings = DateSetting::all();

        $formattedBookings = $bookings->values()->map(function (Booking $booking, int $index) use ($rootByBookingId, $minIdByRoot, $dateSettings) {
            $isCorporate = !is_null($booking->corporate_package_id);
            $targetUnit = $isCorporate ? $booking->corporatePackage : $booking->accommodation;

            if ($isCorporate && $booking->corporatePackage) {
                $paxVal = !empty($booking->jumlah_pax) ? $booking->jumlah_pax : $booking->corporatePackage->max_orang;
                $akomodasiLabel = $booking->corporatePackage->judul;
                $akomodasiCap   = '(' . $paxVal . ' pax)';
            } elseif (!$isCorporate && $booking->accommodation) {
                $akomodasiLabel = $booking->accommodation->judul;
                $akomodasiCap   = '(' . $booking->accommodation->max_orang . ' pax)';
            } else {
                $akomodasiLabel = '—';
                $akomodasiCap   = '';
            }

            $nights = $booking->nightDates();
            $isSamePrice = $targetUnit
                ? ((float) $targetUnit->harga_weekday === (float) $targetUnit->harga_weekend
                    && (float) $targetUnit->harga_weekend === (float) $targetUnit->harga_highseason)
                : false;
            $rootKey = $rootByBookingId[$booking->id] ?? (string) $booking->no_pesanan;

            return [
                'id'              => $booking->id,
                'noPesanan'       => $booking->no_pesanan,
                'pemesanNama'     => $booking->pemesan_nama,
                'pemesanTelp'     => $booking->pemesan_telp,
                'pemesanEmail'    => $booking->pemesan_email,
                'namaTamu'        => $booking->nama_tamu,
                'akomodasi'       => $akomodasiLabel,
                'akomodasiCap'    => $akomodasiCap,
                'malam'           => $booking->malam,
                'tanggalDipesan'  => $booking->created_at ? $booking->created_at->locale('id')->isoFormat('D MMM YYYY') : '-',
                'raw_date'        => $booking->created_at ? $booking->created_at->format('Y-m-d') : null,
                'createdAtTs'     => $booking->created_at ? $booking->created_at->timestamp : 0,
                'defaultOrder'    => $index,
                'groupOrderId'    => $minIdByRoot[$rootKey] ?? (int) $booking->id,
                'checkInRaw'      => $booking->check_in_date ? $booking->check_in_date->format('Y-m-d') : '',
                'checkin'         => $booking->check_in_date->locale('id')->isoFormat('ddd, D MMM YYYY'),
                'checkout'        => $booking->check_out_date->locale('id')->isoFormat('ddd, D MMM YYYY'),
                'bookedDates'     => $nights,
                'isContiguous'    => $booking->isContiguousSchedule(),
                'scheduleSummary' => $booking->formattedNightsSummary(),
                'categoryCounts'  => ReservationAvailability::countByCategory($nights, $dateSettings),
                'isSamePrice'     => $isSamePrice,
                'tambahanAnak'    => $booking->tambahan_anak,
                'tambahanDewasa'  => $booking->tambahan_dewasa,
                'total'           => $booking->total,
                'metode'          => $booking->metode_pembayaran,
                'status'          => $booking->status,
                'isCorporate'     => $isCorporate,
            ];
        });

        return view('admin.pesanan.index', compact('formattedBookings'));
    }

    public function forceReschedule(Request $request, BookingRescheduleService $rescheduleService)
    {
        BookingPaymentSchema::ensureColumns();

        try {
            $validated = $request->validate([
                'booking_id' => 'required|exists:bookings,id',
                'selected_dates' => 'nullable|array|min:1',
                'selected_dates.*' => 'date',
                'check_in_date' => 'nullable|date',
                'check_out_date' => 'nullable|date|after:check_in_date',
            ]);

            if (!empty($validated['selected_dates'])) {
                $selectedDates = ReservationAvailability::normalizeDateList($validated['selected_dates']);
            } elseif (!empty($validated['check_in_date']) && !empty($validated['check_out_date'])) {
                $bIn = Carbon::parse($validated['check_in_date'])->startOfDay();
                $bOut = Carbon::parse($validated['check_out_date'])->startOfDay();
                $selectedDates = ReservationAvailability::expandNightRange($bIn, $bOut);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan pilih tanggal reschedule yang valid.',
                ], 422);
            }

            if (empty($selectedDates)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan pilih tanggal reschedule yang valid.',
                ], 422);
            }

            $settings = DateSetting::all();
            $originalNoPesanan = '';

            $txResult = DB::transaction(function () use ($validated, $selectedDates, $settings, $rescheduleService, &$originalNoPesanan): array {
                $booking = Booking::where('id', $validated['booking_id'])->lockForUpdate()->firstOrFail();
                $originalNoPesanan = (string) $booking->no_pesanan;

                if (in_array($booking->status, ['failed', 'refunded'], true)) {
                    return [
                        'status' => 400,
                        'error' => 'Pesanan yang sudah dibatalkan atau direfund tidak dapat di-reschedule.',
                    ];
                }

                $originalNights = $booking->nightDates();
                $requiredNightCount = max(1, count($originalNights) ?: (int) $booking->malam);

                if (count($selectedDates) !== $requiredNightCount) {
                    return [
                        'status' => 400,
                        'error' => "Durasi menginap harus sama dengan pesanan awal yaitu {$requiredNightCount} malam (saat ini dipilih " . count($selectedDates) . ' malam).',
                    ];
                }

                $isCorporate = !is_null($booking->corporate_package_id);
                $target = $isCorporate
                    ? CorporatePackage::findOrFail($booking->corporate_package_id)
                    : Accommodation::findOrFail($booking->accommodation_id);

                $isSamePrice = ((float) $target->harga_weekday === (float) $target->harga_weekend
                    && (float) $target->harga_weekend === (float) $target->harga_highseason);
                if (!$isSamePrice) {
                    $origCounts = ReservationAvailability::countByCategory($originalNights, $settings);
                    $newCounts = ReservationAvailability::countByCategory($selectedDates, $settings);

                    foreach (['weekday' => 'Weekday', 'weekend' => 'Weekend', 'highseason' => 'Highseason'] as $catKey => $catLabel) {
                        if (($newCounts[$catKey] ?? 0) !== ($origCounts[$catKey] ?? 0)) {
                            return [
                                'status' => 400,
                                'error' => "Kuota kategori {$catLabel} harus tepat {$origCounts[$catKey]} malam (saat ini dipilih {$newCounts[$catKey]} malam).",
                            ];
                        }
                    }
                }

                $scope = ReservationAvailability::resolveScope($target, $isCorporate);
                ReservationAvailability::lockInventoryScope($scope);

                $unavailableMessage = $rescheduleService->findUnavailableReason(
                    $selectedDates,
                    $target,
                    $isCorporate,
                    $booking->id,
                    $scope
                );
                if ($unavailableMessage !== null) {
                    return [
                        'status' => 400,
                        'error' => $unavailableMessage,
                    ];
                }

                $resultingBookings = $rescheduleService->applyReschedule(
                    $booking,
                    $selectedDates,
                    $target,
                    $isCorporate,
                    $settings
                );

                return ['bookings' => $resultingBookings];
            });

            if (!empty($txResult['error'])) {
                return response()->json([
                    'success' => false,
                    'message' => $txResult['error'],
                ], $txResult['status'] ?? 400);
            }

            $resultingBookings = $txResult['bookings'];
            $primaryBooking = $resultingBookings->first();

            $scheduleDetail = $rescheduleService->formatScheduleLogSummary($resultingBookings);
            $splitNotice = $resultingBookings->count() > 1
                ? " (dipecah menjadi {$resultingBookings->count()} pesanan)"
                : '';
            ActivityLog::log("Melakukan Force Reschedule pesanan #{$originalNoPesanan}{$splitNotice} ke {$scheduleDetail}");

            $rescheduleService->notifyRescheduleSuccess($resultingBookings);

            $responseMsg = $resultingBookings->count() > 1
                ? "Tanggal booking berhasil diubah dan dipecah menjadi {$resultingBookings->count()} pesanan oleh Admin."
                : 'Tanggal booking berhasil diubah oleh Admin.';

            return response()->json([
                'success' => true,
                'message' => $responseMsg,
                'booking' => $primaryBooking,
                'bookings' => $resultingBookings->values(),
                'split_count' => $resultingBookings->count(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah tanggal: ' . $e->getMessage(),
            ], 400);
        }
    }

    public function destroy($id)
    {
        try {
            $booking = Booking::findOrFail($id);
            $noPesanan = $booking->no_pesanan;
            $namaPemesan = $booking->pemesan_nama;

            $booking->delete();

            ActivityLog::log('Menghapus pesanan #' . $noPesanan . ' (' . $namaPemesan . ')');

            return response()->json([
                'success' => true,
                'message' => "Pesanan #{$noPesanan} berhasil dihapus.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pesanan: ' . $e->getMessage(),
            ], 400);
        }
    }

    public function logPrintPdf(Request $request)
    {
        $bulan = $request->input('bulan', 'Semua Bulan');
        $tahun = $request->input('tahun', 'Semua Tahun');
        ActivityLog::log("Mencetak laporan PDF data pesanan (Bulan: {$bulan}, Tahun: {$tahun})");
        return response()->json(['success' => true]);
    }
}
