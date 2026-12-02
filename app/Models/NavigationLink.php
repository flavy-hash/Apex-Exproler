<?php

namespace App\Models;

use App\Models\Concerns\ResolvesImages;
use App\Support\Navigation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A link inside a header dropdown, with an optional hover preview.
 */
class NavigationLink extends Model
{
    use ResolvesImages;

    protected $guarded = ['id'];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Navigation::flush());
        static::deleted(fn () => Navigation::flush());
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(NavigationMenu::class, 'navigation_menu_id');
    }
}
