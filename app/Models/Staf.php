<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Staf
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int $user_id
 * @property string|null $nip
 * @property string $nama
 * @property string $jabatan
 * @property string|null $divisi
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $alamat
 * @property \Illuminate\Support\Carbon $tanggal_masuk
 * @property string $status_kepegawaian
 * @property bool $status
 * @property string|null $foto
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QrAttendanceRecord> $attendanceRecords
 * @property-read int|null $attendance_records_count
 * @property-read mixed $foto_url
 * @property-read mixed $full_name
 * @property-read mixed $status_color
 * @property-read mixed $status_label
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Staf active()
 * @method static \Illuminate\Database\Eloquent\Builder|Staf byDivisi($divisi)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf byJabatan($jabatan)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Staf newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Staf query()
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereDivisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereJabatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereStatusKepegawaian($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereTanggalMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereUserId($value)
 * @mixin \Eloquent
 */
class Staf extends Model
{
    use HasFactory;

    protected $table = 'staf';

    protected $fillable = [
        'lembaga_id',
        'user_id',
        'nip',
        'nama',
        'jabatan',
        'divisi',
        'email',
        'phone',
        'alamat',
        'tanggal_masuk',
        'status_kepegawaian',
        'status',
        'foto'
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'status' => 'boolean'
    ];

    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(QrAttendanceRecord::class, 'user_reference_id')
                    ->where('user_type', 'staf');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    public function scopeByJabatan($query, $jabatan)
    {
        return $query->where('jabatan', $jabatan);
    }

    public function scopeByDivisi($query, $divisi)
    {
        return $query->where('divisi', $divisi);
    }

    // Helper methods
    public function getFullNameAttribute()
    {
        return $this->nama;
    }

    public function getStatusLabelAttribute()
    {
        return $this->status ? 'Aktif' : 'Nonaktif';
    }

    public function getStatusColorAttribute()
    {
        return $this->status ? 'success' : 'danger';
    }

    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            return asset('storage/staf/' . $this->foto);
        }
        return asset('images/default-avatar.png');
    }

    public function getTodayAttendance()
    {
        return $this->attendanceRecords()
                    ->whereDate('scan_time', today())
                    ->first();
    }

    public function getAttendanceStats($startDate = null, $endDate = null)
    {
        $query = $this->attendanceRecords();
        
        if ($startDate && $endDate) {
            $query->whereBetween('scan_time', [$startDate, $endDate]);
        } else {
            $query->whereMonth('scan_time', now()->month)
                  ->whereYear('scan_time', now()->year);
        }

        $total = $query->count();
        $hadir = $query->where('status', 'hadir')->count();
        $terlambat = $query->where('status', 'terlambat')->count();
        $izin = $query->where('status', 'izin')->count();
        $sakit = $query->where('status', 'sakit')->count();
        $alpha = $query->where('status', 'alpha')->count();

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

    public function isPresent($date = null)
    {
        $date = $date ?: today();
        
        return $this->attendanceRecords()
                    ->whereDate('scan_time', $date)
                    ->whereIn('status', ['hadir', 'terlambat'])
                    ->exists();
    }

    public function getAttendanceStatus($date = null)
    {
        $date = $date ?: today();
        
        $record = $this->attendanceRecords()
                       ->whereDate('scan_time', $date)
                       ->first();

        return $record ? $record->status : 'alpha';
    }
}
