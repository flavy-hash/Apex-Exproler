<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('location', 40);      // key from config/activities.php "locations"
            $table->string('duration', 40);      // Half day, Full day, ...
            $table->string('type', 60)->nullable();
            $table->string('image')->nullable();
            $table->string('image_url')->nullable();
            $table->text('summary');
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
