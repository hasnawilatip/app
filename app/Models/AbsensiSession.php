<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * App\Models\AbsensiSession
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int $kelas_id
 * @property \Illuminate\Support\Carbon $tanggal
 * @property \Illuminate\Support\Carbon $jam_mulai
 * @property \Illuminate\Support\Carbon|null $jam_selesai
 * @property string|null $status
 * @property string|null $qr_code
 * @property int $guru_id
 * @property string|null $mata_pelajaran
 * @property string|null $catatan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $guru
 * @property-read \App\Models\Kelas $kelas
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AbsensiNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AbsensiRecord> $records
 * @property-read int|null $records_count
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession aktif()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession hariIni()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession query()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereGuruId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereJamMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereJamSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereMataPelajaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereQrCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereTanggal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class AbsensiSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'kelas_id', 
        'guru_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'mata_pelajaran',
        'status',
        'qr_code',
        'catatan'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i',
    ];

    protected $attributes = [
        'status' => 'aktif',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->qr_code)) {
                $model->qr_code = 'ABS-' . strtoupper(Str::random(8)) . '-' . date('Ymd');
            }
            if (empty($model->status)) {
                $model->status = 'aktif';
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

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function records()
    {
        return $this->hasMany(AbsensiRecord::class, 'absensi_session_id');
    }

    public function notifications()
    {
        return $this->hasManyThrough(AbsensiNotification::class, AbsensiRecord::class, 'absensi_session_id', 'absensi_record_id');
    }

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', today());
    }

    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    // Helper methods
    public function isActive()
    {
        return $this->status === 'aktif';
    }

    public function canScan()
    {
        $now = now();
        $sessionStart = $this->tanggal->setTimeFromTimeString($this->jam_mulai);
        $sessionEnd = $this->tanggal->setTimeFromTimeString($this->jam_selesai);
        
        return $this->isActive() && $now->between($sessionStart, $sessionEnd->addMinutes(30));
    }

    public function getQrCodeUrl()
    {
        return route('absensi.scan', ['code' => $this->qr_code]);
    }

    public function generateQrCode()
    {
        // Generate QR code content dengan data session
        $qrData = [
            'session_id' => $this->id,
            'code' => $this->qr_code,
            'kelas' => $this->kelas->nama_kelas,
            'tanggal' => $this->tanggal->format('Y-m-d'),
            'jam' => $this->jam_mulai
        ];

        return json_encode($qrData);
    }

    public function getStatistik()
    {
        $totalSiswa = $this->kelas->siswa()->count();
        $totalAbsen = $this->records()->count();
        
        return [
            'total_siswa' => $totalSiswa,
            'total_absen' => $totalAbsen,
            'hadir' => $this->records()->where('status', 'hadir')->count(),
            'sakit' => $this->records()->where('status', 'sakit')->count(),
            'izin' => $this->records()->where('status', 'izin')->count(),
            'alpha' => $this->records()->where('status', 'alpha')->count(),
            'belum_absen' => $totalSiswa - $totalAbsen,
            'persentase_kehadiran' => $totalSiswa > 0 ? round(($this->records()->where('status', 'hadir')->count() / $totalSiswa) * 100, 2) : 0
        ];
    }
}
