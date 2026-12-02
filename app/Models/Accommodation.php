<?php

namespace App\Models;

use App\Models\Concerns\ResolvesImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * A lodge, camp or hotel shown on /accommodations. Managed in the admin panel.
 */
class Accommodation extends Model
{
    use ResolvesImages;

    protected $guarded = ['id'];

    protected $casts = [
        'parks' => 'array',
        'gallery' => 'array',
        'gallery_urls' => 'array',
        'amenities' => 'array',
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('name');
    }

    /** Published stays as arrays, in the shape the public views use. */
    public static function cards(): Collection
    {
        return static::published()->get()->map->toCard();
    }

    public function toCard(): array
    {
        $image = $this->mainImage();

        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'location' => $this->location,
            'type' => $this->type,
            'level' => $this->level,
            'parks' => $this->parks ?? [],
            'image' => $image,
            'gallery' => $this->imageList('gallery', 'gallery_urls'),
            'summary' => $this->summary,
            'description' => collect(preg_split('/\R{2,}/', trim((string) $this->description)))->filter()->values()->all(),
            'amenities' => $this->amenities ?? [],
            'best_for' => $this->best_for,
        ];
    }
}
