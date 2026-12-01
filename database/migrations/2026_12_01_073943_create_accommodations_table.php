<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accommodations', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('location', 40);          // key from config/accommodations.php "locations"
            $table->string('type', 60);              // Lodge, Tented camp, ...
            $table->string('level', 20);             // budget | mid-range | luxury
            $table->json('parks')->nullable();       // park keys used to suggest nearby tours
            $table->string('image')->nullable();     // uploaded file (public disk)
            $table->string('image_url')->nullable(); // or an external image link
            $table->json('gallery')->nullable();      // uploaded files
            $table->json('gallery_urls')->nullable(); // or external links
            $table->text('summary');
            $table->text('description')->nullable(); // paragraphs separated by a blank line
            $table->json('amenities')->nullable();
            $table->string('best_for')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accommodations');
    }
};
