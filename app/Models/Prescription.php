<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'prescription_number',
        'visit_id',
        'patient_id',
        'status',
        'notes',
        'dispensed_by',
        'dispensed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dispensed_at' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Kunjungan terkait resep ini.
     */
    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Pasien pemilik resep ini.
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * User (apoteker) yang menyerahkan obat.
     */
    public function dispenser()
    {
        return $this->belongsTo(User::class, 'dispensed_by');
    }

    /**
     * Item-item dalam resep ini (semua tipe: regular, racikan_group, racikan_item).
     */
    public function items()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    /**
     * Hanya kelompok-kelompok obat racikan (header/group).
     */
    public function racikanGroups()
    {
        return $this->hasMany(PrescriptionItem::class)
                    ->where('item_type', PrescriptionItem::TYPE_RACIKAN_GROUP);
    }

    /**
     * Hanya obat jadi (regular).
     */
    public function regularItems()
    {
        return $this->hasMany(PrescriptionItem::class)
                    ->where('item_type', PrescriptionItem::TYPE_REGULAR);
    }

    // ──────────────────────────────────────────────
    // Static Methods
    // ──────────────────────────────────────────────

    /**
     * Generate nomor resep baru.
     * Format: RX-YYMMDD-XXXX
     */
    public static function generatePrescriptionNumber(): string
    {
        $datePrefix = 'RX-' . now()->format('ymd') . '-';

        $lastPrescription = static::where('prescription_number', 'like', $datePrefix . '%')
            ->orderBy('prescription_number', 'desc')
            ->first();

        if ($lastPrescription) {
            $lastSequence = (int) substr($lastPrescription->prescription_number, -4);
            $nextSequence = $lastSequence + 1;
        } else {
            $nextSequence = 1;
        }

        return $datePrefix . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
    }

    // ──────────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────────

    /**
     * Accessor: total harga resep.
     *
     * Hanya menjumlahkan:
     * - Obat jadi (regular) → subtotal langsung
     * - Kelompok racikan (racikan_group) → dihitung via accessor total_harga_racikan
     *
     * Baris racikan_item sengaja dikecualikan agar tidak terjadi double counting.
     */
    public function getTotalAmountAttribute(): float
    {
        // Jumlah subtotal obat jadi
        $regularTotal = (float) $this->items()
            ->where('item_type', PrescriptionItem::TYPE_REGULAR)
            ->sum('subtotal');

        // Jumlah harga tiap kelompok racikan (hitung ulang dari komponen bahan)
        $racikanTotal = 0.0;
        $groups = $this->racikanGroups()->with('racikanItems')->get();
        foreach ($groups as $group) {
            $racikanTotal += (float) $group->total_harga_racikan;
        }

        return $regularTotal + $racikanTotal;
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: resep berdasarkan status.
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: resep hari ini.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }
}
