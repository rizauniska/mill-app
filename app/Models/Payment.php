<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'payment_number',
        'visit_id',
        'otc_sale_id',
        'patient_id',
        'cashier_id',
        'cashier_type',
        'payment_type',
        'payment_method',
        'total_amount',
        'paid_amount',
        'change_amount',
        'payment_date',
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
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
            'payment_date' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Kunjungan terkait pembayaran ini.
     */
    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Penjualan OTC terkait pembayaran ini.
     */
    public function otcSale()
    {
        return $this->belongsTo(OtcSale::class);
    }

    /**
     * Pasien yang membayar.
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Kasir yang memproses pembayaran.
     */
    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    /**
     * Item-item dalam pembayaran ini.
     */
    public function items()
    {
        return $this->hasMany(PaymentItem::class);
    }

    // ──────────────────────────────────────────────
    // Static Methods
    // ──────────────────────────────────────────────

    /**
     * Generate nomor pembayaran baru berdasarkan tipe kasir.
     * Format: PAY-REG-YYMMDD-XXXX (pendaftaran) atau PAY-APT-YYMMDD-XXXX (apotek)
     */
    public static function generatePaymentNumber(string $cashierType): string
    {
        $typeCode = match ($cashierType) {
            'registration' => 'REG',
            'pharmacy' => 'APT',
            default => 'GEN',
        };

        $datePrefix = 'PAY-' . $typeCode . '-' . now()->format('ymd') . '-';

        $lastPayment = static::where('payment_number', 'like', $datePrefix . '%')
            ->orderBy('payment_number', 'desc')
            ->first();

        if ($lastPayment) {
            $lastSequence = (int) substr($lastPayment->payment_number, -4);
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
     * Scope: pembayaran hari ini.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('payment_date', today());
    }

    /**
     * Scope: pembayaran berdasarkan tipe kasir (registration / pharmacy).
     */
    public function scopeByCashierType($query, string $cashierType)
    {
        return $query->where('cashier_type', $cashierType);
    }

    /**
     * Scope: pembayaran berdasarkan tipe pembayaran.
     */
    public function scopeByPaymentType($query, string $paymentType)
    {
        return $query->where('payment_type', $paymentType);
    }
}
