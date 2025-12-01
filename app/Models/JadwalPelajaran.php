<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\JadwalPelajaran
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int $kelas_id
 * @property int $mata_pelajaran_id
 * @property int $guru_id
 * @property string $hari
 * @property \Illuminate\Support\Carbon $jam_mulai
 * @property \Illuminate\Support\Carbon $jam_selesai
 * @property string|null $ruang_kelas
 * @property bool $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Guru $guru
 * @property-read \App\Models\Kelas $kelas
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\MataPelajaran $mataPelajaran
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran active()
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran byHari($hari)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran byKelas($kelasId)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran query()
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereGuruId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereHari($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereJamMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereJamSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereMataPelajaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereRuangKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class JadwalPelajaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pelajarans';

    protected $fillable = [
        'lembaga_id',
        'kelas_id',
        'mata_pelajaran_id',
        'guru_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruang_kelas',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
        'jam_mulai' => 'datetime:H:i',
        'jam_selesai' => 'datetime:H:i'
    ];

    /**
     * Relationship dengan Lembaga
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Relationship dengan Kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Relationship dengan MataPelajaran
     */
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    /**
     * Relationship dengan Guru
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    /**
     * Scope untuk jadwal aktif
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
     * Scope berdasarkan hari
     */
    public function scopeByHari($query, $hari)
    {
        return $query->where('hari', $hari);
    }

    /**
     * Scope berdasarkan kelas
     */
    public function scopeByKelas($query, $kelasId)
    {
        return $query->where('kelas_id', $kelasId);
    }
}
