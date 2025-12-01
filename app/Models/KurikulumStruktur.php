<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\KurikulumStruktur
 *
 * @property-read mixed $semester_display
 * @property-read mixed $status_display
 * @property-read mixed $wajib_display
 * @property-read \App\Models\Jenjang|null $jenjang
 * @property-read \App\Models\MataPelajaran|null $mataPelajaran
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur active()
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur forJenjang($jenjangId)
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur forSemester($semester)
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur forTingkat($tingkat)
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur query()
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur wajib()
 * @mixin \Eloquent
 */
class KurikulumStruktur extends Model
{
    use HasFactory;

    protected $table = 'kurikulum_struktur';

    protected $fillable = [
        'jenjang_id',
        'mata_pelajaran_id',
        'tingkat_kelas',
        'jam_per_minggu',
        'semester',
        'is_wajib',
        'is_active',
        'catatan'
    ];

    protected $casts = [
        'is_wajib' => 'boolean',
        'is_active' => 'boolean',
        'tingkat_kelas' => 'integer',
        'jam_per_minggu' => 'integer'
    ];

    /**
     * Relationship with Jenjang
     */
    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class);
    }

    /**
     * Relationship with MataPelajaran
     */
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    /**
     * Scope for active kurikulum
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for specific jenjang
     */
    public function scopeForJenjang($query, $jenjangId)
    {
        return $query->where('jenjang_id', $jenjangId);
    }

    /**
     * Scope for specific tingkat kelas
     */
    public function scopeForTingkat($query, $tingkat)
    {
        return $query->where('tingkat_kelas', $tingkat);
    }

    /**
     * Scope for wajib subjects
     */
    public function scopeWajib($query)
    {
        return $query->where('is_wajib', true);
    }

    /**
     * Scope for specific semester
     */
    public function scopeForSemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    /**
     * Get total jam per minggu for specific tingkat
     */
    public static function getTotalJamPerMinggu($jenjangId, $tingkatKelas)
    {
        return self::where('jenjang_id', $jenjangId)
                  ->where('tingkat_kelas', $tingkatKelas)
                  ->where('is_active', true)
                  ->sum('jam_per_minggu');
    }

    /**
     * Get kurikulum structure grouped by tingkat
     */
    public static function getStructureByJenjang($jenjangId)
    {
        return self::with(['mataPelajaran'])
                  ->where('jenjang_id', $jenjangId)
                  ->where('is_active', true)
                  ->orderBy('tingkat_kelas')
                  ->orderBy('jam_per_minggu', 'desc')
                  ->get()
                  ->groupBy('tingkat_kelas');
    }

    /**
     * Check if mata pelajaran exists in kurikulum for tingkat
     */
    public static function existsInKurikulum($jenjangId, $mataPelajaranId, $tingkatKelas)
    {
        return self::where('jenjang_id', $jenjangId)
                  ->where('mata_pelajaran_id', $mataPelajaranId)
                  ->where('tingkat_kelas', $tingkatKelas)
                  ->exists();
    }

    /**
     * Get semester display name
     */
    public function getSemesterDisplayAttribute()
    {
        $semesters = [
            'Ganjil' => 'Semester Ganjil',
            'Genap' => 'Semester Genap',
            'Kedua' => 'Semester Ganjil & Genap'
        ];

        return $semesters[$this->semester] ?? $this->semester;
    }

    /**
     * Get status display
     */
    public function getStatusDisplayAttribute()
    {
        return $this->is_active ? 'Aktif' : 'Nonaktif';
    }

    /**
     * Get wajib display
     */
    public function getWajibDisplayAttribute()
    {
        return $this->is_wajib ? 'Wajib' : 'Pilihan';
    }
}
