<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Panel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Illuminate\Database\Eloquent\Collection;
use Filament\Models\Contracts\HasDefaultTenant;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasTenants,HasDefaultTenant
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function vendor(): HasOne
    {
        return $this->hasOne(Vendor::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->is_admin;
        }

        if ($panel->getId() === 'vendor') {
            return $this->vendor !== null
                && $this->vendor->status === 'approved';
        }

        return false;
    }

    public function getTenants(Panel $panel): Collection
    {
        return $this->vendor?->stores ?? collect();
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return $this->vendor?->stores()->whereKey($tenant)->exists() ?? false;
    }

    //Login garda sabai palta first store ma redirect hunxa — HasDefaultTenant
    public function getDefaultTenant(Panel $panel): ?Model
    {
        return $this->lastStore ?? $this->vendor?->stores->last();
    }

    public function lastStore(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'last_store_id');
    }
}
