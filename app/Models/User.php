<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Kunjungan yang dibuat oleh user ini.
     */
    public function createdVisits()
    {
        return $this->hasMany(Visit::class, 'created_by');
    }

    /**
     * Reservasi yang dibuat oleh user ini.
     */
    public function createdReservations()
    {
        return $this->hasMany(Reservation::class, 'created_by');
    }

    /**
     * Hasil lab yang diperiksa oleh user ini.
     */
    public function labResults()
    {
        return $this->hasMany(LabResult::class, 'examined_by');
    }

    /**
     * Pembayaran yang diproses oleh user ini sebagai kasir.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'cashier_id');
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: hanya user aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
