<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    use Notifiable;
    use HasRoles;
    use HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Akun User terhubung dengan profil Driver
    public function towingDriver(): HasOne
    {
        return $this->hasOne(TowingDriver::class);
    }

    // Akun Customer memiliki banyak permintaan towing
    public function towingRequests(): HasMany
    {
        return $this->hasMany(TowingRequest::class);
    }

    // Hak akses setiap Filament Panel
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {

            // Hanya Super Admin
            'admin' => $this->hasRole('super_admin'),

            // Hanya Driver
            'driver' => $this->hasRole('driver'),

            default => false,

        };
    }
}
