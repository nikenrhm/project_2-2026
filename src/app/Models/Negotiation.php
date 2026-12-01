<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Negotiation extends Model
{
    protected $fillable = [
        'car_id',
        'customer_name',
        'phone',
        'offer_price',
        'reason',
        'status',
        'counter_price',
        'tracking_code',
        'admin_feedback',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'offer_price' => 'decimal:2',
            'counter_price' => 'decimal:2',
            'responded_at' => 'datetime',
        ];
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function salesInvoice(): HasOne
    {
        return $this->hasOne(SalesInvoice::class, 'negotiation_id');
    }
}
