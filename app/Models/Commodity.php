<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Commodity extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'unit',
        'price',
        'price_updated_at',
        'price_notes',
        'location',
        'area',
        'image',
        'images',
        'quality_grade',
        'min_order',
        'is_available',
        'is_featured',
        'view_count',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'price_updated_at' => 'datetime',
        'images' => 'array',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'min_order' => 'integer',
        'view_count' => 'integer',
    ];

    /**
     * Relasi: Komoditas belongs to kategori
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi: Komoditas memiliki banyak permintaan penawaran
     */
    public function quoteRequests(): HasMany
    {
        return $this->hasMany(QuoteRequest::class);
    }

    /**
     * Scope: Hanya yang tersedia
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /**
     * Scope: Komoditas unggulan
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope: Pencarian
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%");
        });
    }

    /**
     * Auto-generate slug dari name
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($commodity) {
            if (empty($commodity->slug)) {
                $commodity->slug = Str::slug($commodity->name);
            }
        });

        static::updating(function ($commodity) {
            if ($commodity->isDirty('name') && empty($commodity->slug)) {
                $commodity->slug = Str::slug($commodity->name);
            }
        });
    }

    /**
     * Helper: Format harga dengan currency
     */
    public function getFormattedPriceAttribute()
    {
        if (!$this->price) {
            return 'Hubungi kami';
        }
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
