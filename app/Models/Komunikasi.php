<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * App\Models\Komunikasi
 *
 * @property-read string $formatted_created_at
 * @property-read string $formatted_jadwal_kirim
 * @property-read string $priority_badge_class
 * @property-read string $status_badge_class
 * @property-read \App\Models\Guru|null $guru
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi active()
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi query()
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi scheduled()
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi urgent()
 * @mixin \Eloquent
 */
class Komunikasi extends Model
{
    use HasFactory;

    protected $table = 'komunikasi';

    protected $fillable = [
        'guru_id',
        'lembaga_id',
        'tipe_komunikasi',
        'subjek',
        'pesan',
        'prioritas',
        'target_type',
        'lampiran',
        'jadwal_kirim',
        'status',
        'dibaca_at',
        'last_reply_at',
    ];

    protected $dates = [
        'jadwal_kirim',
        'dibaca_at',
        'last_reply_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'jadwal_kirim' => 'datetime',
        'dibaca_at' => 'datetime',
        'last_reply_at' => 'datetime',
    ];

    /**
     * Relationship to Guru
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    /**
     * Relationship to Lembaga
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Relationship to recipients
     */
    public function recipients()
    {
        return $this->hasMany(KomunikasiRecipient::class);
    }

    /**
     * Relationship to replies
     */
    public function balasan()
    {
        return $this->hasMany(KomunikasiBalasan::class);
    }

    /**
     * Scope for active communications
     */
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'dihapus');
    }

    /**
     * Scope for urgent communications
     */
    public function scopeUrgent($query)
    {
        return $query->where('prioritas', 'urgent');
    }

    /**
     * Scope for scheduled communications
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'dijadwalkan');
    }

    /**
     * Check if communication is read
     */
    public function isRead(): bool
    {
        return !is_null($this->dibaca_at);
    }

    /**
     * Check if communication has replies
     */
    public function hasReplies(): bool
    {
        return $this->balasan()->exists();
    }

    /**
     * Get formatted created date
     */
    public function getFormattedCreatedAtAttribute(): string
    {
        return $this->created_at->format('d M Y H:i');
    }

    /**
     * Get formatted scheduled send date
     */
    public function getFormattedJadwalKirimAttribute(): string
    {
        return $this->jadwal_kirim ? $this->jadwal_kirim->format('d M Y H:i') : '-';
    }

    /**
     * Get priority badge class
     */
    public function getPriorityBadgeClassAttribute(): string
    {
        return match($this->prioritas) {
            'urgent' => 'badge-danger',
            'tinggi' => 'badge-warning',
            'normal' => 'badge-info',
            'rendah' => 'badge-secondary',
            default => 'badge-secondary'
        };
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'terkirim' => 'badge-success',
            'dibaca' => 'badge-info',
            'dibalas' => 'badge-primary',
            'dijadwalkan' => 'badge-warning',
            'gagal' => 'badge-danger',
            default => 'badge-secondary'
        };
    }
}
