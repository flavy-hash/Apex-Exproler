<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use App\Models\Activity;
use App\Models\NavigationMenu;
use App\Models\Post;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;

/**
 * Loads the starter website content (tours, stays, activities, blog posts,
 * reviews, header menus)
 * from database/seeders/data into the database. Safe to run again: it only
 * ADDS starter items that are missing (matched by slug, menu label or
 * reviewer + title) and never changes or overwrites existing content.
 *
 *   php artisan db:seed --class=ContentSeeder
 *
 * After the first import, manage this content in the admin panel (/admin).
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $data = database_path('seeders/data');

        foreach ((require "{$data}/accommodations.php") as $i => $stay) {
            Accommodation::firstOrCreate(['slug' => $stay['slug']], [
                'name' => $stay['name'],
                'location' => $stay['location'],
                'type' => $stay['type'],
                'level' => $stay['level'],
                'parks' => $stay['parks'] ?? [],
                'image_url' => $stay['image'],
                'gallery_urls' => $stay['gallery'] ?? [],
                'summary' => $stay['summary'],
                'description' => implode("\n\n", $stay['description'] ?? []),
                'amenities' => $stay['amenities'] ?? [],
                'best_for' => $stay['best_for'] ?? null,
                'sort_order' => $i,
            ]);
        }

        foreach ((require "{$data}/activities.php") as $i => $activity) {
            Activity::firstOrCreate(['slug' => $activity['slug']], [
                'title' => $activity['title'],
                'location' => $activity['location'],
                'duration' => $activity['duration'],
                'type' => $activity['type'] ?? null,
                'image_url' => $activity['image'],
                'summary' => $activity['summary'],
                'sort_order' => $i,
            ]);
        }

        foreach ((require "{$data}/reviews.php") as $i => $review) {
            Review::firstOrCreate(['name' => $review['name'], 'title' => $review['title']], [
                'country' => $review['from'] ?? null,
                'travel_date' => $review['date'] ?? null,
                'rating' => $review['rating'] ?? 5,
                'trip' => $review['trip'] ?? null,
                'text' => $review['text'],
                'photo_urls' => $review['photos'] ?? [],
                'source' => 'website',
                'sort_order' => $i,
            ]);
        }

        // Tours after accommodations, so itinerary days can link to stays.
        $stayIds = Accommodation::pluck('id', 'slug');
        foreach ((require "{$data}/tours.php") as $i => $t) {
            $tour = Tour::firstOrCreate(['slug' => $t['slug']], [
                'title' => $t['title'],
                'categories' => $t['categories'],
                'styles' => $t['styles'] ?? [],
                'parks' => $t['parks'] ?? [],
                'location' => $t['location'],
                'days' => $t['days'],
                'price' => $t['price'],
                'rating' => $t['rating'] ?? 5,
                'image_url' => $t['image'],
                'summary' => $t['summary'],
                'highlights' => $t['highlights'] ?? [],
                'overview' => $t['overview'] ?? null,
                'start_point' => $t['start'] ?? null,
                'end_point' => $t['end'] ?? null,
                'included' => $t['included'] ?: null,
                'excluded' => $t['excluded'] ?: null,
                'is_featured' => $t['featured'] ?? false,
                'sort_order' => $i,
            ]);

            if (! $tour->wasRecentlyCreated) {
                continue; // never overwrite a tour (or its itinerary) edited in the admin
            }
            foreach ($t['itinerary'] ?? [] as $n => $day) {
                $stay = $day['stay'] ?? null;
                $tour->itinerary()->create([
                    'sort_order' => $n,
                    'day_label' => $day['day'],
                    'title' => $day['title'],
                    'place' => $day['place'],
                    'lat' => $day['lat'] ?? null,
                    'lng' => $day['lng'] ?? null,
                    'description' => $day['text'],
                    'accommodation_id' => $stay ? ($stayIds[$stay] ?? null) : null,
                    'stay_text' => $stay && ! isset($stayIds[$stay]) ? $stay : null,
                    'meals' => $day['meals'] ?? null,
                    'image_url' => $day['image'] ?? null,
                ]);
            }
        }

        foreach ((require "{$data}/navigation.php") as $i => $m) {
            $menu = NavigationMenu::firstOrCreate(['label' => $m['label']], [
                'match' => $m['match'] ?? [],
                'preview_title' => $m['preview']['title'],
                'preview_text' => $m['preview']['text'] ?? null,
                'preview_cta' => $m['preview']['cta'] ?? null,
                'preview_url' => $m['preview']['url'] ?? null,
                'preview_image_url' => $m['preview']['image'] ?? null,
                'sort_order' => $i,
            ]);

            if (! $menu->wasRecentlyCreated) {
                continue; // never overwrite a menu edited in the admin
            }
            foreach ($m['links'] as $n => $link) {
                $menu->links()->create([
                    'label' => $link['label'],
                    'url' => $link['url'],
                    'title' => $link['title'] ?? null,
                    'text' => $link['text'] ?? null,
                    'cta' => $link['cta'] ?? null,
                    'image_url' => $link['image'] ?? null,
                    'sort_order' => $n,
                ]);
            }
        }

        foreach (File::glob("{$data}/blog/*.md") as $file) {
            $post = $this->parseMarkdown($file);
            if ($post) {
                Post::firstOrCreate(['slug' => $post['slug']], $post);
            }
        }
    }

    /** Read a Markdown file with a "---" header block into post attributes. */
    private function parseMarkdown(string $file): ?array
    {
        $raw = str_replace("\r\n", "\n", File::get($file));
        if (! preg_match('/\A---\n(.*?)\n---\n(.*)\z/s', $raw, $parts)) {
            return null;
        }

        $meta = [];
        foreach (explode("\n", $parts[1]) as $line) {
            if (preg_match('/^([a-z_]+):\s*(.*)$/i', trim($line), $m)) {
                $meta[strtolower($m[1])] = trim($m[2], " \"'");
            }
        }

        if (empty($meta['title'])) {
            return null;
        }

        return [
            'slug' => pathinfo($file, PATHINFO_FILENAME),
            'title' => $meta['title'],
            'category' => $meta['category'] ?? 'safari',
            'image_url' => $meta['image'] ?? null,
            'excerpt' => $meta['excerpt'] ?? null,
            'body' => trim($parts[2]),
            'author' => $meta['author'] ?? null,
            'is_published' => true,
            'published_at' => Carbon::parse($meta['date'] ?? 'now'),
        ];
    }
}
