<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * App\Models\GateAttendanceRecord
 *
 * @property int $id
 * @property int $session_id
 * @property int $user_id
 * @property string $user_type
 * @property int|null $user_reference_id
 * @property string $scan_type
 * @property \Illuminate\Support\Carbon $scan_time
 * @property string $status
 * @property string $lokasi_gate
 * @property string|null $device_info
 * @property string|null $ip_address
 * @property string|null $foto_scan
 * @property bool $is_valid
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $formatted_scan_date
 * @property-read mixed $formatted_scan_time
 * @property-read mixed $scan_type_label
 * @property-read mixed $status_color
 * @property-read mixed $status_label
 * @property-read mixed $user_type_label
 * @property-read \App\Models\Guru|null $guru
 * @property-read \App\Models\GateAttendanceSession $session
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\Staf|null $staf
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord byDateRange($startDate, $endDate)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord byScanType($scanType)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord byStatus($status)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord byUserType($userType)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord query()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord today()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord valid()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereDeviceInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereFotoScan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereIsValid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereLokasiGate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereScanTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereScanType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereSessionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereUserReferenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereUserType($value)
 * @mixin \Eloquent
 */
class GateAttendanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'user_id',
        'user_type',
        'user_reference_id',
        'scan_type',
        'scan_time',
        'status',
        'lokasi_gate',
        'device_info',
        'ip_address',
        'foto_scan',
        'is_valid',
        'keterangan'
    ];

    protected $casts = [
        'scan_time' => 'datetime',
        'is_valid' => 'boolean'
    ];

    // Relationships
    public function session()
    {
        return $this->belongsTo(GateAttendanceSession::class, 'session_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'user_reference_id')->where('user_type', 'guru');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'user_reference_id')->where('user_type', 'siswa');
    }

    public function staf()
    {
        return $this->belongsTo(Staf::class, 'user_reference_id')->where('user_type', 'staf');
    }

    // Scopes
    public function scopeValid($query)
    {
        return $query->where('is_valid', true);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('scan_time', Carbon::today());
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByUserType($query, $userType)
    {
        return $query->where('user_type', $userType);
    }

    public function scopeByScanType($query, $scanType)
    {
        return $query->where('scan_type', $scanType);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('scan_time', [$startDate, $endDate]);
    }

    // Accessors
    public function getFormattedScanTimeAttribute()
    {
        return $this->scan_time->format('H:i:s');
    }

    public function getFormattedScanDateAttribute()
    {
        return $this->scan_time->format('d/m/Y');
    }

    public function getStatusColorAttribute()
    {
        return [
            'tepat_waktu' => 'success',
            'terlambat' => 'warning',
            'pulang_awal' => 'info',
            'normal' => 'success'
        ][$this->status] ?? 'secondary';
    }

    public function getStatusLabelAttribute()
    {
        return [
            'tepat_waktu' => 'Tepat Waktu',
            'terlambat' => 'Terlambat',
            'pulang_awal' => 'Pulang Awal',
            'normal' => 'Normal'
        ][$this->status] ?? ucwords($this->status);
    }

    public function getScanTypeLabelAttribute()
    {
        return [
            'masuk' => 'Masuk',
            'keluar' => 'Keluar'
        ][$this->scan_type] ?? ucwords($this->scan_type);
    }

    public function getUserTypeLabelAttribute()
    {
        return [
            'guru' => 'Guru',
            'siswa' => 'Siswa',
            'staf' => 'Staf'
        ][$this->user_type] ?? ucwords($this->user_type);
    }

    // Methods
    public function getUserReference()
    {
        switch ($this->user_type) {
            case 'guru':
                return $this->guru;
            case 'siswa':
                return $this->siswa;
            case 'staf':
                return $this->staf;
            default:
                return null;
        }
    }

    public function getUserName()
    {
        $userRef = $this->getUserReference();
        return $userRef ? $userRef->nama : ($this->user->nama ?? 'Unknown');
    }

    public function getUserPhoto()
    {
        $userRef = $this->getUserReference();
        return $userRef ? $userRef->foto : null;
    }

    public function getAdditionalInfo()
    {
        $userRef = $this->getUserReference();
        
        if (!$userRef) {
            return null;
        }

        switch ($this->user_type) {
            case 'guru':
                return $userRef->jabatan ?? 'Guru';
            case 'siswa':
                return $userRef->kelas ? $userRef->kelas->nama : 'Siswa';
            case 'staf':
                return $userRef->divisi ?? 'Staf';
            default:
                return null;
        }
    }

    public function invalidate($reason = null)
    {
        $this->update([
            'is_valid' => false,
            'keterangan' => $reason ?? 'Record invalidated'
        ]);
    }

    public function validate($reason = null)
    {
        $this->update([
            'is_valid' => true,
            'keterangan' => $reason ?? 'Record validated'
        ]);
    }
}
