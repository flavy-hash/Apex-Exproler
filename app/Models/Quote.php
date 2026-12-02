<?php

namespace App\Models;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A price quote for a guest. Managed in /admin → Quotes, sent as a PDF.
 */
class Quote extends Model
{
    public const STATUSES = [
        'draft' => 'Draft',
        'sent' => 'Sent',
        'accepted' => 'Accepted',
        'declined' => 'Declined',
        'expired' => 'Expired',
    ];

    protected $guarded = ['id'];

    /** Same defaults as the database, so a new quote is complete before it is saved. */
    protected $attributes = [
        'currency' => 'USD',
        'status' => 'draft',
        'discount' => 0,
        'deposit_percent' => 30,
        'adults' => 2,
        'children' => 0,
    ];

    protected $casts = [
        'items' => 'array',
        'included' => 'array',
        'excluded' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'valid_until' => 'date',
        'sent_at' => 'datetime',
        'discount' => 'float',
        'deposit_percent' => 'integer',
        'adults' => 'integer',
        'children' => 'integer',
    ];

    protected static function booted(): void
    {
        // Number quotes per year once the id is known: Q-2026-0001.
        static::created(function (Quote $quote) {
            if (! $quote->number) {
                $quote->updateQuietly(['number' => sprintf('Q-%s-%04d', $quote->created_at->format('Y'), $quote->id)]);
            }
        });
    }

    public function tripRequest(): BelongsTo
    {
        return $this->belongsTo(TripRequest::class);
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function subtotal(): float
    {
        return round(collect($this->items ?? [])->sum(fn ($item) => (float) ($item['quantity'] ?? 0) * (float) ($item['unit_price'] ?? 0)), 2);
    }

    public function total(): float
    {
        return max(0, round($this->subtotal() - (float) $this->discount, 2));
    }

    public function deposit(): float
    {
        return round($this->total() * $this->deposit_percent / 100, 2);
    }

    public function money(float $amount): string
    {
        $currency = $this->currency ?: config('quotes.currency', 'USD');
        $symbol = ['USD' => '$', 'EUR' => '€', 'GBP' => '£'][$currency] ?? $currency.' ';

        return $symbol.number_format($amount, 2);
    }

    public function travellers(): string
    {
        return $this->adults.' '.($this->adults === 1 ? 'adult' : 'adults')
            .($this->children ? ', '.$this->children.' '.($this->children === 1 ? 'child' : 'children') : '');
    }

    public function fileName(): string
    {
        return ($this->number ?: 'quote').'.pdf';
    }

    /** The quote as a PDF document. */
    public function pdf(): \Barryvdh\DomPDF\PDF
    {
        $this->loadMissing('tour.itinerary');

        return Pdf::loadView('pdf.quote', ['quote' => $this])
            ->setPaper('a4')
            ->setOption('isFontSubsettingEnabled', true); // embed only the characters used: much smaller files
    }

    /** Is outgoing email set up (not just written to the log file)? */
    public static function canEmail(): bool
    {
        return ! in_array(config('mail.default'), ['log', 'array', null], true);
    }
}
