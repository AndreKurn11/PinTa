<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bid extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['auction_id', 'bidder_id', 'amount', 'bid_time', 'is_winning'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'bid_time' => 'datetime',
            'is_winning' => 'boolean',
        ];
    }

    public function auction(): BelongsTo
    {
        return $this->belongsTo(Auction::class);
    }

    public function bidder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bidder_id');
    }
}
