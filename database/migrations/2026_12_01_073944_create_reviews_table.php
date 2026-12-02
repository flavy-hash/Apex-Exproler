<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Guest reviews shown in the "What travellers say" section.
     */
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('country', 80)->nullable();
            $table->string('travel_date', 40)->nullable(); // free text, e.g. "Oct 2026"
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('trip')->nullable();           // tour name shown on the card
            $table->string('title');
            $table->text('text');
            $table->json('photos')->nullable();           // uploaded files
            $table->json('photo_urls')->nullable();       // or external links
            $table->string('source', 30)->nullable();     // website, tripadvisor, google, ...
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(true); // shown on the home and about pages
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'is_featured', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
