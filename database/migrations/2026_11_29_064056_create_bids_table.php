<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auction_id')->constrained('auctions');
            $table->foreignId('bidder_id')->constrained('users');
            $table->decimal('amount', 12, 2);
            $table->dateTime('bid_time', 3)->default(\Illuminate\Support\Facades\DB::raw('CURRENT_TIMESTAMP(3)'));
            $table->boolean('is_winning')->default(false);
            $table->timestamp('created_at')->useCurrent();
            $table->index(['auction_id', 'amount', 'bid_time']);
        });

        Schema::table('auctions', function (Blueprint $table) {
            $table->foreign('winning_bid_id')->references('id')->on('bids');
        });
    }

    public function down(): void
    {
        Schema::table('auctions', function (Blueprint $table) {
            $table->dropForeign(['winning_bid_id']);
        });
        Schema::dropIfExists('bids');
    }
};
