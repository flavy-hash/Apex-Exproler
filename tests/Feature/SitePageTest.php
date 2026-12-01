<?php

namespace Tests\Feature;

use App\Filament\Resources\SitePages\Pages\EditSitePage;
use App\Filament\Resources\SitePages\Pages\ListSitePages;
use App\Filament\Resources\SitePages\SitePageResource;
use App\Models\SitePage;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SitePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    private function page(string $key): SitePage
    {
        return SitePage::where('key', $key)->sole();
    }

    public function test_every_page_has_a_row_and_uses_the_config_defaults(): void
    {
        $this->assertSame(array_keys(SitePage::PAGES), SitePage::orderBy('sort_order')->pluck('key')->all());

        $this->assertSame(config('about.hero.title'), SitePage::content('about')['hero']['title']);
        $this->assertSame(config('accommodations.locations'), SitePage::content('accommodations')['locations']);

        $this->get('/')->assertOk()->assertSee(config('home.hero.title'));
        $this->get('/tours')->assertOk()->assertSee(config('tours.hero.subtitle'));
    }

    public function test_saved_changes_replace_the_defaults_on_the_website(): void
    {
        $this->page('home')->update(['content' => [
            'hero' => ['title' => 'Wild Tanzania awaits', 'eyebrow' => null, 'video_upload' => 'pages/clip.mp4'],
            'ticker' => ['Only one phrase'],
        ]]);
        $this->page('blog')->update(['content' => ['hero' => ['title' => 'Safari journal', 'image_upload' => 'pages/blog.jpg']]]);

        $home = SitePage::content('home');
        $this->assertSame('Wild Tanzania awaits', $home['hero']['title']);
        $this->assertSame(config('home.hero.eyebrow'), $home['hero']['eyebrow']); // emptied field falls back
        $this->assertStringEndsWith('/storage/pages/clip.mp4', $home['hero']['video']);
        $this->assertArrayNotHasKey('video_upload', $home['hero']);
        $this->assertSame(['Only one phrase'], $home['ticker']); // lists are replaced, not merged

        $this->get('/')->assertOk()->assertSee('Wild Tanzania awaits')->assertSee('storage/pages/clip.mp4');
        $this->get('/blog')->assertOk()->assertSee('Safari journal')->assertSee('storage/pages/blog.jpg');
    }

    public function test_admin_can_open_every_page(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(SitePageResource::getUrl('index'))->assertOk()->assertSee('Pages &amp; heroes', false);
        Livewire::test(ListSitePages::class)->assertCanSeeTableRecords(SitePage::all());

        foreach (SitePage::all() as $page) {
            $this->get(SitePageResource::getUrl('edit', ['record' => $page]))->assertOk();
        }
    }

    public function test_editing_a_page_in_the_admin_updates_the_website(): void
    {
        $this->actingAs(User::factory()->create());
        $page = $this->page('about');

        Livewire::test(EditSitePage::class, ['record' => $page->getRouteKey()])
            ->assertSchemaStateSet(['content.hero.title' => config('about.hero.title')])
            ->fillForm([
                'content.hero.title' => 'Our story',
                'content.mission.quote' => 'Show Tanzania honestly.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $content = $page->fresh()->content;
        $this->assertSame('Our story', $content['hero']['title']);
        $this->assertTrue(array_is_list($content['values']['items']), 'repeaters are stored as plain lists');
        $this->assertTrue(array_is_list($content['story']['paragraphs']));
        $this->assertSame(config('about.story.paragraphs'), $content['story']['paragraphs']);

        $this->get('/about-us')->assertOk()->assertSee('Our story')->assertSee('Show Tanzania honestly.');
    }

    public function test_home_form_saves_and_reset_restores_defaults(): void
    {
        $this->actingAs(User::factory()->create());
        $page = $this->page('home');

        $form = Livewire::test(EditSitePage::class, ['record' => $page->getRouteKey()])
            ->fillForm(['content.hero.title' => 'Into the wild'])
            ->call('save')
            ->assertHasNoFormErrors();

        $content = $page->fresh()->content;
        $this->assertSame('Into the wild', $content['hero']['title']);
        $this->assertSame(config('home.reviews.title'), $content['reviews']['title']);
        $this->assertSame(config('home.ticker'), $content['ticker']);
        $this->assertTrue(array_is_list($content['destinations']['items']));
        $this->get('/')->assertOk()->assertSee('Into the wild');

        $form->callAction('reset')
            ->assertSchemaStateSet(['content.hero.title' => config('home.hero.title')]);

        $this->assertNull($page->fresh()->content);
        $this->get('/')->assertOk()->assertSee(config('home.hero.title'));
    }
}
