<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\AttendanceNotification
 *
 * @property-read \App\Models\QrAttendanceRecord|null $attendanceRecord
 * @property-read mixed $channel_label
 * @property-read mixed $status_color
 * @property-read mixed $status_label
 * @property-read mixed $type_label
 * @property-read \App\Models\User|null $recipient
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification byChannel($channel)
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification byType($type)
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification failed()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification pending()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification sent()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification today()
 * @mixin \Eloquent
 */
class AttendanceNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'attendance_record_id',
        'recipient_id',
        'type',
        'title',
        'message',
        'channel',
        'status',
        'sent_at',
        'metadata'
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'metadata' => 'array'
    ];

    // Relationships
    public function attendanceRecord()
    {
        return $this->belongsTo(QrAttendanceRecord::class, 'attendance_record_id');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeByChannel($query, $channel)
    {
        return $query->where('channel', $channel);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    // Helper methods
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'sent' => 'success',
            'failed' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Menunggu',
            'sent' => 'Terkirim',
            'failed' => 'Gagal',
            default => 'Unknown'
        };
    }

    public function getChannelLabelAttribute()
    {
        return match($this->channel) {
            'email' => 'Email',
            'sms' => 'SMS',
            'whatsapp' => 'WhatsApp',
            'system' => 'Sistem',
            default => 'Unknown'
        };
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'alpha' => 'Alpha',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'early_leave' => 'Pulang Awal',
            default => 'Unknown'
        };
    }

    public function markAsSent()
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now()
        ]);
    }

    public function markAsFailed($reason = null)
    {
        $this->update([
            'status' => 'failed',
            'metadata' => array_merge($this->metadata ?: [], [
                'failure_reason' => $reason,
                'failed_at' => now()->toDateTimeString()
            ])
        ]);
    }

    // Static methods
    public static function createForAttendance($attendanceRecord, $recipientId, $channel = 'system')
    {
        return self::create([
            'attendance_record_id' => $attendanceRecord->id,
            'recipient_id' => $recipientId,
            'type' => $attendanceRecord->status,
            'title' => 'Pemberitahuan Absensi - ' . $attendanceRecord->getUserName(),
            'message' => self::generateMessage($attendanceRecord),
            'channel' => $channel,
            'status' => 'pending'
        ]);
    }

    private static function generateMessage($attendanceRecord)
    {
        $userName = $attendanceRecord->getUserName();
        $sessionName = $attendanceRecord->session->session_name;
        $scanTime = $attendanceRecord->formatted_scan_time;
        $scanDate = $attendanceRecord->formatted_scan_date;

        return match($attendanceRecord->status) {
            'hadir' => "{$userName} hadir pada {$sessionName} di tanggal {$scanDate} pukul {$scanTime}",
            'terlambat' => "{$userName} terlambat hadir pada {$sessionName} di tanggal {$scanDate} pukul {$scanTime}",
            'alpha' => "{$userName} tidak hadir (alpha) pada {$sessionName} di tanggal {$scanDate}",
            'izin' => "{$userName} izin pada {$sessionName} di tanggal {$scanDate}",
            'sakit' => "{$userName} sakit pada {$sessionName} di tanggal {$scanDate}",
            default => "{$userName} tercatat pada {$sessionName} di tanggal {$scanDate} pukul {$scanTime}"
        };
    }

    public static function sendPendingNotifications($limit = 50)
    {
        $notifications = self::pending()->limit($limit)->get();
        
        foreach ($notifications as $notification) {
            try {
                // Here you would implement the actual sending logic
                // For now, we'll just mark as sent
                $notification->markAsSent();
            } catch (\Exception $e) {
                $notification->markAsFailed($e->getMessage());
            }
        }

        return $notifications->count();
    }
}
