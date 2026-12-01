<?php

namespace Tests\Feature;

use App\Filament\Resources\Quotes\Pages\CreateQuote;
use App\Filament\Resources\Quotes\Pages\EditQuote;
use App\Filament\Resources\Quotes\QuoteResource;
use App\Mail\QuoteMail;
use App\Models\Quote;
use App\Models\Tour;
use App\Models\TripRequest;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class QuoteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    private function quote(array $overrides = []): Quote
    {
        return Quote::create(array_merge([
            'guest_name' => 'Jane Traveller',
            'guest_email' => 'jane@example.com',
            'title' => 'Big Five Signature Safari',
            'tour_id' => Tour::where('slug', 'big-five-safari')->value('id'),
            'start_date' => '2027-07-10',
            'end_date' => '2027-07-15',
            'adults' => 2,
            'items' => [
                ['description' => 'Safari per adult', 'quantity' => 2, 'unit_price' => 2490],
                ['description' => 'Balloon flight', 'quantity' => 2, 'unit_price' => 550],
            ],
            'discount' => 80,
            'deposit_percent' => 30,
            'valid_until' => now()->addDays(14),
        ], $overrides));
    }

    public function test_totals_and_numbering(): void
    {
        $quote = $this->quote();

        $this->assertSame(6080.0, $quote->subtotal());
        $this->assertSame(6000.0, $quote->total());
        $this->assertSame(1800.0, $quote->deposit());
        $this->assertSame('$6,000.00', $quote->money($quote->total()));
        $this->assertMatchesRegularExpression('/^Q-\d{4}-0*'.$quote->id.'$/', $quote->fresh()->number);
    }

    public function test_pdf_is_generated_with_itinerary_and_prices(): void
    {
        $pdf = $this->quote()->pdf()->output();

        $this->assertStringStartsWith('%PDF', $pdf);
        $this->assertGreaterThan(5000, strlen($pdf));

        $html = view('pdf.quote', ['quote' => $this->quote()->load('tour.itinerary')])->render();
        $this->assertStringContainsString('$6,000.00', $html);
        $this->assertStringContainsString('Deposit to confirm (30%)', $html);
        $this->assertStringContainsString('Tarangire National Park', $html); // itinerary from the tour
    }

    public function test_admin_pages_load_and_pdf_downloads(): void
    {
        $quote = $this->quote();

        $this->get(QuoteResource::getUrl('index'))->assertOk();
        $this->get(QuoteResource::getUrl('create'))->assertOk();
        $this->get(QuoteResource::getUrl('edit', ['record' => $quote]))->assertOk();

        Livewire::test(EditQuote::class, ['record' => $quote->getRouteKey()])
            ->callAction('pdf')
            ->assertFileDownloaded($quote->fresh()->fileName());
    }

    public function test_create_from_inquiry_prefills_guest_and_tour(): void
    {
        $inquiry = TripRequest::create([
            'name' => 'Sam Guest', 'email' => 'sam@example.com', 'phone' => '+1 555 0100', 'country' => 'Canada',
            'tour_slug' => 'kilimanjaro-machame-route', 'tour_title' => 'Kilimanjaro via Machame',
            'travel_date' => '2027-02-01', 'adults' => 3, 'children' => 0, 'source' => 'contact', 'status' => 'new',
        ]);

        $this->get(QuoteResource::getUrl('create', ['inquiry' => $inquiry->id]))->assertOk();

        Livewire::withQueryParams(['inquiry' => $inquiry->id])
            ->test(CreateQuote::class)
            ->assertSchemaStateSet([
                'guest_name' => 'Sam Guest',
                'guest_email' => 'sam@example.com',
                'title' => 'Kilimanjaro via Machame',
                'adults' => 3,
                'start_date' => '2027-02-01',
                'end_date' => '2027-02-07', // 7-day route
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $quote = Quote::sole();
        $this->assertSame($inquiry->id, $quote->trip_request_id);
        $this->assertSame(3 * 2150.0, $quote->total());
    }

    public function test_email_is_disabled_until_mail_is_set_up(): void
    {
        config(['mail.default' => 'log']);
        $quote = $this->quote();

        Livewire::test(EditQuote::class, ['record' => $quote->getRouteKey()])
            ->assertActionDisabled('email');
    }

    public function test_emailing_a_quote_attaches_the_pdf_and_marks_it_sent(): void
    {
        config(['mail.default' => 'smtp']);
        Mail::fake();
        $inquiry = TripRequest::create(['name' => 'Jane', 'email' => 'jane@example.com', 'adults' => 2, 'source' => 'contact', 'status' => 'new']);
        $quote = $this->quote(['trip_request_id' => $inquiry->id]);

        Livewire::test(EditQuote::class, ['record' => $quote->getRouteKey()])
            ->callAction('email', data: ['to' => 'jane@example.com', 'message' => 'Here you go!']);

        Mail::assertSent(QuoteMail::class, fn (QuoteMail $mail) => $mail->hasTo('jane@example.com')
            && count($mail->attachments()) === 1
            && $mail->personalMessage === 'Here you go!');

        $this->assertSame('sent', $quote->fresh()->status);
        $this->assertNotNull($quote->fresh()->sent_at);
        $this->assertSame('quoted', $inquiry->fresh()->status);
    }
}
