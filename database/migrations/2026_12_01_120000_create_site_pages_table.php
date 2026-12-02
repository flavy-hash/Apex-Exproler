<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Editable hero and text for the main website pages (/admin → Pages & heroes).
     * One row per page. "content" holds only what was changed in the admin;
     * anything not saved there falls back to the config/*.php defaults.
     */
    public function up(): void
    {
        Schema::create('site_pages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('name');
            $table->json('content')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $pages = [
            'home' => 'Home page',
            'about' => 'About us',
            'tours' => 'Tours & safaris',
            'accommodations' => 'Accommodations',
            'activities' => 'Activities',
            'blog' => 'Blog',
            'contact' => 'Contact us',
        ];

        $now = now();
        DB::table('site_pages')->insert(collect($pages)->keys()->map(fn ($key, $i) => [
            'key' => $key,
            'name' => $pages[$key],
            'sort_order' => $i + 1,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all());
    }

    public function down(): void
    {
        Schema::dropIfExists('site_pages');
    }
};
