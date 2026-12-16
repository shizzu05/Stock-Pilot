<?php

namespace App\Mail;

use App\Models\BorrowRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BorrowRequestNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public BorrowRequest $borrowRequest) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[StockPilot] New Borrow Request – {$this->borrowRequest->event_name} on {$this->borrowRequest->event_date->format('M d, Y')}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.borrow-request-notification',
        );
    }
}
