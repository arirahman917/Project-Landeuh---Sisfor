<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class BookingSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Data booking.
     */
    public $booking;
    public $pdfContent;
    public $isReschedule;
    public $splitBookings;
    public $extraAttachments;

    /**
     * Create a new message instance.
     *
     * @param  array<string, string>  $extraAttachments
     */
    public function __construct(
        Booking $booking,
        $pdfContent = null,
        bool $isReschedule = false,
        ?Collection $splitBookings = null,
        array $extraAttachments = []
    ) {
        $this->booking = $booking;
        $this->pdfContent = $pdfContent;
        $this->isReschedule = $isReschedule || $booking->status === 'rescheduled';
        $this->splitBookings = $splitBookings;
        $this->extraAttachments = $extraAttachments;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $splitCount = $this->splitBookings instanceof Collection ? $this->splitBookings->count() : 0;
        $orderRef = $splitCount > 1
            ? $this->booking->no_pesanan . ' & ' . ($splitCount - 1) . ' Lainnya'
            : $this->booking->no_pesanan;

        $subject = $this->isReschedule
            ? 'Konfirmasi Perubahan Jadwal (Reschedule) & E-Invoice – Landeuh Village Riverside [' . $orderRef . ']'
            : 'Konfirmasi Reservasi & E-Invoice – Landeuh Village Riverside [' . $orderRef . ']';

        $fromAddress = config('mail.from.address', 'info@landeuhvillage.com');
        $fromName = config('mail.from.name');
        if (empty($fromName) || $fromName === '${APP_NAME}' || str_contains((string) $fromName, '${')) {
            $fromName = 'Landeuh Village Riverside';
        }

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.booking_success',
            with: [
                'booking' => $this->booking,
                'isReschedule' => $this->isReschedule,
                'splitBookings' => $this->splitBookings,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        if (!empty($this->extraAttachments)) {
            $list = [];
            foreach ($this->extraAttachments as $filename => $bytes) {
                if (!$bytes) {
                    continue;
                }
                $list[] = Attachment::fromData(fn () => $bytes, (string) $filename)
                    ->withMime('application/pdf');
            }
            if (!empty($list)) {
                return $list;
            }
        }

        if ($this->pdfContent) {
            return [
                Attachment::fromData(fn () => $this->pdfContent, 'Invoice_' . $this->booking->no_pesanan . '.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
