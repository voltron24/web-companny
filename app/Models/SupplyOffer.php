<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplyOffer extends Model
{
    protected $fillable = [
        'supplier_id',
        'commodity_id',
        'commodity_name',
        'quantity',
        'unit',
        'area',
        'quality_grade',
        'harvest_date',
        'available_from',
        'available_until',
        'description',
        'internal_notes',
        'status',
        'is_public',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'harvest_date' => 'date',
        'available_from' => 'date',
        'available_until' => 'date',
        'is_public' => 'boolean',
    ];

    /**
     * Relasi: Supply offer belongs to supplier
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Relasi: Supply offer belongs to commodity
     */
    public function commodity(): BelongsTo
    {
        return $this->belongsTo(Commodity::class);
    }

    /**
     * Scope: Hanya yang publik
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true)
                     ->where('status', 'approved');
    }

    /**
     * Scope: Masih tersedia (belum expired)
     */
    public function scopeAvailable($query)
    {
        return $query->where(function($q) {
            $q->whereNull('available_until')
              ->orWhere('available_until', '>=', now());
        });
    }

    /**
     * Helper: Status badge color
     */
    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'approved' => 'bg-green-100 text-green-800',
            'matched' => 'bg-blue-100 text-blue-800',
            'expired' => 'bg-gray-100 text-gray-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Helper: Status label Indonesia
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'matched' => 'Sudah Dicocokkan',
            'expired' => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }
}
