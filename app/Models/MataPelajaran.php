<?php

namespace App\Models;

use App\Traits\HasLembaga;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * App\Models\MataPelajaran
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string $nama
 * @property string|null $kode
 * @property string|null $deskripsi
 * @property int $jam_per_minggu
 * @property string $jenis
 * @property bool $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $full_name
 * @property-read mixed $lembaga_name
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jenjang> $jenjang
 * @property-read int|null $jenjang_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\KurikulumStruktur> $kurikulumStruktur
 * @property-read int|null $kurikulum_struktur_count
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserRole> $lembagaFromRoles
 * @property-read int|null $lembaga_from_roles_count
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran active()
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran jenis($jenis)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran query()
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran wajib()
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereJamPerMinggu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereJenis($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class MataPelajaran extends Model
{
    use HasFactory, HasLembaga;

    protected $table = 'mata_pelajarans';

    protected $fillable = [
        'nama',
        'kode',
        'deskripsi',
        'jam_per_minggu',
        'jenis',
        'status',
        'lembaga_id'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    // Relationships
    public function jenjang(): BelongsToMany
    {
        return $this->belongsToMany(Jenjang::class, 'mata_pelajaran_jenjang')
                    ->withPivot('tingkat_kelas', 'jam_per_minggu', 'is_wajib', 'semester')
                    ->withTimestamps();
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
        return $query->where('status', true);
    }

    public function scopeWajib($query)
    {
        return $query->where('jenis', 'Wajib');
    }

    public function scopeJenis($query, $jenis)
    {
        return $query->where('jenis', $jenis);
    }

    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }

    // Helper methods
    public function getFullNameAttribute(): string
    {
        return $this->nama . ' (' . $this->kode . ')';
    }

    public function isForJenjang(string $jenjangKode): bool
    {
        return $this->jenjang()->where('kode', $jenjangKode)->exists();
    }

    public function getJamPerMingguForJenjang(int $jenjangId): int
    {
        $pivot = $this->jenjang()->where('jenjang_id', $jenjangId)->first();
        return $pivot ? $pivot->pivot->jam_per_minggu : 0;
    }
}
