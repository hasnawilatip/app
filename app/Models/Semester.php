<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Semester
 *
 * @property int $id
 * @property int $tahun_ajaran_id
 * @property string $nama
 * @property \Illuminate\Support\Carbon $tanggal_mulai
 * @property \Illuminate\Support\Carbon $tanggal_selesai
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $nama_lengkap
 * @property-read \App\Models\TahunAjaran $tahunAjaran
 * @method static \Illuminate\Database\Eloquent\Builder|Semester active()
 * @method static \Illuminate\Database\Eloquent\Builder|Semester newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Semester newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Semester query()
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereTahunAjaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereTanggalMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereTanggalSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Semester extends Model
{
    use HasFactory;

    protected $table = 'semesters';

    protected $fillable = [
        'nama',
        'tahun_ajaran_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean'
    ];

    /**
     * Relationship dengan Tahun Ajaran
     */
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    /**
     * Scope untuk semester aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get current active semester
     */
    public static function getCurrent()
    {
        return static::where('is_active', true)->first();
    }

    /**
     * Set as active semester
     */
    public function setAsActive()
    {
        // Deactivate all other semester in the same tahun ajaran
        static::where('tahun_ajaran_id', $this->tahun_ajaran_id)
            ->where('id', '!=', $this->id)
            ->update(['is_active' => false]);
        
        // Activate this semester
        $this->update(['is_active' => true]);
        
        return $this;
    }

    /**
     * Get semester name with tahun ajaran
     */
    public function getNamaLengkapAttribute()
    {
        return $this->nama . ' ' . $this->tahunAjaran->nama;
    }
}
