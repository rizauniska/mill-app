<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicineBatch extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'medicine_id',
        'batch_number',
        'expiry_date',
        'received_date',
        'initial_quantity',
        'current_quantity',
        'purchase_price',
        'supplier',
        'received_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'received_date' => 'date',
            'initial_quantity' => 'integer',
            'current_quantity' => 'integer',
            'purchase_price' => 'decimal:2',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Obat yang dimiliki batch ini.
     */
    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    /**
     * User yang menerima batch ini.
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    /**
     * Pergerakan stok batch ini.
     */
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: batch yang masih tersedia (ada stok dan belum kedaluwarsa).
     */
    public function scopeAvailable($query)
    {
        return $query->where('current_quantity', '>', 0)
                     ->where('expiry_date', '>', today());
    }

    /**
     * Scope: FEFO (First Expired First Out) — urutkan berdasarkan tanggal kedaluwarsa terdekat.
     */
    public function scopeFifo($query)
    {
        return $query->orderBy('expiry_date', 'asc');
    }

    /**
     * Scope: batch yang akan kedaluwarsa dalam X hari ke depan.
     */
    public function scopeExpiringSoon($query, int $days = 90)
    {
        return $query->where('expiry_date', '<=', today()->addDays($days))
                     ->where('expiry_date', '>', today())
                     ->where('current_quantity', '>', 0);
    }

    // ──────────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────────

    /**
     * Accessor: apakah batch sudah kedaluwarsa.
     */
    public function getIsExpiredAttribute(): bool
    {
        if (! $this->expiry_date) {
            return false;
        }

        return $this->expiry_date->lte(today());
    }

    /**
     * Accessor: jumlah hari sampai kedaluwarsa.
     */
    public function getDaysUntilExpiryAttribute(): ?int
    {
        if (! $this->expiry_date) {
            return null;
        }

        return (int) today()->diffInDays($this->expiry_date, false);
    }
}
