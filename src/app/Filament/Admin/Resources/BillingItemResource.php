<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillingItem extends Model
{
    protected $fillable = [
        'billing_id',
        'description',
        'qty',
        'price',
        'subtotal',
    ];


    protected $casts = [
        'qty' => 'integer',
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];


    public function billing(): BelongsTo
    {
        return $this->belongsTo(Billing::class);
    }
}