<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\TahunAjaran
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string $nama
 * @property \Illuminate\Support\Carbon $tanggal_mulai
 * @property \Illuminate\Support\Carbon $tanggal_selesai
 * @property bool $is_active
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelas
 * @property-read int|null $kelas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Semester> $semester
 * @property-read int|null $semester_count
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran active()
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran query()
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereTanggalMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereTanggalSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajaran';

    protected $fillable = [
        'nama',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean'
    ];

    /**
     * Relationship dengan Semester
     */
    public function semester()
    {
        return $this->hasMany(Semester::class);
    }

    /**
     * Relationship dengan Kelas
     */
    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    /**
     * Scope untuk tahun ajaran aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get current active tahun ajaran
     */
    public static function getCurrent()
    {
        return static::where('is_active', true)->first();
    }

    /**
     * Set as active tahun ajaran
     */
    public function setAsActive()
    {
        // Deactivate all other tahun ajaran
        static::where('id', '!=', $this->id)->update(['is_active' => false]);
        
        // Activate this tahun ajaran
        $this->update(['is_active' => true]);
        
        return $this;
    }
}
