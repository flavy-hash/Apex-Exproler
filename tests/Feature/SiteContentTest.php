<?php

namespace Tests\Feature;

use App\Models\Accommodation;
use App\Models\NavigationLink;
use App\Models\NavigationMenu;
use App\Models\Post;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TripRequest;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_public_pages_render_from_the_database(): void
    {
        foreach ([
            '/', '/about-us', '/tours', '/tours/big-five-safari',
            '/accommodations', '/accommodations?location=zanzibar', '/accommodations/crater-rim-lodge',
            '/activities', '/activities?location=zanzibar',
            '/blog', '/blog/category/climbing', '/blog/machame-vs-lemosho-kilimanjaro-route',
            '/contact-us', '/contact-us?stay=crater-rim-lodge', '/contact-us?activity=serengeti-balloon-safari',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_unpublished_stays_are_hidden(): void
    {
        Accommodation::where('slug', 'crater-rim-lodge')->update(['is_published' => false]);

        $this->get('/accommodations')->assertOk()->assertDontSee('Crater Rim Lodge');
        $this->get('/accommodations/crater-rim-lodge')->assertNotFound();
    }

    public function test_scheduled_and_unpublished_posts_are_hidden(): void
    {
        Post::where('slug', 'what-to-pack-for-your-first-safari')->update(['published_at' => now()->addWeek()]);
        Post::where('slug', 'kilimanjaro-altitude-tips')->update(['is_published' => false]);

        $this->get('/blog')->assertOk()
            ->assertDontSee('What to Pack for Your First Safari')
            ->assertDontSee('How to Handle Altitude on Kilimanjaro');
        $this->get('/blog/what-to-pack-for-your-first-safari')->assertNotFound();
        $this->get('/blog/kilimanjaro-altitude-tips')->assertNotFound();
    }

    public function test_only_featured_published_reviews_appear_on_the_home_page(): void
    {
        $review = Review::first();
        $review->update(['is_featured' => false]);

        $this->get('/')->assertOk()->assertDontSee($review->title);
    }

    public function test_tour_page_shows_the_itinerary_from_the_database(): void
    {
        $tour = Tour::where('slug', 'big-five-safari')->firstOrFail();
        $tour->itinerary()->first()->update(['title' => 'Edited in the admin']);

        $this->get('/tours/big-five-safari')->assertOk()
            ->assertSee('Edited in the admin')
            ->assertSee('data-route-map', false)
            ->assertSee('/accommodations/arusha-coffee-garden-lodge', false); // linked overnight stay
    }

    public function test_unpublished_tours_are_hidden(): void
    {
        Tour::where('slug', 'big-five-safari')->update(['is_published' => false]);

        $this->get('/tours')->assertOk()->assertDontSee('Big Five Signature Safari');
        $this->get('/tours/big-five-safari')->assertNotFound();
    }

    public function test_home_slider_shows_featured_tours(): void
    {
        Tour::query()->update(['is_featured' => false]);
        Tour::where('slug', 'kilimanjaro-lemosho-route')->update(['is_featured' => true]);

        $response = $this->get('/')->assertOk();
        $this->assertSame(1, substr_count($response->getContent(), 'class="ax-tour-card"'));
        $response->assertSee('Kilimanjaro via Lemosho');
    }

    public function test_header_menus_come_from_the_database_and_update_immediately(): void
    {
        $this->get('/')->assertOk()->assertSee('Accommodation')->assertSee('All Stays');

        // Edit a link: the cached header must refresh.
        NavigationLink::where('label', 'All Stays')->first()->update(['label' => 'Every Lodge']);
        $this->get('/')->assertSee('Every Lodge')->assertDontSee('All Stays');

        // Hide a link and a whole menu.
        NavigationLink::where('label', 'Every Lodge')->first()->update(['is_visible' => false]);
        NavigationMenu::where('label', 'Blog')->first()->update(['is_visible' => false]);
        $html = $this->get('/')->getContent();
        $this->assertStringNotContainsString('Every Lodge', $html);
        $this->assertStringNotContainsString('id="mega-blog"', $html);
    }

    public function test_reseeding_never_overwrites_admin_edits(): void
    {
        Tour::where('slug', 'big-five-safari')->update(['price' => 9999]);
        Tour::where('slug', 'big-five-safari')->first()->itinerary()->first()->update(['title' => 'My own day']);
        NavigationMenu::where('label', 'Safari')->first()->update(['preview_title' => 'My safari menu']);

        $this->seed(ContentSeeder::class);

        $tour = Tour::where('slug', 'big-five-safari')->first();
        $this->assertSame(9999, $tour->price);
        $this->assertSame('My own day', $tour->itinerary()->first()->title);
        $this->assertSame('My safari menu', NavigationMenu::where('label', 'Safari')->value('preview_title'));
        $this->assertSame(13, Tour::count()); // nothing duplicated
    }

    public function test_contact_form_saves_an_inquiry(): void
    {
        $this->post('/contact-us', [
            'source' => 'contact',
            'tour' => 'big-five-safari',
            'name' => 'Jane Traveller',
            'email' => 'jane@example.com',
            'adults' => 2,
        ])->assertRedirect();

        $this->assertDatabaseHas('trip_requests', [
            'email' => 'jane@example.com',
            'tour_title' => 'Big Five Signature Safari',
            'status' => 'new',
        ]);
        $this->assertSame(1, TripRequest::count());
    }
}
