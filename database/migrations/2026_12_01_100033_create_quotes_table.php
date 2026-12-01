<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Price quotes sent to guests (PDF / email), optionally from an inquiry.
     */
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('number', 30)->nullable()->unique();   // Q-2026-0001, set after insert
            $table->foreignId('trip_request_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tour_id')->nullable()->constrained()->nullOnDelete();

            $table->string('guest_name');
            $table->string('guest_email');
            $table->string('guest_phone', 40)->nullable();
            $table->string('guest_country', 80)->nullable();

            $table->string('title');                 // trip name on the quote
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedSmallInteger('adults')->default(2);
            $table->unsignedSmallInteger('children')->default(0);

            $table->string('currency', 3)->default('USD');
            $table->json('items');                   // [{description, quantity, unit_price}]
            $table->decimal('discount', 12, 2)->default(0);
            $table->unsignedTinyInteger('deposit_percent')->default(30);
            $table->date('valid_until')->nullable();

            $table->text('intro')->nullable();       // message to the guest
            $table->json('included')->nullable();
            $table->json('excluded')->nullable();
            $table->text('terms')->nullable();
            $table->text('internal_notes')->nullable();

            $table->string('status', 20)->default('draft');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
