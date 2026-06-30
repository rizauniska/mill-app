<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    // ──────────────────────────────────────────────
    // Constants
    // ──────────────────────────────────────────────

    const STATUS_REGISTERED = 'registered';
    const STATUS_WAITING_LAB = 'waiting_lab';
    const STATUS_LAB_DONE = 'lab_done';
    const STATUS_WAITING_DOCTOR = 'waiting_doctor';
    const STATUS_WITH_DOCTOR = 'with_doctor';
    const STATUS_DOCTOR_DONE = 'doctor_done';
    const STATUS_WAITING_PHARMACY = 'waiting_pharmacy';
    const STATUS_AT_PHARMACY = 'at_pharmacy';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    const TYPE_EXAMINATION = 'examination';
    const TYPE_MEDICATION_REQUEST = 'medication_request';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'patient_id',
        'reservation_id',
        'visit_date',
        'visit_type',
        'status',
        'complaint',
        'diagnosis',
        'doctor_notes',
        'registration_fee_paid',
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
            'visit_date' => 'date',
            'registration_fee_paid' => 'boolean',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Pasien yang berkunjung.
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Reservasi terkait kunjungan ini.
     */
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * User yang membuat kunjungan.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Antrian kunjungan.
     */
    public function queue()
    {
        return $this->hasOne(VisitQueue::class);
    }

    /**
     * Hasil laboratorium kunjungan ini.
     */
    public function labResults()
    {
        return $this->hasMany(LabResult::class);
    }

    /**
     * Rekaman fisioterapi kunjungan ini.
     */
    public function physiotherapyRecords()
    {
        return $this->hasMany(PhysiotherapyRecord::class);
    }

    /**
     * Resep kunjungan ini.
     */
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    /**
     * Pembayaran kunjungan ini.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Permintaan obat dari kunjungan ini.
     */
    public function medicationRequest()
    {
        return $this->hasOne(MedicationRequest::class);
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: kunjungan hari ini.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('visit_date', today());
    }

    /**
     * Scope: kunjungan berdasarkan status.
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: kunjungan berdasarkan tipe.
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('visit_type', $type);
    }

    // ──────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────

    /**
     * Daftar semua status yang tersedia.
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_REGISTERED => 'Terdaftar',
            self::STATUS_WAITING_LAB => 'Menunggu Lab',
            self::STATUS_LAB_DONE => 'Lab Selesai',
            self::STATUS_WAITING_DOCTOR => 'Menunggu Dokter',
            self::STATUS_WITH_DOCTOR => 'Dengan Dokter',
            self::STATUS_DOCTOR_DONE => 'Dokter Selesai',
            self::STATUS_WAITING_PHARMACY => 'Menunggu Apotek',
            self::STATUS_AT_PHARMACY => 'Di Apotek',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }
}
