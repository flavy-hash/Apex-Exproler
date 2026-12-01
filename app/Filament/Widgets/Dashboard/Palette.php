<?php

namespace App\Filament\Widgets\Dashboard;

/**
 * Chart colours for the dashboard, in the site's safari palette.
 */
final class Palette
{
    public const GREEN = '#3f6b4f';

    public const ORANGE = '#c27a1f';

    public const COLORS = ['#3f6b4f', '#c27a1f', '#8fb07a', '#e0c08a', '#4f8a8b', '#d9822b', '#a3b18a', '#7a5c3e', '#b8c4a0'];

    /** One colour per item, cycling through the palette. */
    public static function take(int $count): array
    {
        return array_map(fn ($i) => self::COLORS[$i % count(self::COLORS)], range(0, max(0, $count - 1)));
    }

    /** Shared chart options: no gridline clutter, whole numbers only. */
    public static function axisOptions(bool $horizontal = false): array
    {
        $valueAxis = $horizontal ? 'x' : 'y';

        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales' => [
                $valueAxis => ['beginAtZero' => true, 'ticks' => ['precision' => 0]],
            ],
        ];
    }
}
