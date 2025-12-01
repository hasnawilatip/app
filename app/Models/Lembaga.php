<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * App\Models\Lembaga
 *
 * @property int $id
 * @property string $nama
 * @property string|null $nama_singkat
 * @property string|null $npsn
 * @property string|null $nsm
 * @property string $jenis
 * @property string $alamat
 * @property string|null $phone
 * @property string|null $email
 * @property string $kepala_sekolah
 * @property string|null $logo
 * @property string $kode_lembaga
 * @property int $yayasan_id
 * @property int|null $jenjang_id
 * @property bool $status
 * @property string $timezone
 * @property string $date_format
 * @property string $time_format
 * @property string $language
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $telepon
 * @property string|null $website
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GateAttendanceSession> $gateAttendanceSessions
 * @property-read int|null $gate_attendance_sessions_count
 * @property-read mixed $nama_lengkap
 * @property-read mixed $tingkat_names
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Guru> $guru
 * @property-read int|null $guru_count
 * @property-read \App\Models\Jenjang|null $jenjang
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jurusan> $jurusan
 * @property-read int|null $jurusan_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelas
 * @property-read int|null $kelas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MataPelajaran> $mataPelajaran
 * @property-read int|null $mata_pelajaran_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @property-read \App\Models\Yayasan $yayasan
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga active()
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga jenis($jenis)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga query()
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereDateFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereJenis($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereJenjangId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereKepalaSekolah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereKodeLembaga($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereLanguage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereNamaSingkat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereNpsn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereNsm($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereTimeFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereTimezone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereWebsite($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereYayasanId($value)
 * @mixin \Eloquent
 */
class Lembaga extends Model
{
    use HasFactory;

    protected $table = 'lembaga';

    protected $fillable = [
        'nama',
        'nama_singkat',
        'npsn',
        'nsm',
        'jenis',
        'alamat',
        'phone',
        'email',
        'kepala_sekolah',
        'logo',
        'kode_lembaga',
        'yayasan_id',
        'jenjang_id',
        'status',
        'timezone',
        'date_format',
        'time_format',
        'language'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    /**
     * Relationship dengan Yayasan
     */
    public function yayasan()
    {
        return $this->belongsTo(Yayasan::class);
    }

    /**
     * Relationship dengan Jenjang
     */
    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class);
    }

    /**
     * Relationship dengan User
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relationship dengan Guru
     */
    public function guru()
    {
        return $this->hasMany(Guru::class);
    }

    /**
     * Relationship dengan Kelas
     */
    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    /**
     * Relationship dengan Jurusan
     */
    public function jurusan()
    {
        return $this->hasMany(Jurusan::class);
    }

    /**
     * Relationship dengan Mata Pelajaran
     */
    public function mataPelajaran()
    {
        return $this->hasMany(MataPelajaran::class);
    }

    /**
     * Relationship dengan Siswa melalui Kelas
     */
    public function siswa()
    {
        return $this->hasManyThrough(Siswa::class, Kelas::class);
    }

    /**
     * Get admin lembaga
     */
    public function adminLembaga()
    {
        return $this->users()->whereHas('userRoles', function($query) {
            $query->where('role_name', 'admin_lembaga');
        });
    }

    /**
     * Get gate attendance sessions for this lembaga
     */
    public function gateAttendanceSessions()
    {
        return $this->hasMany(\App\Models\GateAttendanceSession::class, 'lembaga_id');
    }

    /**
     * Scope untuk lembaga aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope berdasarkan jenis lembaga
     */
    public function scopeJenis($query, $jenis)
    {
        return $query->where('jenis', $jenis);
    }

    /**
     * Get formatted nama with jenis
     */
    public function getNamaLengkapAttribute()
    {
        return $this->jenis . ' ' . $this->nama;
    }

    /**
     * Get education level names based on institution type
     */
    public function getTingkatNamesAttribute()
    {
        switch ($this->jenis) {
            case 'TK':
                return [
                    '1' => 'TK A',
                    '2' => 'TK B'
                ];
            case 'SD':
            case 'MI':
                return [
                    '1' => 'Kelas 1',
                    '2' => 'Kelas 2',
                    '3' => 'Kelas 3',
                    '4' => 'Kelas 4',
                    '5' => 'Kelas 5',
                    '6' => 'Kelas 6'
                ];
            case 'SMP':
            case 'MTs':
                return [
                    '7' => 'Kelas 7',
                    '8' => 'Kelas 8',
                    '9' => 'Kelas 9'
                ];
            case 'SMA':
            case 'MA':
            case 'SMK':
                return [
                    '10' => 'Kelas 10',
                    '11' => 'Kelas 11',
                    '12' => 'Kelas 12'
                ];
            default:
                return [];
        }
    }

    /**
     * Generate NIS otomatis berdasarkan format NSM + 2 digit tahun + 5 digit nomor urut
     * Format: [NSM][YY][NNNNN]  
     * Contoh: 3125202010592500001 (NSM: 312520201059, Tahun: 25, Urut: 00001)
     */
    public function generateNis($tahunMasuk = null)
    {
        return \App\Helpers\NISGenerator::generate($this->id, $tahunMasuk);
    }

    /**
     * Validasi format NIS
     */
    public function validateNisFormat($nis)
    {
        return \App\Helpers\NISGenerator::validateFormat($nis, $this->id);
    }

    /**
     * Parse informasi dari NIS
     */
    public function parseNis($nis)
    {
        return \App\Helpers\NISGenerator::parse($nis);
    }
}
