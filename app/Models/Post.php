<?php

namespace App\Models;

use App\Models\Concerns\ResolvesImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * A blog article. The body is written in Markdown. Managed in the admin panel.
 */
class Post extends Model
{
    use ResolvesImages;

    protected $guarded = ['id'];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    /** Live posts: published and with a publish date that has arrived. */
    public function scopeLive(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    /** Array in the shape the blog views use. */
    public function toCard(bool $withBody = false): array
    {
        $categories = config('blog.categories');
        $category = array_key_exists($this->category, $categories) ? $this->category : array_key_first($categories);
        $words = str_word_count(strip_tags((string) $this->body));

        $card = [
            'slug' => $this->slug,
            'title' => $this->title,
            'date' => $this->published_at,
            'category' => $category,
            'category_label' => $categories[$category],
            'image' => $this->mainImage(),
            'excerpt' => $this->excerpt ?: Str::limit(strip_tags(Str::markdown((string) $this->body)), 160),
            'author' => $this->author ?: config('blog.author'),
            'minutes' => max(1, (int) ceil($words / config('blog.words_per_minute'))),
        ];

        if ($withBody) {
            $card['html'] = Str::markdown((string) $this->body, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]);
        }

        return $card;
    }
}
