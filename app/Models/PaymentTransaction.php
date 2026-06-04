<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    public const STATUSES = [
        'initiated',
        'paid',
        'failed',
        'cancelled',
    ];

    protected $fillable = [
        'order_id',
        'gateway',
        'transaction_id',
        'gateway_transaction_id',
        'validation_id',
        'session_key',
        'amount',
        'currency',
        'status',
        'card_type',
        'card_brand',
        'gateway_response',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'gateway_response' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
