<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TowingRequest extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'phone',
        'car_id',
        'towing_driver_id',
        'towing_service_id',
        'service_type',
        'location',
        'destination',
        'description',
        'status',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function towingDriver(): BelongsTo
    {
        return $this->belongsTo(TowingDriver::class);
    }

    public function towingService(): BelongsTo
    {
        return $this->belongsTo(TowingService::class);
    }

    public function trackingLocations(): HasMany
    {
        return $this->hasMany(
            TowingTrackingLocation::class
        );
    }
}
