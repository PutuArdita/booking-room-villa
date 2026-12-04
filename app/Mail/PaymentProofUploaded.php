<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PaymentProofUploaded extends Mailable
{
    public function __construct(public Booking $booking)
    {
        $this->booking->loadMissing('rooms.roomType');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Perlu verifikasi: bukti pembayaran ' . $this->booking->code,
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.admin-payment-uploaded');
    }
}
