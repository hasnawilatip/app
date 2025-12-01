<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\BukuInduk
 *
 * @property int $id
 * @property int $siswa_id
 * @property int $lembaga_id
 * @property string $nomor_induk
 * @property \Illuminate\Support\Carbon $tanggal_masuk
 * @property string|null $asal_sekolah
 * @property string|null $kelas_awal
 * @property string|null $tahun_ajaran_masuk
 * @property string|null $nama_ayah
 * @property string|null $nama_ibu
 * @property string|null $pekerjaan_ayah
 * @property string|null $pekerjaan_ibu
 * @property string|null $alamat_orangtua
 * @property string|null $phone_orangtua
 * @property string|null $wali_murid
 * @property string|null $hubungan_wali
 * @property string|null $phone_wali
 * @property string|null $catatan_khusus
 * @property string $status_siswa
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $status_badge
 * @property-read \App\Models\Siswa $siswa
 * @property-read \App\Models\User|null $verifiedBy
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk pending()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk query()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk rejected()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk verified()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereAlamatOrangtua($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereAsalSekolah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereCatatanKhusus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereHubunganWali($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereKelasAwal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereNamaAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereNamaIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereNomorInduk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk wherePekerjaanAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk wherePekerjaanIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk wherePhoneOrangtua($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk wherePhoneWali($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereStatusSiswa($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereTahunAjaranMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereTanggalMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereWaliMurid($value)
 * @mixin \Eloquent
 */
class BukuInduk extends Model
{
    use HasFactory;

    protected $table = 'buku_induk';

    protected $fillable = [
        'siswa_id',
        'lembaga_id',
        'nomor_induk',
        'tanggal_masuk',
        'asal_sekolah',
        'kelas_awal',
        'tahun_ajaran_masuk',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'alamat_orangtua',
        'phone_orangtua',
        'wali_murid',
        'hubungan_wali',
        'phone_wali',
        'catatan_khusus',
        'status_siswa',
    ];

    protected $dates = [
        'tanggal_masuk',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'tahun_masuk' => 'integer',
        'tanggal_masuk' => 'date',
        'tanggal_verifikasi' => 'datetime',
        'tanggal_lulus' => 'date'
    ];

    /**
     * Relationship dengan Siswa
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relationship dengan User (verified by)
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Scope untuk status verifikasi
     */
    public function scopeVerified($query)
    {
        return $query->where('status_verifikasi', 'verified');
    }

    public function scopePending($query)
    {
        return $query->where('status_verifikasi', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status_verifikasi', 'rejected');
    }

    /**
     * Accessor untuk status verifikasi dengan warna
     */
    public function getStatusBadgeAttribute()
    {
        switch ($this->status_verifikasi) {
            case 'verified':
                return '<span class="badge bg-success">Terverifikasi</span>';
            case 'pending':
                return '<span class="badge bg-warning">Menunggu</span>';
            case 'rejected':
                return '<span class="badge bg-danger">Ditolak</span>';
            default:
                return '<span class="badge bg-secondary">Belum Diproses</span>';
        }
    }

    /**
     * Accessor untuk backward compatibility
     */
    public function getNoIndukAttribute()
    {
        return $this->nomor_induk;
    }
}
