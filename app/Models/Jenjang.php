<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * App\Models\Jenjang
 *
 * @property int $id
 * @property string $kode
 * @property string $nama
 * @property string|null $deskripsi
 * @property int $lama_studi
 * @property int $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read array $tingkat_kelas
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\KurikulumStruktur> $kurikulumStruktur
 * @property-read int|null $kurikulum_struktur_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lembaga> $lembaga
 * @property-read int|null $lembaga_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MataPelajaran> $mataPelajaran
 * @property-read int|null $mata_pelajaran_count
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang active()
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang query()
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereLamaStudi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Jenjang extends Model
{
    use HasFactory;
    
    protected $table = 'jenjang';
    
    protected $fillable = [
        'nama', 'nama_lengkap', 'tingkat_awal', 'tingkat_akhir',
        'has_jurusan', 'has_ujian_nasional', 'kode', 'deskripsi', 'is_active'
    ];
    
    protected $casts = [
        'has_jurusan' => 'boolean',
        'has_ujian_nasional' => 'boolean',
        'is_active' => 'boolean',
    ];
    
    // Relationships
    public function lembaga(): HasMany
    {
        return $this->hasMany(Lembaga::class);
    }
    
    public function mataPelajaran(): BelongsToMany
    {
        return $this->belongsToMany(MataPelajaran::class, 'mata_pelajaran_jenjang')
                    ->withPivot('tingkat_kelas', 'jam_per_minggu', 'is_wajib', 'semester')
                    ->withTimestamps();
    }
    
    // Helper methods
    public function getTingkatKelasAttribute(): array
    {
        return range($this->tingkat_awal, $this->tingkat_akhir);
    }
    
    public function isValidTingkat(int $tingkat): bool
    {
        return $tingkat >= $this->tingkat_awal && $tingkat <= $this->tingkat_akhir;
    }
    /**
     * Relationship with KurikulumStruktur
     */
    public function kurikulumStruktur()
    {
        return $this->hasMany(KurikulumStruktur::class);
    }
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
