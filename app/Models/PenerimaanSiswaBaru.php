<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\PenerimaanSiswaBaru
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int $tahun_ajaran_id
 * @property string $nomor_pendaftaran
 * @property string $nama_lengkap
 * @property string $jenis_kelamin
 * @property string $tempat_lahir
 * @property \Illuminate\Support\Carbon $tanggal_lahir
 * @property string $alamat
 * @property string $nama_ayah
 * @property string $nama_ibu
 * @property string|null $pekerjaan_ayah
 * @property string|null $pekerjaan_ibu
 * @property string|null $phone_orangtua
 * @property string|null $email
 * @property string|null $asal_sekolah
 * @property string|null $nilai_rata_rata
 * @property string $kelas_tujuan
 * @property string $jalur_masuk
 * @property string $status_pendaftaran
 * @property \Illuminate\Support\Carbon $tanggal_daftar
 * @property \Illuminate\Support\Carbon|null $tanggal_seleksi
 * @property string|null $keterangan
 * @property array|null $berkas_pendukung
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Lembaga $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru query()
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereAsalSekolah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereBerkasPendukung($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereJalurMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereKelasTujuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereNamaAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereNamaIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereNamaLengkap($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereNilaiRataRata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereNomorPendaftaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru wherePekerjaanAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru wherePekerjaanIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru wherePhoneOrangtua($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereStatusPendaftaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereTahunAjaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereTanggalDaftar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereTanggalSeleksi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class PenerimaanSiswaBaru extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'tahun_ajaran_id',
        'nomor_pendaftaran',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'phone_orangtua',
        'email',
        'asal_sekolah',
        'nilai_rata_rata',
        'kelas_tujuan',
        'jalur_masuk',
        'status_pendaftaran',
        'tanggal_daftar',
        'tanggal_seleksi',
        'keterangan',
        'berkas_pendukung'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_daftar' => 'date',
        'tanggal_seleksi' => 'date',
        'nilai_rata_rata' => 'decimal:2',
        'berkas_pendukung' => 'array'
    ];

    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    // Status helpers
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isDiterima()
    {
        return $this->status === 'diterima';
    }

    public function isDitolak()
    {
        return $this->status === 'ditolak';
    }
}
