<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tour packages: safaris, Kilimanjaro climbs, Zanzibar trips and day trips.
     */
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->json('categories');             // keys from config/tours.php "categories"
            $table->json('styles')->nullable();     // keys from config/tours.php "styles"
            $table->json('parks')->nullable();      // keys from config/tours.php "parks"
            $table->string('location');             // route summary shown on cards
            $table->unsignedSmallInteger('days');
            $table->unsignedInteger('price');       // "from" price per person, USD
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->string('image')->nullable();
            $table->string('image_url')->nullable();
            $table->text('summary');
            $table->json('highlights')->nullable();
            $table->text('overview')->nullable();
            $table->string('start_point')->nullable();
            $table->string('end_point')->nullable();
            $table->json('included')->nullable();   // empty = defaults for the category
            $table->json('excluded')->nullable();
            $table->boolean('is_featured')->default(false); // home page slider
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
