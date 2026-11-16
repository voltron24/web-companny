<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'admin_notes',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    /**
     * Scope: Pesan baru yang belum dibaca
     */
    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    /**
     * Scope: Pesan yang sudah dibaca
     */
    public function scopeRead($query)
    {
        return $query->whereIn('status', ['read', 'replied']);
    }

    /**
     * Mark message as read
     */
    public function markAsRead()
    {
        $this->update([
            'status' => 'read',
            'read_at' => now(),
        ]);
    }

    /**
     * Helper: Status badge color
     */
    public function getStatusBadgeColorAttribute()
    {
        return match($this->status) {
            'new' => 'bg-blue-100 text-blue-800',
            'read' => 'bg-gray-100 text-gray-800',
            'replied' => 'bg-green-100 text-green-800',
            'archived' => 'bg-gray-100 text-gray-600',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Helper: Status label Indonesia
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'new' => 'Baru',
            'read' => 'Sudah Dibaca',
            'replied' => 'Sudah Dibalas',
            'archived' => 'Diarsipkan',
            default => $this->status,
        };
    }
}
