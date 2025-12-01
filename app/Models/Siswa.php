<?php

namespace App\Models;

use App\Traits\HasWorkflows;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Nicolaslopezj\Searchable\SearchableTrait;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Siswa
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int|null $user_id
 * @property int|null $wali_id
 * @property string|null $wali_status
 * @property string $nis
 * @property string|null $nisn
 * @property string|null $foto
 * @property string $nama
 * @property string|null $jurusan
 * @property \App\Models\Kelas|null $kelas
 * @property string $jenis_kelamin
 * @property \Illuminate\Support\Carbon $tanggal_lahir
 * @property string $tempat_lahir
 * @property string $alamat
 * @property string|null $no_telp
 * @property string|null $email
 * @property string $agama
 * @property \Illuminate\Support\Carbon $tanggal_masuk
 * @property bool $status_aktif
 * @property int|null $kelas_id
 * @property string|null $nama_ayah
 * @property string|null $nama_ibu
 * @property string|null $pekerjaan_ayah
 * @property string|null $pekerjaan_ibu
 * @property string|null $penghasilan_ortu
 * @property int|null $anak_ke
 * @property int|null $jumlah_saudara
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BukuInduk|null $bukuInduk
 * @property-read \App\Models\Jurusan|null $jurusanRelation
 * @property-read \App\Models\Kelas|null $kelasRelation
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Tagihan> $tagihan
 * @property-read int|null $tagihan_count
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\User|null $wali
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkflowInstance> $workflowInstances
 * @property-read int|null $workflow_instances_count
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa active()
 * @method static \Database\Factories\SiswaFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa query()
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa search($search, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa searchRestricted($search, $restriction, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereAgama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereAnakKe($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereJumlahSaudara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereJurusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNamaAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNamaIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNis($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNisn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNoTelp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa wherePekerjaanAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa wherePekerjaanIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa wherePenghasilanOrtu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereStatusAktif($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereTanggalMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereWaliId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereWaliStatus($value)
 * @mixin \Eloquent
 */
class Siswa extends Model
{
    use HasFactory;
    use SearchableTrait;
    use HasWorkflows;
    
    protected $table = 'siswas';
    
    protected $fillable = [
        'user_id',
        'lembaga_id',
        'wali_id',
        'wali_status',
        'nis',
        'nisn',
        'foto',
        'nama',
        'jurusan',
        'kelas',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'alamat',
        'no_telp',
        'email',
        'agama',
        'tanggal_masuk',
        'status_aktif',
        'kelas_id',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'penghasilan_ortu',
        'anak_ke',
        'jumlah_saudara',
        'tanggal_keluar',
    ];
    
    protected $casts = [
        'status_aktif' => 'boolean',
        'tanggal_lahir' => 'date',
        'tanggal_masuk' => 'date',
        'tanggal_keluar' => 'date',
    ];
    
    protected $searchable = [
        'columns' => [
            'nama' => 10,
            'nisn' => 10,            
        ],
    ];

    /**
     * Get the user that owns the Siswa
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Di model Siswa
    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'siswa_id');
    }

    /**
     * Get the buku induk for the siswa
     */
    public function bukuInduk()
    {
        return $this->hasOne(BukuInduk::class);
    }

    /**
     * Get the mutasi keluar records for the siswa
     */
    public function mutasiKeluar()
    {
        return $this->hasMany(MutasiKeluar::class);
    }

    /**
     * Get the wali that owns the Siswa
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function wali(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wali_id')->withDefault([
             'name' => 'Belum ada wali murid'
        ]);
    }

    /**
     * Get the kelas that owns the Siswa
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Get the kelas that owns the Siswa
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kelasRelation(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Get the jurusan that owns the Siswa
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function jurusanRelation(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    /**
     * Get the lembaga through kelas
     */
    public function lembaga()
    {
        return $this->hasOneThrough(Lembaga::class, Kelas::class, 'id', 'id', 'kelas_id', 'lembaga_id');
    }

    /**
     * Scope for active students
     */
    public function scopeActive($query)
    {
        return $query->where('status_aktif', true);
    }

    /**
     * Boot method to add model events
     */
    protected static function boot()
    {
        parent::boot();
        
        // Automatically create buku induk when a student is created
        static::created(function ($siswa) {
            self::createBukuIndukForSiswa($siswa);
        });
    }

    /**
     * Create buku induk record for the student
     */
    public static function createBukuIndukForSiswa($siswa)
    {
        try {
            // Check if buku induk already exists
            if ($siswa->bukuInduk()->exists()) {
                Log::info("BukuInduk already exists for siswa: {$siswa->id}");
                return;
            }

            // Generate unique no_induk with better collision handling
            $tahun = date('Y');
            $maxRetries = 10;
            $attempt = 0;
            
            do {
                $lastNumber = BukuInduk::where('nomor_induk', 'like', "BI/{$tahun}/%")
                    ->orderBy('nomor_induk', 'desc')
                    ->first();
                
                if ($lastNumber) {
                    // Extract number from nomor_induk like "BI/2025/0001"
                    $parts = explode('/', $lastNumber->nomor_induk);
                    $lastNum = isset($parts[2]) ? (int) $parts[2] : 0;
                    $newNumber = $lastNum + 1;
                } else {
                    $newNumber = 1;
                }
                
                $nomorInduk = "BI/" . $tahun . "/" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
                
                // Try to create with minimal required fields that actually exist in database
                try {
                    $bukuInduk = BukuInduk::create([
                        'siswa_id' => $siswa->id,
                        'nomor_induk' => $nomorInduk,
                        'tanggal_masuk' => $siswa->created_at ?? now(),
                        'lembaga_id' => $siswa->kelasRelation->lembaga_id ?? 1, // Get from kelas relation
                        'status_siswa' => 'aktif',
                    ]);
                    
                    Log::info("Successfully created BukuInduk for siswa: {$siswa->id} with nomor_induk: {$nomorInduk}");
                    return $bukuInduk;
                    
                } catch (\Illuminate\Database\QueryException $e) {
                    // Handle unique constraint violation
                    if (strpos($e->getMessage(), 'Duplicate entry') !== false || 
                        strpos($e->getMessage(), 'UNIQUE constraint') !== false) {
                        $attempt++;
                        Log::warning("Duplicate no_induk detected for siswa {$siswa->id}, retrying... (attempt {$attempt})");
                        continue;
                    }
                    throw $e;
                }
                
            } while ($attempt < $maxRetries);
            
            throw new \Exception("Failed to generate unique no_induk after {$maxRetries} attempts");
            
        } catch (\Exception $e) {
            Log::error('Failed to create buku induk for siswa: ' . $siswa->id . ' - ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Try one more time with even simpler data
            try {
                $fallbackNomorInduk = "BI/{$siswa->id}/" . time();
                
                $bukuInduk = BukuInduk::create([
                    'siswa_id' => $siswa->id,
                    'nomor_induk' => $fallbackNomorInduk,
                    'tanggal_masuk' => now(),
                    'lembaga_id' => $siswa->kelasRelation->lembaga_id ?? 1,
                    'status_siswa' => 'aktif',
                ]);
                
                Log::info("Created fallback BukuInduk for siswa: {$siswa->id}");
                return $bukuInduk;
                
            } catch (\Exception $fallbackException) {
                Log::error('Even fallback creation failed for siswa: ' . $siswa->id . ' - ' . $fallbackException->getMessage());
                throw $fallbackException;
            }
        }
    }

}
