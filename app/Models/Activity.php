<?php

namespace App\Models;

use App\Models\Concerns\ResolvesImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * A day trip or experience shown on /activities. Managed in the admin panel.
 */
class Activity extends Model
{
    use ResolvesImages;

    protected $guarded = ['id'];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('title');
    }

    public static function cards(): Collection
    {
        return static::published()->get()->map->toCard();
    }

    public function toCard(): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'location' => $this->location,
            'duration' => $this->duration,
            'type' => $this->type,
            'image' => $this->mainImage(),
            'summary' => $this->summary,
        ];
    }
}
