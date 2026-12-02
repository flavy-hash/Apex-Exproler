<?php

namespace App\Models\Concerns;

/**
 * Content items can have an uploaded image (stored on the "public" disk) and/or
 * an external image link. Uploads win; links are the fallback.
 */
trait ResolvesImages
{
    /** Turn a stored path or a full URL into a URL the browser can load. */
    public static function imageUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return str_starts_with($path, 'http') || str_starts_with($path, '/')
            ? $path
            : asset('storage/'.$path); // the public disk, on whatever host the site is served from
    }

    /** The main image: the upload if there is one, otherwise the link. */
    public function mainImage(string $upload = 'image', string $link = 'image_url'): ?string
    {
        return static::imageUrl($this->{$upload} ?: $this->{$link});
    }

    /** Uploaded images first, then linked ones. */
    public function imageList(string $uploads, string $links): array
    {
        return collect($this->{$uploads} ?? [])
            ->merge($this->{$links} ?? [])
            ->filter()
            ->map(fn ($path) => static::imageUrl($path))
            ->values()
            ->all();
    }
}
