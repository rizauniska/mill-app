<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'medical_record_number',
        'old_medical_record_number',  // tambahkan
        'nik',
        'name',
        'gender',
        'blood_type',
        'birth_date',
        'birth_place',
        'address',
        'province',
        'city',
        'phone',
        'email',
        'occupation',
        'emergency_contact_name',
        'emergency_contact_phone',
        'allergy_notes',
        'medical_history_notes',
        'notes',        // tambahkan
        'legacy_code',  // tambahkan
        'is_registered',
        'registration_date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'is_registered' => 'boolean',
            'registration_date' => 'date',
            'gender' => 'string',
            'blood_type' => 'string',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Kunjungan pasien.
     */
    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    /**
     * Reservasi pasien.
     */
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Hasil laboratorium pasien.
     */
    public function labResults()
    {
        return $this->hasMany(LabResult::class);
    }

    /**
     * Resep pasien.
     */
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    /**
     * Rekaman fisioterapi pasien.
     */
    public function physiotherapyRecords()
    {
        return $this->hasMany(PhysiotherapyRecord::class);
    }

    /**
     * Pembayaran pasien.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Permintaan obat pasien.
     */
    public function medicationRequests()
    {
        return $this->hasMany(MedicationRequest::class);
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: pencarian berdasarkan nama, NIK, nomor rekam medis, atau telepon.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('nik', 'like', "%{$search}%")
                ->orWhere('medical_record_number', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    // ──────────────────────────────────────────────
    // Static Methods
    // ──────────────────────────────────────────────

    /**
     * Generate nomor rekam medis baru.
     * Format: KLM-000001, KLM-000002, dst.
     */
    public static function generateMedicalRecordNumber(): string
    {
        $prefix = 'KLM-';

        $lastPatient = static::withTrashed()
            ->where('medical_record_number', 'like', $prefix . '%')
            ->orderByRaw("CAST(SUBSTRING(medical_record_number, 5) AS UNSIGNED) DESC")
            ->first();

        if ($lastPatient) {
            $lastNumber = (int) substr($lastPatient->medical_record_number, 4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }

    // ──────────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────────

    /**
     * Accessor: menghitung umur pasien dari tanggal lahir.
     */
    public function getAgeAttribute(): ?int
    {
        if (! $this->birth_date) {
            return null;
        }

        return $this->birth_date->age;
    }

    /**
     * Accessor: label jenis kelamin dalam Bahasa Indonesia.
     */
    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => 'Tidak Diketahui',
        };
    }
}
