<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Locale;

/**
 * A page view on the public website. Shown in /admin → Insights → Visitor activity.
 */
class PageView extends Model
{
    use MassPrunable;

    public $timestamps = false;

    public const PAGE_TYPES = [
        'home' => 'Home',
        'tours' => 'Tours list',
        'tour' => 'Tour / package',
        'stays' => 'Stays list',
        'stay' => 'Accommodation',
        'activities' => 'Activities',
        'blog' => 'Blog list',
        'blog_post' => 'Blog post',
        'about' => 'About us',
        'contact' => 'Contact',
        'other' => 'Other',
    ];

    public const DEVICES = ['desktop' => 'Desktop', 'mobile' => 'Mobile', 'tablet' => 'Tablet'];

    /** Sources grouped for the dashboard chart. Anything not listed counts as "Other websites". */
    public const SOURCE_GROUPS = [
        'Direct' => ['direct'],
        'Search engines' => ['google', 'bing', 'duckduckgo'],
        'Social media' => ['youtube', 'tiktok', 'instagram', 'facebook', 'whatsapp', 'x', 'linkedin', 'pinterest'],
        'Review sites' => ['tripadvisor', 'safaribookings'],
    ];

    public static function sourceGroup(string $source): string
    {
        foreach (self::SOURCE_GROUPS as $group => $sources) {
            if (in_array($source, $sources, true)) {
                return $group;
            }
        }

        return 'Other websites';
    }

    protected $guarded = ['id'];

    protected $casts = [
        'viewed_at' => 'datetime',
        'is_entry' => 'boolean',
    ];

    /** Old page views are deleted by `php artisan model:prune` (scheduled daily). */
    public function prunable(): Builder
    {
        return static::where('viewed_at', '<', now()->subDays(config('visitors.retention_days', 365)));
    }

    /** Source keys => labels, including the non-site sources. */
    public static function sourceOptions(): array
    {
        return collect(config('visitors.sources'))
            ->map(fn (array $source) => $source[0])
            ->merge(['other' => 'Other website', 'direct' => 'Direct / internal'])
            ->all();
    }

    public static function sourceLabel(?string $source): string
    {
        return self::sourceOptions()[$source] ?? ucfirst((string) $source);
    }

    public static function countryName(?string $code): string
    {
        if (! $code) {
            return 'Unknown';
        }

        $name = class_exists(Locale::class) ? Locale::getDisplayRegion('-'.$code, 'en') : null;

        return $name && $name !== $code ? $name : $code;
    }
}
