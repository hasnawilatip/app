<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Jadwal
 *
 * @property-read mixed $hari_indonesia
 * @property-read mixed $waktu
 * @property-read \App\Models\Guru|null $guru
 * @property-read \App\Models\Kelas|null $kelas
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \App\Models\MataPelajaran|null $mataPelajaran
 * @property-read \App\Models\Ruangan|null $ruangan
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal aktif()
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal query()
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal semester($semester)
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal tahunAjaran($tahun)
 * @mixin \Eloquent
 */
class Jadwal extends Model
{
    use HasFactory;
    
    protected $table = 'jadwal';
    
    protected $fillable = [
        'lembaga_id',
        'guru_id',
        'kelas_id',
        'mata_pelajaran_id',
        'ruangan_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'semester',
        'tahun_ajaran',
        'status'
    ];
    
    protected $casts = [
        'jam_mulai' => 'datetime:H:i:s',
        'jam_selesai' => 'datetime:H:i:s',
    ];
    
    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }
    
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
    
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
    
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }
    
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }
    
    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
    
    public function scopeTahunAjaran($query, $tahun)
    {
        return $query->where('tahun_ajaran', $tahun);
    }
    
    public function scopeSemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }
    
    // Accessors
    public function getWaktuAttribute()
    {
        return $this->jam_mulai->format('H:i') . ' - ' . $this->jam_selesai->format('H:i');
    }
    
    public function getHariIndonesiaAttribute()
    {
        $hari_map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa', 
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        
        return $hari_map[$this->hari] ?? $this->hari;
    }
}
