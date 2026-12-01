<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Billing extends Model
{

    protected $fillable = [

        'billing_number',

        'sell_car_request_id',
        'service_appointment_id',

        'customer_name',
        'customer_email',
        'customer_phone',

        'billing_date',
        'due_date',

        'type',
        'status',

        'subtotal',
        'discount',
        'tax',
        'grand_total',

        'notes',

    ];



    protected $casts = [

        'billing_date'=>'date',

        'due_date'=>'date',

        'subtotal'=>'decimal:2',

        'discount'=>'decimal:2',

        'tax'=>'decimal:2',

        'grand_total'=>'decimal:2',

    ];



    public function items(): HasMany
    {
        return $this->hasMany(BillingItem::class);
    }



    public function sellCarRequest(): BelongsTo
    {
        return $this->belongsTo(SellCarRequest::class);
    }



    public function serviceAppointment(): BelongsTo
    {
        return $this->belongsTo(ServiceAppointment::class);
    }

}