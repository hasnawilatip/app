<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Guru
 *
 * @property int $id
 * @property string|null $nip
 * @property int $user_id
 * @property int $lembaga_id
 * @property string $nama
 * @property string $jenis_kelamin
 * @property string $tempat_lahir
 * @property string $tanggal_lahir
 * @property string $alamat
 * @property string $phone
 * @property string|null $email
 * @property string|null $foto
 * @property string|null $pendidikan_terakhir
 * @property string|null $tanggal_masuk
 * @property string $status_kepegawaian
 * @property bool $status
 * @property int|null $mata_pelajaran_id
 * @property string|null $nuptk
 * @property string|null $jabatan
 * @property \Illuminate\Support\Carbon|null $tanggal_mulai_tugas
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $full_name
 * @property-read mixed $status_color
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelasWali
 * @property-read int|null $kelas_wali_count
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\MataPelajaran|null $mataPelajaran
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Guru active()
 * @method static \Illuminate\Database\Eloquent\Builder|Guru byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru byStatus($status)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Guru newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Guru query()
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereJabatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereMataPelajaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereNuptk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru wherePendidikanTerakhir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereStatusKepegawaian($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereTanggalMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereTanggalMulaiTugas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereUserId($value)
 * @mixin \Eloquent
 */
class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'user_id',
        'lembaga_id',
        'nip',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'phone',
        'email',
        'foto',
        'pendidikan_terakhir',
        'tanggal_masuk',
        'status_kepegawaian',
        'status',
        'mata_pelajaran_id',
        'nuptk',
        'jabatan',
        'tanggal_mulai_tugas',
        'keterangan'
    ];

    protected $casts = [
        'status' => 'boolean',
        'tanggal_mulai_tugas' => 'date'
    ];

    /**
     * Relationship dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship dengan Lembaga
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Relationship dengan MataPelajaran
     */
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    /**
     * Relationship dengan Kelas yang diwali
     */
    public function kelasWali()
    {
        return $this->hasMany(Kelas::class, 'guru_wali_id', 'user_id');
    }

    /**
     * Relationship dengan JadwalPelajaran
     */
    public function jadwalPelajarans()
    {
        return $this->hasMany(JadwalPelajaran::class, 'guru_id', 'id');
    }

    /**
     * Scope untuk guru aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope berdasarkan lembaga
     */
    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    /**
     * Scope berdasarkan status pegawai
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status_pegawai', $status);
    }

    /**
     * Get full name dari user
     */
    public function getFullNameAttribute()
    {
        return $this->user->name ?? 'Unknown';
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status_pegawai) {
            'PNS' => 'success',
            'GTT' => 'primary', 
            'GTY' => 'info',
            'Honorer' => 'warning',
            default => 'secondary'
        };
    }
}
