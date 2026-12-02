<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A booking / trip request submitted through the contact or home page form.
 * Shown as "Inquiries" in the admin panel.
 */
class TripRequest extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'quoted' => 'Quote sent',
        'booked' => 'Booked',
        'closed' => 'Closed',
    ];

    protected $fillable = [
        'tour_slug', 'tour_title', 'interest',
        'name', 'email', 'phone', 'country',
        'travel_date', 'days', 'adults', 'children',
        'accommodation', 'budget', 'message',
        'source', 'status', 'notes', 'ip',
    ];

    protected $casts = [
        'days' => 'integer',
        'adults' => 'integer',
        'children' => 'integer',
    ];
}
