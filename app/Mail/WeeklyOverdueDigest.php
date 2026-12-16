<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class WeeklyOverdueDigest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Collection $overdueItems) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[StockPilot] Weekly Overdue Digest — ' . $this->overdueItems->count() . ' item(s) overdue as of ' . now()->format('M d, Y'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.weekly-overdue-digest',
        );
    }
}
