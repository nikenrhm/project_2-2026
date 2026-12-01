<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TowingDriver extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'vehicle_number',
        'vehicle_type',
        'status',
        'notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function towingRequests(): HasMany
    {
        return $this->hasMany(
            TowingRequest::class
        );
    }

    public function trackingLocations(): HasMany
    {
        return $this->hasMany(
            TowingTrackingLocation::class
        );
    }
}
