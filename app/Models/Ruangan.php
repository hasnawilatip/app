<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Ruangan
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string $kode_ruangan
 * @property string $nama_ruangan
 * @property int $kapasitas
 * @property string $tipe_ruangan
 * @property array|null $fasilitas
 * @property string $status
 * @property string|null $lantai
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $fasilitas_list
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jadwal> $jadwal
 * @property-read int|null $jadwal_count
 * @property-read \App\Models\Lembaga $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan aktif()
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan tipe($tipe)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereFasilitas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereKapasitas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereKodeRuangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereLantai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereNamaRuangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereTipeRuangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Ruangan extends Model
{
    use HasFactory;
    
    protected $table = 'ruangans';
    
    protected $fillable = [
        'lembaga_id',
        'kode_ruangan',
        'nama_ruangan',
        'kapasitas',
        'tipe_ruangan',
        'fasilitas',
        'status',
        'lantai',
        'keterangan'
    ];
    
    protected $casts = [
        'fasilitas' => 'array',
        'kapasitas' => 'integer'
    ];
    
    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }
    
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }
    
    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
    
    public function scopeTipe($query, $tipe)
    {
        return $query->where('tipe', $tipe);
    }
    
    // Accessors
    public function getFasilitasListAttribute()
    {
        return is_array($this->fasilitas) ? implode(', ', $this->fasilitas) : $this->fasilitas;
    }
}
