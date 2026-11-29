<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('listing_id')
                ->unique()
                ->constrained('listings');

            $table->decimal('start_price', 12, 2);
            $table->decimal('min_increment', 12, 2)
                ->default(1000);

            $table->decimal('current_price', 12, 2);

            $table->dateTime('start_time');
            $table->dateTime('end_time');

            $table->enum('status', [
                'scheduled',
                'running',
                'closed',
                'cancelled',
            ])->default('scheduled');

            $table->foreignId('winner_id')
                ->nullable()
                ->constrained('users');

            $table->unsignedBigInteger('winning_bid_id')
                ->nullable();

            $table->timestamps();

            $table->index(['status', 'end_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};
