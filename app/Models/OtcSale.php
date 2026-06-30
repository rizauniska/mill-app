<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtcSale extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sale_number',
        'cashier_id',
        'sale_date',
        'total_amount',
        'paid_amount',
        'change_amount',
        'payment_method',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sale_date' => 'datetime',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Kasir yang memproses penjualan.
     */
    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    /**
     * Item-item dalam penjualan ini.
     */
    public function items()
    {
        return $this->hasMany(OtcSaleItem::class);
    }

    // ──────────────────────────────────────────────
    // Static Methods
    // ──────────────────────────────────────────────

    /**
     * Generate nomor penjualan baru.
     * Format: OTC-YYMMDD-XXXX
     */
    public static function generateSaleNumber(): string
    {
        $datePrefix = 'OTC-' . now()->format('ymd') . '-';

        $lastSale = static::where('sale_number', 'like', $datePrefix . '%')
            ->orderBy('sale_number', 'desc')
            ->first();

        if ($lastSale) {
            $lastSequence = (int) substr($lastSale->sale_number, -4);
            $nextSequence = $lastSequence + 1;
        } else {
            $nextSequence = 1;
        }

        return $datePrefix . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: penjualan hari ini.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('sale_date', today());
    }
}
