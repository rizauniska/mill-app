<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'generic_name',
        'type',
        'category',
        'unit',
        'selling_price',
        'minimum_stock',
        'description',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'selling_price' => 'decimal:2',
            'minimum_stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Batch-batch obat ini.
     */
    public function batches()
    {
        return $this->hasMany(MedicineBatch::class);
    }

    /**
     * Pergerakan stok obat ini.
     */
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Item resep yang menggunakan obat ini.
     */
    public function prescriptionItems()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: hanya obat yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: obat dengan stok rendah (total kuantitas batch <= minimum_stock).
     */
    public function scopeLowStock($query)
    {
        return $query->whereHas('batches', function () {})
            ->withSum(['batches as total_batch_stock' => function ($q) {
                $q->where('current_quantity', '>', 0);
            }], 'current_quantity')
            ->having('total_batch_stock', '<=', \Illuminate\Support\Facades\DB::raw('minimum_stock'));
    }

    /**
     * Scope: pencarian berdasarkan kode, nama, atau nama generik.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('code', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%")
              ->orWhere('generic_name', 'like', "%{$search}%");
        });
    }

    // ──────────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────────

    /**
     * Accessor: total stok dari semua batch yang tersedia.
     */
    public function getTotalStockAttribute(): int
    {
        return (int) $this->batches()->sum('current_quantity');
    }

    /**
     * Accessor: label tipe obat dalam Bahasa Indonesia.
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'jadi' => 'Obat Jadi',
            'racikan' => 'Obat Racikan',
            'suntik' => 'Obat Suntik',
            default => 'Tidak Diketahui',
        };
    }
}
