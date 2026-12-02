<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Sends a quote to the guest with the PDF attached. Replies go to SITE_EMAIL.
 */
class QuoteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Quote $quote, public ?string $personalMessage = null) {}

    public function envelope(): Envelope
    {
        $replyTo = config('quotes.company.email');

        return new Envelope(
            subject: "Your quote {$this->quote->number}: {$this->quote->title}",
            replyTo: $replyTo ? [new Address($replyTo, config('quotes.company.name'))] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.quote');
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->quote->pdf()->output(), $this->quote->fileName())
                ->withMime('application/pdf'),
        ];
    }
}
