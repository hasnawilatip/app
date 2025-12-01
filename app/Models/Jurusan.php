<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Jurusan
 *
 * @property int $id
 * @property string $kode_jurusan
 * @property string $nama_jurusan
 * @property string|null $deskripsi
 * @property string|null $kompetensi_keahlian
 * @property int $kapasitas_maksimal
 * @property bool $status
 * @property int $lembaga_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $nama_lengkap
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelas
 * @property-read int|null $kelas_count
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MataPelajaran> $mataPelajaran
 * @property-read int|null $mata_pelajaran_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan aktif()
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan lembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereKapasitasMaksimal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereKodeJurusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereKompetensiKeahlian($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereNamaJurusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Jurusan extends Model
{
    use HasFactory;

    protected $table = 'jurusan';

    protected $fillable = [
        'kode_jurusan',
        'nama_jurusan',
        'deskripsi',
        'kompetensi_keahlian',
        'kapasitas_maksimal',
        'status',
        'lembaga_id'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    // Relasi ke Lembaga
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    // Relasi ke Kelas
    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    // Relasi ke Siswa
    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    // Relasi ke Mata Pelajaran
    public function mataPelajaran()
    {
        return $this->hasMany(MataPelajaran::class);
    }

    // Scope untuk jurusan aktif
    public function scopeAktif($query)
    {
        return $query->where('status', true);
    }

    // Scope untuk lembaga tertentu
    public function scopeLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    // Accessor untuk nama lengkap
    public function getNamaLengkapAttribute()
    {
        return $this->kode_jurusan . ' - ' . $this->nama_jurusan;
    }

    // Method untuk cek apakah jurusan sudah penuh
    public function isPenuh()
    {
        if ($this->kapasitas_maksimal <= 0) {
            return false; // Tidak ada batasan
        }
        
        return $this->siswa()->count() >= $this->kapasitas_maksimal;
    }

    // Method untuk sisa kapasitas
    public function sisaKapasitas()
    {
        if ($this->kapasitas_maksimal <= 0) {
            return 'Tidak terbatas';
        }
        
        $terisi = $this->siswa()->count();
        $sisa = $this->kapasitas_maksimal - $terisi;
        
        return max(0, $sisa);
    }
}
