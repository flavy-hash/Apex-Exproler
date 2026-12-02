<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Header dropdown menus (Safari, Activities, ...) with their default preview panel.
     */
    public function up(): void
    {
        Schema::create('navigation_menus', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->json('match')->nullable();            // paths that highlight this menu, e.g. "tours*"
            $table->string('preview_title');
            $table->text('preview_text')->nullable();
            $table->string('preview_cta')->nullable();    // button label
            $table->string('preview_url')->nullable();    // button link
            $table->string('preview_image')->nullable();  // uploaded file
            $table->string('preview_image_url')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_menus');
    }
};
