<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingAccessCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking,
        public string $accessCode,
        public string $accessUrl
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Your Booking Access Code [{$this->booking->booking_reference}] - ".config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking_access_code',
        );
    }
}
