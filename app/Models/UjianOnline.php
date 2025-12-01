<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\UjianOnline
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelasYangDiizinkan
 * @property-read int|null $kelas_yang_diizinkan_count
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SoalUjian> $soalAktif
 * @property-read int|null $soal_aktif_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SoalUjian> $soalUjian
 * @property-read int|null $soal_ujian_count
 * @method static \Illuminate\Database\Eloquent\Builder|UjianOnline newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UjianOnline newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UjianOnline query()
 * @mixin \Eloquent
 */
class UjianOnline extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'judul',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'durasi_menit',
        'total_soal',
        'nilai_minimum',
        'status',
        'kelas_yang_diizinkan',
        'acak_soal',
        'tampilkan_hasil_langsung',
        'instruksi'
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'kelas_yang_diizinkan' => 'array',
        'acak_soal' => 'boolean',
        'tampilkan_hasil_langsung' => 'boolean',
        'nilai_minimum' => 'decimal:2'
    ];

    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function kelasYangDiizinkan()
    {
        return $this->belongsToMany(Kelas::class, 'ujian_kelas', 'ujian_online_id', 'kelas_id');
    }

    public function soalUjian()
    {
        return $this->hasMany(SoalUjian::class);
    }

    public function soalAktif()
    {
        return $this->hasMany(SoalUjian::class)->where('status', true)->orderBy('urutan');
    }

    // Helper methods
    public function getTotalSoalTersedia()
    {
        return $this->soalAktif()->count();
    }

    public function isReady()
    {
        return $this->getTotalSoalTersedia() >= $this->total_soal;
    }
}
