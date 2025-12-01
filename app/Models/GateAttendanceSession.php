<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * App\Models\GateAttendanceSession
 *
 * @property int $id
 * @property int $lembaga_id
 * @property \Illuminate\Support\Carbon $session_date
 * @property string $session_type
 * @property \Illuminate\Support\Carbon $jam_mulai
 * @property \Illuminate\Support\Carbon $jam_selesai
 * @property \Illuminate\Support\Carbon|null $batas_terlambat
 * @property string $qr_code
 * @property string $status
 * @property string $lokasi_gate
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GateAttendanceRecord> $attendanceRecords
 * @property-read int|null $attendance_records_count
 * @property-read \App\Models\User $creator
 * @property-read mixed $is_active
 * @property-read mixed $session_type_name
 * @property-read mixed $status_color
 * @property-read \App\Models\Lembaga $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession active()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession byType($type)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession query()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession today()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereBatasTerlambat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereJamMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereJamSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereLokasiGate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereQrCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereSessionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereSessionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class GateAttendanceSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'session_date',
        'session_type',
        'jam_mulai',
        'jam_selesai',
        'batas_terlambat',
        'qr_code',
        'status',
        'lokasi_gate',
        'created_by'
    ];

    protected $casts = [
        'session_date' => 'date',
        'jam_mulai' => 'datetime:H:i:s',
        'jam_selesai' => 'datetime:H:i:s',
        'batas_terlambat' => 'datetime:H:i:s'
    ];

    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendanceRecords()
    {
        return $this->hasMany(GateAttendanceRecord::class, 'session_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeToday($query)
    {
        return $query->where('session_date', Carbon::today());
    }

    public function scopeByType($query, $type)
    {
        return $query->where('session_type', $type);
    }

    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    // Accessor & Mutators
    public function getSessionTypeNameAttribute()
    {
        $types = [
            'masuk_guru' => 'Masuk Guru',
            'masuk_siswa' => 'Masuk Siswa',
            'pulang_guru' => 'Pulang Guru',
            'pulang_siswa' => 'Pulang Siswa',
        ];

        return $types[$this->session_type] ?? $this->session_type;
    }

    public function getStatusColorAttribute()
    {
        return [
            'aktif' => 'success',
            'selesai' => 'secondary',
            'dibatalkan' => 'danger'
        ][$this->status] ?? 'secondary';
    }

    public function getIsActiveAttribute()
    {
        if ($this->status !== 'aktif') {
            return false;
        }

        $now = now();
        $sessionTime = Carbon::parse($this->session_date->format('Y-m-d') . ' ' . $this->jam_mulai->format('H:i:s'));
        $endTime = Carbon::parse($this->session_date->format('Y-m-d') . ' ' . $this->jam_selesai->format('H:i:s'));

        return $now->between($sessionTime, $endTime);
    }

    // Methods
    public function closeSession()
    {
        $this->update(['status' => 'selesai']);
    }

    public function getAttendanceCount()
    {
        return $this->attendanceRecords()->count();
    }

    public function getAttendanceByStatus($status)
    {
        return $this->attendanceRecords()->where('status', $status)->count();
    }

    public function getTotalExpected()
    {
        // Calculate expected attendees based on session type
        $lembaga = $this->lembaga;
        
        if (str_contains($this->session_type, 'guru')) {
            return $lembaga->guru()->where('status', true)->count();
        }
        
        if (str_contains($this->session_type, 'siswa')) {
            return $lembaga->siswa()->where('status_aktif', true)->count();
        }

        return 0;
    }

    public function getAttendancePercentage()
    {
        $total = $this->getTotalExpected();
        $attended = $this->getAttendanceCount();

        return $total > 0 ? round(($attended / $total) * 100, 1) : 0;
    }
}
