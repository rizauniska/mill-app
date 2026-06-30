<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicationRequest extends Model
{
    use HasFactory;

    // ──────────────────────────────────────────────
    // Constants
    // ──────────────────────────────────────────────

    const DECISION_PENDING = 'pending';
    const DECISION_APPROVED = 'approved';
    const DECISION_REJECTED = 'rejected';
    const DECISION_SUGGEST_EXAMINATION = 'suggest_examination';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visit_id',
        'patient_id',
        'request_notes',
        'doctor_decision',
        'doctor_notes',
        'decided_at',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'decided_at' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Kunjungan terkait permintaan obat ini.
     */
    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Pasien yang meminta obat.
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * User yang membuat permintaan obat.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: permintaan obat yang masih menunggu keputusan.
     */
    public function scopePending($query)
    {
        return $query->where('doctor_decision', self::DECISION_PENDING);
    }

    // ──────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────

    /**
     * Daftar semua keputusan yang tersedia.
     */
    public static function decisions(): array
    {
        return [
            self::DECISION_PENDING => 'Menunggu',
            self::DECISION_APPROVED => 'Disetujui',
            self::DECISION_REJECTED => 'Ditolak',
            self::DECISION_SUGGEST_EXAMINATION => 'Disarankan Pemeriksaan',
        ];
    }
}
