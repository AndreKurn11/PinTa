<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'provider',
        'transaction_id',
        'snap_token',
        'redirect_url',
        'payment_type',
        'payment_channel',
        'payment_code',
        'amount',
        'status',
        'response_payload',
        'paid_at',
        'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'response_payload' => 'array',
            'paid_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    // Pembayaran ini milik pesanan tertentu
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
