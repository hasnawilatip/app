<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\WaliMurid
 *
 * @property int $id
 * @property int $user_id
 * @property int $lembaga_id
 * @property string $nama
 * @property string $jenis_kelamin
 * @property string $alamat
 * @property string $no_telp
 * @property string|null $email
 * @property string|null $pekerjaan
 * @property string|null $pendidikan_terakhir
 * @property string|null $penghasilan
 * @property bool $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $hubungan
 * @property mixed $phone
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $primarySiswa
 * @property-read int|null $primary_siswa_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid active()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid query()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereNoTelp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid wherePekerjaan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid wherePendidikanTerakhir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid wherePenghasilan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereUserId($value)
 * @mixin \Eloquent
 */
class WaliMurid extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'email',
        'no_telp', // database menggunakan 'no_telp', bukan 'phone'
        'jenis_kelamin',
        'alamat',
        'pekerjaan',
        'pendidikan_terakhir',
        'penghasilan',
        'lembaga_id',
        'user_id',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    /**
     * Accessor untuk field phone (kompatibilitas)
     */
    public function getPhoneAttribute()
    {
        return $this->no_telp;
    }
    
    /**
     * Mutator untuk field phone (kompatibilitas)
     */
    public function setPhoneAttribute($value)
    {
        $this->attributes['no_telp'] = $value;
    }

    /**
     * Accessor untuk hubungan dari siswa utama
     */
    public function getHubunganAttribute()
    {
        // Coba ambil dari siswa utama (primary)
        $primarySiswa = $this->primarySiswa()->first();
        if ($primarySiswa && $primarySiswa->pivot) {
            return $primarySiswa->pivot->hubungan;
        }
        
        // Jika tidak ada siswa utama, ambil dari siswa pertama
        $firstSiswa = $this->siswa()->first();
        if ($firstSiswa && $firstSiswa->pivot) {
            return $firstSiswa->pivot->hubungan;
        }
        
        return null;
    }

    /**
     * Relasi many-to-many ke siswa melalui tabel wali_murid_siswa
     */
    public function siswa()
    {
        return $this->belongsToMany(Siswa::class, 'wali_murid_siswa', 'wali_murid_id', 'siswa_id')
                    ->withPivot(['hubungan', 'is_primary'])
                    ->withTimestamps();
    }
    
    /**
     * Relasi ke siswa utama (primary)
     */
    public function primarySiswa()
    {
        return $this->belongsToMany(Siswa::class, 'wali_murid_siswa', 'wali_murid_id', 'siswa_id')
                    ->withPivot(['hubungan', 'is_primary'])
                    ->wherePivot('is_primary', true)
                    ->withTimestamps();
    }

    /**
     * Relasi ke lembaga
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Relasi ke user (jika wali murid memiliki akun user)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk status aktif
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope untuk lembaga tertentu
     */
    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }
}
