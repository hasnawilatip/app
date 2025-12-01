<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Kelas
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string|null $nama
 * @property string $nama_kelas
 * @property int $tingkat
 * @property string|null $jurusan
 * @property int|null $tahun_ajaran_id
 * @property int|null $wali_kelas_id
 * @property int $kapasitas
 * @property bool $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $full_name
 * @property-read mixed $jumlah_siswa
 * @property-read \App\Models\User|null $guruWali
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @property-read \App\Models\TahunAjaran|null $tahunAjaran
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas active()
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas byTahunAjaran($tahunAjaranId)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas query()
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereJurusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereKapasitas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereNamaKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereTahunAjaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereTingkat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereWaliKelasId($value)
 * @mixin \Eloquent
 */
class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama',
        'tingkat',
        'jurusan',
        'wali_kelas_id',
        'lembaga_id',
        'tahun_ajaran_id',
        'kapasitas',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
        'kapasitas' => 'integer',
        'tingkat' => 'integer'
    ];

    /**
     * Relationship dengan Lembaga
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Relationship dengan TahunAjaran
     */
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    /**
     * Relationship dengan Guru Wali
     */
    public function guruWali()
    {
        return $this->belongsTo(User::class, 'wali_kelas_id');
    }

    /**
     * Relationship dengan Siswa
     */
    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    /**
     * Scope untuk kelas aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope untuk kelas berdasarkan lembaga
     */
    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    /**
     * Scope untuk kelas berdasarkan tahun ajaran
     */
    public function scopeByTahunAjaran($query, $tahunAjaranId)
    {
        return $query->where('tahun_ajaran_id', $tahunAjaranId);
    }

    /**
     * Get full name (contoh: Kelas 1A - MI Nurul Huda)
     */
    public function getFullNameAttribute()
    {
        return $this->nama . ' - ' . ($this->lembaga->nama_singkat ?? 'Unknown');
    }

    /**
     * Check if kelas is full
     */
    public function isFull()
    {
        $jumlahSiswa = $this->siswa()->count();
        return $jumlahSiswa >= $this->kapasitas;
    }

    /**
     * Get available capacity
     */
    public function getAvailableCapacity()
    {
        $jumlahSiswa = $this->siswa()->count();
        return max(0, $this->kapasitas - $jumlahSiswa);
    }

    /**
     * Get jumlah siswa attribute
     */
    public function getJumlahSiswaAttribute()
    {
        return $this->siswa()->count();
    }
}
