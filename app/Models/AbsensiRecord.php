<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * App\Models\AbsensiRecord
 *
 * @property int $id
 * @property int $absensi_session_id
 * @property int $siswa_id
 * @property string $status
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $jam_masuk
 * @property \Illuminate\Support\Carbon|null $jam_keluar
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AbsensiNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\AbsensiSession|null $session
 * @property-read \App\Models\Siswa|null $siswa
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord alpha()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord bulanIni()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord byMetode($metode)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord hadir()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord hariIni()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord izin()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord query()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord sakit()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord terlambat()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereAbsensiSessionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereJamKeluar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereJamMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class AbsensiRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'absensi_session_id',
        'siswa_id',
        'status',
        'keterangan',
        'jam_masuk',
        'jam_keluar'
    ];

    protected $casts = [
        'jam_masuk' => 'datetime:H:i',
        'jam_keluar' => 'datetime:H:i'
    ];

    // Relationships
    public function session()
    {
        return $this->belongsTo(AbsensiSession::class, 'absensi_session_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function notifications()
    {
        return $this->hasMany(AbsensiNotification::class, 'absensi_record_id');
    }

    // Scopes
    public function scopeHadir($query)
    {
        return $query->where('status', 'hadir');
    }

    public function scopeSakit($query)
    {
        return $query->where('status', 'sakit');
    }

    public function scopeIzin($query)
    {
        return $query->where('status', 'izin');
    }

    public function scopeAlpha($query)
    {
        return $query->where('status', 'alpha');
    }

    public function scopeTerlambat($query)
    {
        return $query->where('status', 'terlambat');
    }

    public function scopeByMetode($query, $metode)
    {
        return $query->where('metode_absen', $metode);
    }

    public function scopeHariIni($query)
    {
        return $query->whereHas('session', function($q) {
            $q->whereDate('tanggal', today());
        });
    }

    public function scopeBulanIni($query)
    {
        return $query->whereHas('session', function($q) {
            $q->whereMonth('tanggal', now()->month)
              ->whereYear('tanggal', now()->year);
        });
    }

    // Helper methods
    public function isHadir()
    {
        return in_array($this->status, ['hadir', 'terlambat']);
    }

    public function isTerlambat()
    {
        if (!$this->isHadir()) {
            return false;
        }

        $sessionStart = $this->session->tanggal->setTimeFromTimeString($this->session->jam_mulai);
        return $this->created_at->gt($sessionStart->addMinutes(15)); // Terlambat jika > 15 menit
    }

    public function getStatusBadgeClass()
    {
        return match($this->status) {
            'hadir' => 'badge-success',
            'terlambat' => 'badge-warning', 
            'sakit' => 'badge-info',
            'izin' => 'badge-secondary',
            'alpha' => 'badge-danger',
            default => 'badge-light'
        };
    }

    public function getStatusLabel()
    {
        return match($this->status) {
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'sakit' => 'Sakit',
            'izin' => 'Izin',
            'alpha' => 'Alpha',
            default => 'Tidak Diketahui'
        };
    }

    public function getMetodeLabel()
    {
        return match($this->metode_absen) {
            'qr_code' => 'QR Code',
            'manual' => 'Manual',
            'wajah' => 'Pengenalan Wajah',
            'rfid' => 'RFID Card',
            default => 'Tidak Diketahui'
        };
    }

    public function isVerified()
    {
        return !is_null($this->verified_at);
    }

    public function verify($userId = null)
    {
        $this->update([
            'diverifikasi_oleh' => $userId ?? auth()->id(),
            'verified_at' => now()
        ]);
    }

    public function getTerlambatDurasi()
    {
        if (!$this->isTerlambat()) {
            return null;
        }

        $sessionStart = $this->session->tanggal->setTimeFromTimeString($this->session->jam_mulai);
        return $this->created_at->diffInMinutes($sessionStart);
    }

    public function getFotoAbsenUrl()
    {
        if (!$this->foto_absen) {
            return null;
        }

        return asset('storage/absensi/' . $this->foto_absen);
    }

    public function hasLocation()
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }

    public function getLocationLink()
    {
        if (!$this->hasLocation()) {
            return null;
        }

        return "https://maps.google.com/maps?q={$this->latitude},{$this->longitude}";
    }

    // Static methods
    public static function getStatistikSiswa($siswaId, $bulan = null, $tahun = null)
    {
        $query = self::where('siswa_id', $siswaId);
        
        if ($bulan && $tahun) {
            $query->whereHas('session', function($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal', $bulan)
                  ->whereYear('tanggal', $tahun);
            });
        }

        $records = $query->get();
        
        return [
            'total' => $records->count(),
            'hadir' => $records->where('status', 'hadir')->count(),
            'terlambat' => $records->where('status', 'terlambat')->count(),
            'sakit' => $records->where('status', 'sakit')->count(),
            'izin' => $records->where('status', 'izin')->count(),
            'alpha' => $records->where('status', 'alpha')->count(),
            'persentase_kehadiran' => $records->count() > 0 ? 
                round((($records->where('status', 'hadir')->count() + $records->where('status', 'terlambat')->count()) / $records->count()) * 100, 2) : 0
        ];
    }

    public static function getStatistikKelas($kelasId, $bulan = null, $tahun = null)
    {
        $query = self::whereHas('session', function($q) use ($kelasId, $bulan, $tahun) {
            $q->where('kelas_id', $kelasId);
            
            if ($bulan && $tahun) {
                $q->whereMonth('tanggal', $bulan)
                  ->whereYear('tanggal', $tahun);
            }
        });

        $records = $query->get();
        $totalSessions = AbsensiSession::where('kelas_id', $kelasId);
        
        if ($bulan && $tahun) {
            $totalSessions->whereMonth('tanggal', $bulan)
                         ->whereYear('tanggal', $tahun);
        }
        
        $sessionCount = $totalSessions->count();
        $totalSiswa = Kelas::find($kelasId)->siswa()->count();
        $expectedRecords = $sessionCount * $totalSiswa;

        return [
            'total_sessions' => $sessionCount,
            'total_records' => $records->count(),
            'expected_records' => $expectedRecords,
            'hadir' => $records->where('status', 'hadir')->count(),
            'terlambat' => $records->where('status', 'terlambat')->count(),
            'sakit' => $records->where('status', 'sakit')->count(),
            'izin' => $records->where('status', 'izin')->count(),
            'alpha' => $records->where('status', 'alpha')->count(),
            'belum_absen' => $expectedRecords - $records->count(),
            'persentase_kehadiran' => $expectedRecords > 0 ? 
                round((($records->where('status', 'hadir')->count() + $records->where('status', 'terlambat')->count()) / $expectedRecords) * 100, 2) : 0
        ];
    }
}
