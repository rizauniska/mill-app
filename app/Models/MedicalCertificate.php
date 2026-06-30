<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalCertificate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'certificate_number',
        'patient_id',
        'patient_name',
        'patient_age',
        'occupation',
        'address',
        'certificate_date',
        'description',
        'signed_by',
        'created_by',
    ];

    protected $casts = [
        'certificate_date' => 'date',
        'patient_age'      => 'integer',
    ];

    // ── Relationships ────────────────────────────────
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Static Helpers ───────────────────────────────
    /**
     * Generate certificate number format: 001/SKB/KLM/VI/2025
     */
    public static function generateCertificateNumber(?string $date = null): string
    {
        $d = $date ? \Carbon\Carbon::parse($date) : now();

        $bulanRomawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
        $bulan = $bulanRomawi[$d->month - 1];
        $tahun = $d->year;

        // Count existing certificates in same month/year
        $count = static::whereYear('certificate_date', $tahun)
            ->whereMonth('certificate_date', $d->month)
            ->withTrashed()
            ->count() + 1;

        return sprintf('%03d/SKB/KLM/%s/%s', $count, $bulan, $tahun);
    }

    // ── Accessors ────────────────────────────────────
    public function getCertificateDateFormattedAttribute(): string
    {
        if (!$this->certificate_date) return '-';
        $namaBulan = ['Januari','Februari','Maret','April','Mei','Juni',
                      'Juli','Agustus','September','Oktober','November','Desember'];
        $d = $this->certificate_date;
        return $d->day . ' ' . $namaBulan[$d->month - 1] . ' ' . $d->year;
    }
}
