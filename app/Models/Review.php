<?php

namespace App\Models;

use App\Models\Concerns\ResolvesImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * A guest review shown in the "What travellers say" section. Managed in the admin panel.
 */
class Review extends Model
{
    use ResolvesImages;

    public const SOURCES = [
        'website' => 'Website / email',
        'tripadvisor' => 'Tripadvisor',
        'google' => 'Google',
        'safaribookings' => 'SafariBookings',
        'other' => 'Other',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'photos' => 'array',
        'photo_urls' => 'array',
        'rating' => 'integer',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderByDesc('id');
    }

    /** Featured reviews for the home/about pages, in the shape the reviews partial uses. */
    public static function featuredCards(int $limit = 3): Collection
    {
        return static::published()->where('is_featured', true)->take($limit)->get()->map->toCard();
    }

    public function toCard(): array
    {
        return [
            'name' => $this->name,
            'from' => $this->country,
            'date' => $this->travel_date,
            'rating' => $this->rating,
            'trip' => $this->trip,
            'title' => $this->title,
            'text' => $this->text,
            'photos' => array_slice($this->imageList('photos', 'photo_urls'), 0, 2),
        ];
    }
}
