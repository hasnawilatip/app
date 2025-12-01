<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Yayasan
 *
 * @property int $id
 * @property string $nama
 * @property string|null $kode
 * @property string $alamat
 * @property string|null $kota
 * @property string|null $provinsi
 * @property string|null $telepon
 * @property string|null $email
 * @property string|null $website
 * @property string|null $deskripsi
 * @property string|null $visi
 * @property string|null $misi
 * @property string|null $ketua
 * @property string|null $sekretaris
 * @property string|null $bendahara
 * @property string|null $logo
 * @property bool $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lembaga> $lembaga
 * @property-read int|null $lembaga_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lembaga> $lembagaAktif
 * @property-read int|null $lembaga_aktif_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lembaga> $lembagas
 * @property-read int|null $lembagas_count
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan active()
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereBendahara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereKetua($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereKota($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereMisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereProvinsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereSekretaris($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereVisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereWebsite($value)
 * @mixin \Eloquent
 */
class Yayasan extends Model
{
    use HasFactory;

    protected $table = 'yayasan';

    protected $fillable = [
        'nama',
        'kode',
        'alamat',
        'kota',
        'provinsi', 
        'telepon',
        'email',
        'website',
        'logo',
        'deskripsi',
        'visi',
        'misi',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    /**
     * Relationship dengan Lembaga
     */
    public function lembaga()
    {
        return $this->hasMany(Lembaga::class);
    }

    /**
     * Relationship dengan Lembaga (plural)
     */
    public function lembagas()
    {
        return $this->hasMany(Lembaga::class);
    }

    /**
     * Get active lembaga
     */
    public function lembagaAktif()
    {
        return $this->hasMany(Lembaga::class)->where('status', true);
    }

    /**
     * Get lembaga by jenis
     */
    public function getLembagaByJenis($jenis)
    {
        return $this->lembaga()->where('jenis', $jenis)->where('status', true)->get();
    }

    /**
     * Scope untuk yayasan aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
