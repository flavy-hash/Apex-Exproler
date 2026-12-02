<?php

namespace Tests\Feature;

use App\Filament\Resources\Tours\Pages\EditTour;
use App\Models\Tour;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class UploadUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_files_are_linked_on_the_address_the_site_is_opened_from(): void
    {
        config(['app.url' => 'http://localhost']);

        // A visit to the admin at 127.0.0.1:8000 while APP_URL says localhost.
        $this->app->instance('request', Request::create('http://127.0.0.1:8000/admin/tours'));
        (new AppServiceProvider($this->app))->boot();
        Storage::forgetDisk('public');

        $this->assertSame('http://127.0.0.1:8000/storage/tours/photo.webp', Storage::disk('public')->url('tours/photo.webp'));
    }

    public function test_photo_fields_have_the_image_editor(): void
    {
        $this->seed(ContentSeeder::class);
        $this->actingAs(User::factory()->create());

        Livewire::test(EditTour::class, ['record' => Tour::first()->getRouteKey()])
            ->assertFormFieldExists('image', fn ($field) => $field->hasImageEditor());
    }
}
