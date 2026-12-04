<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barter_offers', function (Blueprint $table) {
            $table->string('meeting_location', 255)->nullable()->after('message');
            $table->date('meeting_date')->nullable()->after('meeting_location');
            $table->time('meeting_time')->nullable()->after('meeting_date');
        });
    }

    public function down(): void
    {
        Schema::table('barter_offers', function (Blueprint $table) {
            $table->dropColumn([
                'meeting_location',
                'meeting_date',
                'meeting_time',
            ]);
        });
    }
};
