<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Booking;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $pdfContent;

    /**
     * Create a new message instance.
     */
    public function __construct(Booking $booking, $pdfContent)
    {
        $this->booking = $booking;
        $this->pdfContent = $pdfContent;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address', 'info@landeuhvillage.com');
        $fromName = config('mail.from.name');
        if (empty($fromName) || $fromName === '${APP_NAME}' || str_contains((string) $fromName, '${')) {
            $fromName = 'Landeuh Village Riverside';
        }

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            subject: 'E-Invoice Pemesanan Landeuh Village - ' . $this->booking->no_pesanan,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->pdfContent, 'Invoice_'.$this->booking->no_pesanan.'.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
