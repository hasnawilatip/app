<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * App\Models\QrAttendanceSession
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QrAttendanceRecord> $attendanceRecords
 * @property-read int|null $attendance_records_count
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\Kelas|null $kelas
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession active()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession byUserType($userType)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession ongoing()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession query()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession today()
 * @mixin \Eloquent
 */
class QrAttendanceSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'session_name',
        'session_type',
        'user_type',
        'kelas_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'qr_code',
        'qr_secret',
        'lokasi',
        'radius_meter',
        'status',
        'deskripsi',
        'settings',
        'created_by'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
        'radius_meter' => 'integer',
        'settings' => 'array'
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->qr_code)) {
                $model->qr_code = 'QRA-' . strtoupper(Str::random(8)) . '-' . date('YmdHi');
            }
            if (empty($model->qr_secret)) {
                $model->qr_secret = Str::random(32);
            }
        });
    }

    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendanceRecords()
    {
        return $this->hasMany(QrAttendanceRecord::class, 'session_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    public function scopeByUserType($query, $userType)
    {
        return $query->where('user_type', $userType)->orWhere('user_type', 'all');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('tanggal', today());
    }

    public function scopeOngoing($query)
    {
        $now = now()->format('H:i');
        return $query->where('status', 'aktif')
                    ->whereTime('jam_mulai', '<=', $now)
                    ->whereTime('jam_selesai', '>=', $now);
    }

    // Helper methods
    public function isActive()
    {
        return $this->status === 'aktif' && 
               $this->tanggal->isToday() &&
               now()->between(
                   $this->tanggal->setTimeFromTimeString($this->jam_mulai),
                   $this->tanggal->setTimeFromTimeString($this->jam_selesai)
               );
    }

    public function isExpired()
    {
        return $this->tanggal->isPast() || 
               ($this->tanggal->isToday() && now()->isAfter($this->tanggal->setTimeFromTimeString($this->jam_selesai)));
    }

    public function canUserAttend($user)
    {
        if ($this->user_type === 'all') {
            return true;
        }

        $userRole = $user->getPrimaryRole();
        return $this->user_type === $userRole;
    }

    public function generateQrCodeData()
    {
        return [
            'session_id' => $this->id,
            'qr_code' => $this->qr_code,
            'secret' => $this->qr_secret,
            'timestamp' => now()->timestamp,
            'expires_at' => $this->tanggal->setTimeFromTimeString($this->jam_selesai)->timestamp
        ];
    }

    public function getAttendanceStats()
    {
        $total = $this->attendanceRecords()->count();
        $hadir = $this->attendanceRecords()->where('status', 'hadir')->count();
        $terlambat = $this->attendanceRecords()->where('status', 'terlambat')->count();
        $izin = $this->attendanceRecords()->where('status', 'izin')->count();
        $sakit = $this->attendanceRecords()->where('status', 'sakit')->count();
        $alpha = $this->attendanceRecords()->where('status', 'alpha')->count();

        return [
            'total' => $total,
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'izin' => $izin,
            'sakit' => $sakit,
            'alpha' => $alpha,
            'persentase_kehadiran' => $total > 0 ? round(($hadir + $terlambat) / $total * 100, 2) : 0
        ];
    }

    public function autoClose()
    {
        if ($this->isExpired() && $this->status === 'aktif') {
            $this->update(['status' => 'selesai']);
            return true;
        }
        return false;
    }

    // Static methods
    public static function createDailySession($lembagaId, $sessionName, $userType, $jamMulai, $jamSelesai, $createdBy)
    {
        return self::create([
            'lembaga_id' => $lembagaId,
            'session_name' => $sessionName,
            'session_type' => 'general',
            'user_type' => $userType,
            'tanggal' => today(),
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'status' => 'aktif',
            'created_by' => $createdBy
        ]);
    }

    public static function createClassSession($lembagaId, $kelasId, $sessionName, $jamMulai, $jamSelesai, $createdBy)
    {
        return self::create([
            'lembaga_id' => $lembagaId,
            'kelas_id' => $kelasId,
            'session_name' => $sessionName,
            'session_type' => 'class',
            'user_type' => 'siswa',
            'tanggal' => today(),
            'jam_mulai' => $jamMulai,
            'jam_selesai' => $jamSelesai,
            'status' => 'aktif',
            'created_by' => $createdBy
        ]);
    }
}
