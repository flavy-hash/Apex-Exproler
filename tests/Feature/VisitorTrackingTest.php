<?php

namespace Tests\Feature;

use App\Filament\Resources\PageViews\PageViewResource;
use App\Models\PageView;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class VisitorTrackingTest extends TestCase
{
    use RefreshDatabase;

    private const DESKTOP = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36';

    private const IPHONE_INSTAGRAM = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 Instagram 300.0.0.0';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
        Http::fake(['ipwho.is/*' => Http::response(['success' => true, 'country_code' => 'DE'])]);
    }

    public function test_a_tour_view_from_youtube_is_recorded(): void
    {
        $this->withHeaders(['User-Agent' => self::DESKTOP, 'Referer' => 'https://www.youtube.com/watch?v=abc'])
            ->get('/tours/big-five-safari')->assertOk();

        $view = PageView::sole();
        $this->assertSame('tour', $view->page_type);
        $this->assertSame('Big Five Signature Safari', $view->subject);
        $this->assertSame('youtube', $view->source);
        $this->assertSame('desktop', $view->device);
        $this->assertTrue($view->is_entry);
    }

    public function test_instagram_in_app_browser_is_detected_without_a_referrer(): void
    {
        $this->withHeaders(['User-Agent' => self::IPHONE_INSTAGRAM])->get('/')->assertOk();

        $view = PageView::sole();
        $this->assertSame('instagram', $view->source);
        $this->assertSame('mobile', $view->device);
        $this->assertSame('Instagram app', $view->browser);
    }

    public function test_utm_source_wins_and_the_source_is_kept_for_the_whole_visit(): void
    {
        $this->withHeaders(['User-Agent' => self::DESKTOP])->get('/?utm_source=tiktok&utm_campaign=bio-link')->assertOk();
        // Next page of the same visit: an internal click, no referrer from TikTok any more.
        $this->withHeaders(['User-Agent' => self::DESKTOP, 'Referer' => 'http://localhost/'])->get('/tours')->assertOk();

        $views = PageView::orderBy('id')->get();
        $this->assertSame(['tiktok', 'tiktok'], $views->pluck('source')->all());
        $this->assertSame('bio-link', $views[0]->utm_campaign);
        $this->assertTrue($views[0]->is_entry);
        $this->assertFalse($views[1]->is_entry);
    }

    public function test_cloudflare_country_header_is_used(): void
    {
        $this->withHeaders(['User-Agent' => self::DESKTOP, 'CF-IPCountry' => 'TZ'])->get('/blog')->assertOk();

        $this->assertSame('TZ', PageView::sole()->country_code);
        $this->assertSame('Tanzania', PageView::countryName('TZ'));
    }

    public function test_bots_admin_pages_and_logged_in_users_are_not_recorded(): void
    {
        config(['visitors.ignore_logged_in' => true]); // independent of VISITOR_IGNORE_LOGGED_IN in .env

        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)'])->get('/');
        $this->withHeaders(['User-Agent' => self::DESKTOP])->get('/admin/login');
        $this->withHeaders(['User-Agent' => self::DESKTOP])->get('/tours/does-not-exist');
        $this->actingAs(User::factory()->create())->withHeaders(['User-Agent' => self::DESKTOP])->get('/');

        $this->assertSame(0, PageView::count());
    }

    public function test_no_ip_address_is_stored(): void
    {
        $this->withHeaders(['User-Agent' => self::DESKTOP])->get('/contact-us')->assertOk();

        $row = PageView::sole()->getAttributes();
        $this->assertArrayNotHasKey('ip', $row);
        $this->assertStringNotContainsString('127.0.0.1', json_encode($row));
    }

    public function test_visitor_activity_page_loads_in_the_admin(): void
    {
        $this->withHeaders(['User-Agent' => self::IPHONE_INSTAGRAM])->get('/tours/kilimanjaro-machame-route');

        $this->actingAs(User::factory()->create())
            ->get(PageViewResource::getUrl('index'))
            ->assertOk()
            ->assertSee('Visitor activity');
    }
}
