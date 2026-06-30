<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabResult extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visit_id',
        'patient_id',
        'lab_test_id',
        'result_value',
        'result_status',
        'notes',
        'examined_by',
        'examined_at',
        'valid_until',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'examined_at' => 'datetime',
            'valid_until' => 'date',
        ];
    }

    // ──────────────────────────────────────────────
    // Boot
    // ──────────────────────────────────────────────

    protected static function boot()
    {
        parent::boot();

        static::creating(function (LabResult $labResult) {
            if (! $labResult->valid_until && $labResult->examined_at) {
                $labResult->valid_until = Carbon::parse($labResult->examined_at)->addDays(30);
            }
        });
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Kunjungan terkait hasil lab ini.
     */
    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Pasien pemilik hasil lab ini.
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Jenis tes lab yang dilakukan.
     */
    public function labTest()
    {
        return $this->belongsTo(LabTest::class);
    }

    /**
     * User (petugas lab) yang melakukan pemeriksaan.
     */
    public function examiner()
    {
        return $this->belongsTo(User::class, 'examined_by');
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: hasil lab yang masih berlaku untuk pasien tertentu.
     */
    public function scopeValidForPatient($query, int $patientId)
    {
        return $query->where('patient_id', $patientId)
                     ->where('valid_until', '>=', today());
    }

    // ──────────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────────

    /**
     * Accessor: apakah hasil lab masih berlaku.
     */
    public function getIsValidAttribute(): bool
    {
        if (! $this->valid_until) {
            return false;
        }

        return $this->valid_until->gte(today());
    }
}
