<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Day-by-day itinerary entries for a tour (also drive the route map).
     */
    public function up(): void
    {
        Schema::create('tour_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('day_label', 30);         // "Day 1", "Day 2–3"
            $table->string('title');
            $table->string('place');                 // map marker label
            $table->decimal('lat', 9, 6)->nullable();
            $table->decimal('lng', 9, 6)->nullable();
            $table->text('description');
            $table->foreignId('accommodation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('stay_text')->nullable(); // stays not in the accommodation list
            $table->string('meals')->nullable();
            $table->string('image')->nullable();
            $table->string('image_url')->nullable();
            $table->timestamps();

            $table->index(['tour_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_days');
    }
};
