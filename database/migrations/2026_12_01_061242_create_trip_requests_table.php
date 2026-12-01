<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Booking / trip requests sent from the contact page and the home page form.
     */
    public function up(): void
    {
        Schema::create('trip_requests', function (Blueprint $table) {
            $table->id();
            $table->string('tour_slug')->nullable();
            $table->string('tour_title')->nullable();
            $table->string('interest')->nullable();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 40)->nullable();
            $table->string('country', 80)->nullable();
            $table->string('travel_date', 10)->nullable(); // YYYY-MM-DD or YYYY-MM
            $table->unsignedSmallInteger('days')->nullable();
            $table->unsignedSmallInteger('adults')->default(1);
            $table->unsignedSmallInteger('children')->default(0);
            $table->string('accommodation', 30)->nullable();
            $table->string('budget', 30)->nullable();
            $table->text('message')->nullable();
            $table->string('source', 20)->default('contact'); // contact | home
            $table->string('status', 20)->default('new');
            $table->ipAddress('ip')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_requests');
    }
};
