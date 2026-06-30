<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhysiotherapyRecord extends Model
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
        'physiotherapy_service_id',
        'therapist_notes',
        'performed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'performed_at' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Kunjungan terkait rekaman fisioterapi ini.
     */
    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Pasien yang menjalani fisioterapi.
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Layanan fisioterapi yang dilakukan.
     */
    public function service()
    {
        return $this->belongsTo(PhysiotherapyService::class, 'physiotherapy_service_id');
    }
}
