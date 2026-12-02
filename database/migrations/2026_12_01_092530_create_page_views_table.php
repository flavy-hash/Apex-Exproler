<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row per public page view (see App\Http\Middleware\TrackPageView).
     * No IP addresses or cookies: visitor_id is an anonymous daily hash.
     */
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->char('visitor_id', 16);           // anonymous, changes daily
            $table->string('path', 500);
            $table->string('page_type', 40);           // home, tour, blog_post, ...
            $table->string('subject')->nullable();     // tour / post / stay title
            $table->string('source', 40);              // youtube, tiktok, direct, ...
            $table->string('referrer_host')->nullable();
            $table->string('utm_source', 100)->nullable();
            $table->string('utm_medium', 100)->nullable();
            $table->string('utm_campaign', 150)->nullable();
            $table->string('device', 10);              // desktop | mobile | tablet
            $table->string('browser', 40)->nullable();
            $table->string('os', 40)->nullable();
            $table->char('country_code', 2)->nullable();
            $table->boolean('is_entry')->default(false); // first page of the visit
            $table->timestamp('viewed_at')->useCurrent();

            $table->index('viewed_at');
            $table->index(['source', 'viewed_at']);
            $table->index(['page_type', 'viewed_at']);
            $table->index(['visitor_id', 'viewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
