<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;



class TowingService extends Model
{

    protected $fillable = [

        'name',

        'description',

        'price',

        'status',

    ];



    protected $casts = [

        'price' => 'decimal:2',

    ];



    public function towingRequests(): HasMany
    {
        return $this->hasMany(
            TowingRequest::class
        );
    }

}