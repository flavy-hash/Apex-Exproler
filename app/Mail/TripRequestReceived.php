<?php

namespace App\Mail;

use App\Models\TripRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Sent to the company (SITE_EMAIL) when someone submits a trip request.
 */
class TripRequestReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public TripRequest $tripRequest) {}

    public function envelope(): Envelope
    {
        $subject = 'New trip request from '.$this->tripRequest->name;
        if ($this->tripRequest->tour_title) {
            $subject .= ': '.$this->tripRequest->tour_title;
        }

        return new Envelope(
            subject: $subject,
            replyTo: [new Address($this->tripRequest->email, $this->tripRequest->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.trip-request');
    }
}
