<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrescriptionItem extends Model
{
    use HasFactory;

    // ──────────────────────────────────────────────
    // Constants
    // ──────────────────────────────────────────────

    const TYPE_REGULAR       = 'regular';
    const TYPE_RACIKAN_GROUP = 'racikan_group';
    const TYPE_RACIKAN_ITEM  = 'racikan_item';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'prescription_id',
        'item_type',
        'racikan_name',
        'racikan_group_id',
        'qty_per_racikan',
        'racikan_count',
        'medicine_id',
        'medicine_batch_id',
        'medicine_name',
        'dosage',
        'instructions',
        'quantity',
        'unit_price',
        'subtotal',
        'dosage_instructions',
        'notes',
        'is_racikan',
        'racikan_group',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity'        => 'integer',
            'racikan_count'   => 'integer',
            'qty_per_racikan' => 'decimal:2',
            'unit_price'      => 'decimal:2',
            'subtotal'        => 'decimal:2',
            'is_racikan'      => 'boolean',
        ];
    }

    // ──────────────────────────────────────────────
    // Boot
    // ──────────────────────────────────────────────

    protected static function boot()
    {
        parent::boot();

        static::creating(function (PrescriptionItem $item) {
            if (! $item->subtotal && $item->quantity && $item->unit_price) {
                $item->subtotal = $item->quantity * $item->unit_price;
            }
        });
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Resep tempat item ini berada.
     */
    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

    /**
     * Obat yang diresepkan (null untuk baris racikan_group).
     */
    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    /**
     * Batch obat yang digunakan.
     */
    public function batch()
    {
        return $this->belongsTo(MedicineBatch::class, 'medicine_batch_id');
    }

    /**
     * Komponen-komponen bahan dalam kelompok racikan ini.
     * Hanya relevan untuk baris item_type = racikan_group.
     */
    public function racikanItems()
    {
        return $this->hasMany(PrescriptionItem::class, 'racikan_group_id')
                    ->where('item_type', self::TYPE_RACIKAN_ITEM);
    }

    /**
     * Kelompok racikan induk dari komponen ini.
     * Hanya relevan untuk baris item_type = racikan_item.
     */
    public function racikanGroup()
    {
        return $this->belongsTo(PrescriptionItem::class, 'racikan_group_id');
    }

    // ──────────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────────

    /**
     * Hitung total harga kelompok racikan.
     * Σ(harga_komponen × qty_per_racikan) × racikan_count
     */
    public function getTotalHargaRacikanAttribute(): float
    {
        if ($this->item_type !== self::TYPE_RACIKAN_GROUP) {
            return 0;
        }

        $totalPerKapsul = $this->racikanItems->sum(function ($item) {
            return (float) $item->unit_price * (float) $item->qty_per_racikan;
        });

        return $totalPerKapsul * (int) $this->racikan_count;
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Hanya baris obat jadi.
     */
    public function scopeRegular($query)
    {
        return $query->where('item_type', self::TYPE_REGULAR);
    }

    /**
     * Hanya baris header kelompok racikan.
     */
    public function scopeRacikanGroups($query)
    {
        return $query->where('item_type', self::TYPE_RACIKAN_GROUP);
    }

    /**
     * Baris yang perlu dipotong stoknya saat dispense
     * (regular + racikan_item, bukan racikan_group yang hanya header).
     */
    public function scopeDispensable($query)
    {
        return $query->whereIn('item_type', [self::TYPE_REGULAR, self::TYPE_RACIKAN_ITEM]);
    }
}
