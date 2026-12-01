<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TowingTrackingLocation extends Model
{
    protected $fillable = [
        'towing_request_id',
        'towing_driver_id',
        'latitude',
        'longitude',
        'accuracy',
        'speed',
        'heading',
        'recorded_at',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'accuracy' => 'float',
        'speed' => 'float',
        'heading' => 'float',
        'recorded_at' => 'datetime',
    ];

    public function towingRequest(): BelongsTo
    {
        return $this->belongsTo(
            TowingRequest::class
        );
    }

    public function towingDriver(): BelongsTo
    {
        return $this->belongsTo(
            TowingDriver::class
        );
    }
}
