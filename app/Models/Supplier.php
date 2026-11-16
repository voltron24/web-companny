<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'area',
        'notes',
        'is_verified',
        'is_active',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi: Supplier memiliki banyak supply offers
     */
    public function supplyOffers(): HasMany
    {
        return $this->hasMany(SupplyOffer::class);
    }

    /**
     * Scope: Hanya supplier aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Hanya supplier terverifikasi
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }
}
