<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'listing_id',
        'buyer_id',
        'seller_id',
        'order_type',
        'auction_id',
        'barter_offer_id',
        'item_amount',
        'platform_fee_rate',
        'platform_fee_amount',
        'total_amount',
        'seller_net_amount',
        'payment_method',
        'status',
        'completed_at',

        // Informasi pengiriman Direct
        'recipient_name',
        'recipient_phone',
        'delivery_address',
        'notes',

        // Informasi transaksi COD
        'meeting_location',
        'meeting_datetime',
        'cod_status',
        'cod_rejection_reason',
        'cod_approved_at',
        'cod_buyer_confirmed_at',
        'cod_seller_confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'item_amount' => 'decimal:2',
            'platform_fee_rate' => 'decimal:2',
            'platform_fee_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'seller_net_amount' => 'decimal:2',

            'completed_at' => 'datetime',

            // Cast tanggal COD
            'meeting_datetime' => 'datetime',
            'cod_approved_at' => 'datetime',
            'cod_buyer_confirmed_at' => 'datetime',
            'cod_seller_confirmed_at' => 'datetime',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class)->withTrashed();
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function barterOffer(): BelongsTo
    {
        return $this->belongsTo(BarterOffer::class);
    }

    public function barterTransaction(): HasOne
    {
        return $this->hasOne(BarterTransaction::class);
    }

    // Semua riwayat pembayaran untuk pesanan ini
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // Pembayaran terbaru untuk pesanan ini
    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }
}
