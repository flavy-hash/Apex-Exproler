<?php

namespace Tests\Feature;

use App\Filament\Resources\Accommodations\AccommodationResource;
use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Reviews\ReviewResource;
use App\Filament\Resources\Tours\TourResource;
use App\Filament\Resources\TripRequests\Pages\EditTripRequest;
use App\Filament\Resources\TripRequests\TripRequestResource;
use App\Models\Accommodation;
use App\Models\Activity;
use App\Models\Post;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TripRequest;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    private function inquiry(array $overrides = []): TripRequest
    {
        return TripRequest::create(array_merge([
            'name' => 'Test Traveller',
            'email' => 'traveller@example.com',
            'phone' => '+44 7700 900000',
            'adults' => 2,
            'source' => 'contact',
            'status' => 'new',
            'message' => 'Hello',
        ], $overrides));
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_admin_pages_load(): void
    {
        $this->actingAs(User::factory()->create());
        $inquiry = $this->inquiry();

        $urls = [
            '/admin',
            AccommodationResource::getUrl('index'),
            AccommodationResource::getUrl('create'),
            AccommodationResource::getUrl('edit', ['record' => Accommodation::first()]),
            ActivityResource::getUrl('index'),
            ActivityResource::getUrl('create'),
            ActivityResource::getUrl('edit', ['record' => Activity::first()]),
            PostResource::getUrl('index'),
            PostResource::getUrl('create'),
            PostResource::getUrl('edit', ['record' => Post::first()]),
            ReviewResource::getUrl('index'),
            ReviewResource::getUrl('create'),
            ReviewResource::getUrl('edit', ['record' => Review::first()]),
            \App\Filament\Resources\NavigationMenus\NavigationMenuResource::getUrl('index'),
            \App\Filament\Resources\NavigationMenus\NavigationMenuResource::getUrl('create'),
            \App\Filament\Resources\NavigationMenus\NavigationMenuResource::getUrl('edit', ['record' => \App\Models\NavigationMenu::first()]),
            TourResource::getUrl('index'),
            TourResource::getUrl('create'),
            TourResource::getUrl('edit', ['record' => Tour::first()]),
            TripRequestResource::getUrl('index'),
            TripRequestResource::getUrl('view', ['record' => $inquiry]),
            TripRequestResource::getUrl('edit', ['record' => $inquiry]),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_inquiries_cannot_be_created_in_the_admin(): void
    {
        $this->actingAs(User::factory()->create());

        $this->assertFalse(TripRequestResource::canCreate());
        $this->get('/admin/trip-requests/create')->assertNotFound();
    }

    public function test_inquiry_status_and_notes_can_be_updated(): void
    {
        $this->actingAs(User::factory()->create());
        $inquiry = $this->inquiry();

        Livewire::test(EditTripRequest::class, ['record' => $inquiry->getRouteKey()])
            ->fillForm(['status' => 'contacted', 'notes' => 'Sent a proposal by email.'])
            ->call('save')
            ->assertHasNoFormErrors();

        $inquiry->refresh();
        $this->assertSame('contacted', $inquiry->status);
        $this->assertSame('Sent a proposal by email.', $inquiry->notes);
        $this->assertSame('Hello', $inquiry->message); // traveller's message is untouched
    }

    public function test_dashboard_widgets_render_with_data(): void
    {
        $this->actingAs(User::factory()->create());

        $this->inquiry(['interest' => 'Zanzibar', 'budget' => '1500-3000']);
        $this->inquiry(['tour_slug' => 'big-five-safari', 'tour_title' => 'Big Five Signature Safari', 'status' => 'booked']);
        foreach (['youtube', 'google', 'direct', 'tripadvisor', 'other'] as $i => $source) {
            \App\Models\PageView::create([
                'visitor_id' => 'v'.$i, 'path' => '/tours/big-five-safari', 'page_type' => 'tour',
                'subject' => 'Big Five Signature Safari', 'source' => $source, 'device' => 'desktop',
                'is_entry' => true, 'viewed_at' => now()->subDays($i),
            ]);
        }

        $this->get('/admin')->assertOk();

        foreach ([
            \App\Filament\Widgets\Dashboard\OverviewStats::class,
            \App\Filament\Widgets\Dashboard\VisitorOverview::class,
            \App\Filament\Widgets\Dashboard\TrafficChart::class,
            \App\Filament\Widgets\Dashboard\TopToursChart::class,
            \App\Filament\Widgets\Dashboard\SourceGroupsChart::class,
            \App\Filament\Widgets\Dashboard\InquiriesChart::class,
            \App\Filament\Widgets\Dashboard\InterestsChart::class,
            \App\Filament\Widgets\Dashboard\BudgetsChart::class,
            \App\Filament\Widgets\Dashboard\PackagesChart::class,
            \App\Filament\Widgets\Dashboard\ReviewsChart::class,
        ] as $widget) {
            Livewire::test($widget)->assertOk();
        }

        Livewire::test(\App\Filament\Widgets\Dashboard\VisitorOverview::class)->assertSee('Big Five Signature Safari');
        Livewire::test(\App\Filament\Widgets\Dashboard\OverviewStats::class)->assertSee('Booked trips');
    }

    public function test_new_inquiries_show_in_the_navigation_badge(): void
    {
        $this->inquiry();
        $this->inquiry(['status' => 'booked']);

        $this->assertSame('1', TripRequestResource::getNavigationBadge());
    }
}
