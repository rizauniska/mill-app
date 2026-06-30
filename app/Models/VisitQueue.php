<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitQueue extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'visit_queues';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visit_id',
        'queue_number',
        'queue_date',
        'queue_type',
        'status',
        'called_at',
        'served_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'queue_date' => 'date',
            'called_at' => 'datetime',
            'served_at' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────

    /**
     * Kunjungan terkait antrian ini.
     */
    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    // ──────────────────────────────────────────────
    // Static Methods
    // ──────────────────────────────────────────────

    /**
     * Mendapatkan nomor antrian berikutnya untuk tanggal tertentu.
     */
    public static function getNextQueueNumber($date): int
    {
        $maxNumber = static::whereDate('queue_date', $date)->max('queue_number');

        return ($maxNumber ?? 0) + 1;
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    /**
     * Scope: antrian untuk tanggal tertentu.
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('queue_date', $date);
    }

    /**
     * Scope: antrian yang masih menunggu.
     */
    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }
}
