<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Links inside a header dropdown. Each can have its own hover preview;
     * empty preview fields fall back to the menu's default preview.
     */
    public function up(): void
    {
        Schema::create('navigation_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('navigation_menu_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('url');
            $table->string('title')->nullable();
            $table->text('text')->nullable();
            $table->string('cta')->nullable();
            $table->string('image')->nullable();
            $table->string('image_url')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['navigation_menu_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_links');
    }
};
