<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Spp
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string $tingkat_kelas
 * @property string $nominal
 * @property int $tahun_ajaran_id
 * @property string $bulan
 * @property int $tahun
 * @property \Illuminate\Support\Carbon $tanggal_jatuh_tempo
 * @property string|null $denda_per_hari
 * @property string $status
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\TahunAjaran $tahunAjaran
 * @method static \Illuminate\Database\Eloquent\Builder|Spp aktif()
 * @method static \Illuminate\Database\Eloquent\Builder|Spp byBulan($bulan, $tahun)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp byTingkat($tingkat)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Spp newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Spp query()
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereBulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereDendaPerHari($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereNominal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereTahun($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereTahunAjaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereTanggalJatuhTempo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereTingkatKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Spp extends Model
{
    use HasFactory;

    protected $table = 'spp';

    protected $fillable = [
        'lembaga_id',
        'tingkat_kelas',
        'nominal',
        'tahun_ajaran_id',
        'bulan',
        'tahun',
        'tanggal_jatuh_tempo',
        'denda_per_hari',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'denda_per_hari' => 'decimal:2',
        'tanggal_jatuh_tempo' => 'date',
        'status' => 'string'
    ];

    // Relations
    public function lembaga(): BelongsTo
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeByTingkat($query, $tingkat)
    {
        return $query->where('tingkat_kelas', $tingkat);
    }

    public function scopeByBulan($query, $bulan, $tahun)
    {
        return $query->where('bulan', $bulan)->where('tahun', $tahun);
    }
}
