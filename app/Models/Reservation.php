<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'patient_id',
        'patient_name',
        'phone',
        'visit_date',
        'status',
        'queue_number',
        'notes',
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
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Pasien yang melakukan reservasi.
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * User yang membuat reservasi.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Kunjungan yang berasal dari reservasi ini.
     */
    public function visit()
    {
        return $this->hasOne(Visit::class);
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: reservasi untuk tanggal tertentu.
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('visit_date', $date);
    }

    /**
     * Scope: reservasi berdasarkan status.
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
