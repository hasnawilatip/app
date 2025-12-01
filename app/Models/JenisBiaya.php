<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\JenisBiaya
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string $nama
 * @property string $kode
 * @property string|null $deskripsi
 * @property string|null $keterangan
 * @property string $nominal
 * @property string $periode
 * @property string $wajib
 * @property int $status
 * @property string|null $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $formatted_nominal
 * @property-read \App\Models\Lembaga $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya query()
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereNominal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya wherePeriode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereWajib($value)
 * @mixin \Eloquent
 */
class JenisBiaya extends Model
{
    use HasFactory;

    protected $table = 'jenis_biayas';

    protected $fillable = [
        'lembaga_id',
        'nama',
        'kode', 
        'deskripsi',
        'keterangan',
        'nominal',
        'periode',
        'wajib',
        'status',
        'created_by'
    ];

    protected $casts = [
        'nominal' => 'decimal:2'
    ];

    // Status accessor - convert integer to string
    public function getStatusAttribute($value)
    {
        if ($value === 1 || $value === '1') {
            return 'aktif';
        } elseif ($value === 0 || $value === '0') {
            return 'non-aktif';
        }
        return $value; // return as-is if already string
    }

    // Status mutator - convert string to integer for database
    public function setStatusAttribute($value)
    {
        if ($value === 'aktif') {
            $this->attributes['status'] = 1;
        } elseif ($value === 'non-aktif') {
            $this->attributes['status'] = 0;
        } else {
            $this->attributes['status'] = $value;
        }
    }

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function getFormattedNominalAttribute()
    {
        return 'Rp ' . number_format($this->nominal, 0, ',', '.');
    }
}
