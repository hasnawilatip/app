<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * App\Models\QrAttendanceRecord
 *
 * @property-read mixed $formatted_scan_date
 * @property-read mixed $formatted_scan_time
 * @property-read mixed $status_color
 * @property-read mixed $status_label
 * @property-read \App\Models\Guru|null $guru
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AttendanceNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\QrAttendanceSession|null $session
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\Staf|null $staf
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord byDateRange($startDate, $endDate)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord byStatus($status)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord byUserType($userType)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord query()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord thisMonth()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord thisWeek()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord today()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord valid()
 * @mixin \Eloquent
 */
class QrAttendanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'user_id',
        'user_type',
        'user_reference_id',
        'status',
        'scan_time',
        'lokasi_scan',
        'jarak_meter',
        'device_info',
        'ip_address',
        'keterangan',
        'metadata',
        'is_valid',
        'validation_notes'
    ];

    protected $casts = [
        'scan_time' => 'datetime',
        'jarak_meter' => 'decimal:2',
        'metadata' => 'array',
        'is_valid' => 'boolean'
    ];

    // Relationships
    public function session()
    {
        return $this->belongsTo(QrAttendanceSession::class, 'session_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'user_reference_id');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'user_reference_id');
    }

    public function staf()
    {
        return $this->belongsTo(Staf::class, 'user_reference_id');
    }

    public function notifications()
    {
        return $this->hasMany(AttendanceNotification::class, 'attendance_record_id');
    }

    // Scopes
    public function scopeValid($query)
    {
        return $query->where('is_valid', true);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByUserType($query, $userType)
    {
        return $query->where('user_type', $userType);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('scan_time', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('scan_time', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereBetween('scan_time', [
            now()->startOfMonth(),
            now()->endOfMonth()
        ]);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('scan_time', [$startDate, $endDate]);
    }

    // Helper methods
    public function isLate()
    {
        return $this->status === 'terlambat';
    }

    public function isPresent()
    {
        return in_array($this->status, ['hadir', 'terlambat']);
    }

    public function isAbsent()
    {
        return in_array($this->status, ['alpha', 'izin', 'sakit']);
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'hadir' => 'success',
            'terlambat' => 'warning', 
            'izin' => 'info',
            'sakit' => 'secondary',
            'alpha' => 'danger',
            default => 'secondary'
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'alpha' => 'Alpha',
            default => 'Unknown'
        };
    }

    public function getFormattedScanTimeAttribute()
    {
        return $this->scan_time->format('H:i:s');
    }

    public function getFormattedScanDateAttribute()
    {
        return $this->scan_time->format('d/m/Y');
    }

    public function getUserReference()
    {
        return match($this->user_type) {
            'siswa' => $this->siswa,
            'guru' => $this->guru,
            'staf' => $this->staf,
            default => null
        };
    }

    public function getUserName()
    {
        $reference = $this->getUserReference();
        return $reference ? $reference->nama : $this->user->name;
    }

    public function getUserIdentifier()
    {
        $reference = $this->getUserReference();
        if (!$reference) return '-';

        return match($this->user_type) {
            'siswa' => $reference->nis ?? $reference->nisn ?? '-',
            'guru' => $reference->nip ?? '-',
            'staf' => $reference->nip ?? '-',
            default => '-'
        };
    }

    public function calculateLateness()
    {
        $sessionStartTime = Carbon::createFromTimeString($this->session->jam_mulai);
        $scanTime = Carbon::createFromTimeString($this->scan_time->format('H:i:s'));
        
        if ($scanTime->gt($sessionStartTime)) {
            $diff = $scanTime->diff($sessionStartTime);
            return $diff->h * 60 + $diff->i; // Return minutes late
        }
        
        return 0;
    }

    public function sendNotifications()
    {
        // Send notifications based on attendance status
        if ($this->status === 'alpha' || $this->status === 'terlambat') {
            $this->sendAbsenceNotification();
        }
    }

    private function sendAbsenceNotification()
    {
        $userReference = $this->getUserReference();
        if (!$userReference || $this->user_type !== 'siswa') {
            return;
        }

        // Find parent/wali murid
        $waliMurid = WaliMurid::where('siswa_id', $userReference->id)->first();
        if (!$waliMurid || !$waliMurid->user) {
            return;
        }

        AttendanceNotification::create([
            'attendance_record_id' => $this->id,
            'recipient_id' => $waliMurid->user_id,
            'type' => $this->status,
            'title' => 'Pemberitahuan Absensi - ' . $userReference->nama,
            'message' => $this->generateNotificationMessage(),
            'channel' => 'system',
            'status' => 'pending'
        ]);
    }

    private function generateNotificationMessage()
    {
        $userName = $this->getUserName();
        $sessionName = $this->session->session_name;
        $scanTime = $this->formatted_scan_time;
        $scanDate = $this->formatted_scan_date;

        return match($this->status) {
            'terlambat' => "{$userName} terlambat hadir pada {$sessionName} di tanggal {$scanDate} pukul {$scanTime}",
            'alpha' => "{$userName} tidak hadir (alpha) pada {$sessionName} di tanggal {$scanDate}",
            'izin' => "{$userName} izin pada {$sessionName} di tanggal {$scanDate}",
            'sakit' => "{$userName} sakit pada {$sessionName} di tanggal {$scanDate}",
            default => "{$userName} hadir pada {$sessionName} di tanggal {$scanDate} pukul {$scanTime}"
        };
    }

    // Static methods
    public static function recordAttendance($sessionId, $userId, $userType, $userReferenceId, $locationData = null)
    {
        $session = QrAttendanceSession::findOrFail($sessionId);
        
        // Determine status based on time
        $status = 'hadir';
        $now = now();
        $sessionStart = Carbon::createFromTimeString($session->jam_mulai);
        
        if ($now->gt($sessionStart)) {
            $status = 'terlambat';
        }

        $record = self::create([
            'session_id' => $sessionId,
            'user_id' => $userId,
            'user_type' => $userType,
            'user_reference_id' => $userReferenceId,
            'status' => $status,
            'scan_time' => $now,
            'lokasi_scan' => $locationData['coordinates'] ?? null,
            'jarak_meter' => $locationData['distance'] ?? null,
            'device_info' => $locationData['device'] ?? null,
            'ip_address' => request()->ip(),
            'is_valid' => true
        ]);

        // Send notifications
        $record->sendNotifications();

        return $record;
    }
}
