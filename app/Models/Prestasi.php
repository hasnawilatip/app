<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Prestasi
 *
 * @property int $id
 * @property int $siswa_id
 * @property int $lembaga_id
 * @property string $jenis_prestasi
 * @property string $nama_prestasi
 * @property string $tingkat
 * @property string $juara
 * @property string $penyelenggara
 * @property \Illuminate\Support\Carbon $tanggal_prestasi
 * @property int|null $tahun_ajaran_id
 * @property string|null $semester
 * @property string|null $kategori
 * @property string|null $keterangan
 * @property string|null $bukti_prestasi
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\Siswa $siswa
 * @property-read \App\Models\TahunAjaran|null $tahunAjaran
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi byKategori($kategori)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi byTahun($tahun)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi byTingkat($tingkat)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi query()
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereBuktiPrestasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereJenisPrestasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereJuara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereNamaPrestasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi wherePenyelenggara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereSemester($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereTahunAjaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereTanggalPrestasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereTingkat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Prestasi extends Model
{
    use HasFactory;

    protected $table = 'prestasis';

    protected $fillable = [
        'siswa_id',
        'lembaga_id',
        'jenis_prestasi',
        'nama_prestasi',
        'tingkat',
        'juara',
        'penyelenggara',
        'tanggal_prestasi',
        'tahun_ajaran_id',
        'semester',
        'kategori',
        'keterangan',
        'bukti_prestasi',
        'created_by'
    ];

    protected $casts = [
        'tanggal_prestasi' => 'date',
        'tingkat' => 'string'
    ];

    // Relations
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function lembaga(): BelongsTo
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeByTingkat($query, $tingkat)
    {
        return $query->where('tingkat', $tingkat);
    }

    public function scopeByTahun($query, $tahun)
    {
        return $query->whereYear('tanggal_prestasi', $tahun);
    }

    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }
}
