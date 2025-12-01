<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\WaliMuridSiswa
 *
 * @property int $id
 * @property int $wali_murid_id
 * @property int $siswa_id
 * @property string $hubungan
 * @property bool $is_primary
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Siswa $siswa
 * @property-read \App\Models\WaliMurid $waliMurid
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa query()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereHubungan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereIsPrimary($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereWaliMuridId($value)
 * @mixin \Eloquent
 */
class WaliMuridSiswa extends Model
{
    use HasFactory;

    protected $table = 'wali_murid_siswa';

    protected $fillable = [
        'wali_murid_id',
        'siswa_id',
        'hubungan',
        'is_primary'
    ];

    protected $casts = [
        'is_primary' => 'boolean'
    ];

    /**
     * Relasi ke WaliMurid
     */
    public function waliMurid()
    {
        return $this->belongsTo(WaliMurid::class);
    }

    /**
     * Relasi ke Siswa
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
