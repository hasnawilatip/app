<?php

namespace App\Models;

use App\Traits\HasFormatRupiah;
use App\Traits\HasWorkflows;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\Tagihan
 *
 * @property int $id
 * @property int $siswa_id
 * @property int|null $user_id
 * @property string $tanggal_tagihan
 * @property int|null $biaya_id
 * @property string|null $nomor_tagihan
 * @property string|null $jumlah_tagihan
 * @property string $jumlah_dibayar
 * @property string|null $sisa_tagihan
 * @property string $tanggal_jatuh_tempo
 * @property string $status
 * @property string|null $angkatan
 * @property string|null $kelas
 * @property string|null $keterangan
 * @property string|null $denda
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pembayaran> $pembayaran
 * @property-read int|null $pembayaran_count
 * @property-read \App\Models\Siswa $siswa
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TagihanDetail> $tagihanDetails
 * @property-read int|null $tagihan_details_count
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkflowInstance> $workflowInstances
 * @property-read int|null $workflow_instances_count
 * @method static \Database\Factories\TagihanFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereAngkatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereBiayaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereDenda($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereJumlahDibayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereJumlahTagihan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereNomorTagihan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereSisaTagihan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereTanggalJatuhTempo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereTanggalTagihan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereUserId($value)
 * @mixin \Eloquent
 */
class Tagihan extends Model
{
    use HasFactory;
    use HasFormatRupiah;
    use HasWorkflows;

    protected $table = 'tagihans';
    protected $quarded=[];
    protected $fillable = [
        'siswa_id',
        'user_id',
        'status',
        'tanggal_tagihan',
        'tanggal_jatuh_tempo',
        'keterangan',
        'angkatan',
        'kelas',
        'denda'
    ];
    

    /**
     * Get the user that owns the Tagihan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the siswa that owns the Tagihan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class,'siswa_id');
    }

    /**
     * Get all of the comments for the Tagihan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tagihanDetails(): HasMany
    {
        return $this->hasMany(TagihanDetail::class);
    }

    /**
     * Get all of the Pembayaran for the Tagihan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }
    
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::creating(function ($tagihan) {
            $tagihan->user_id = auth()->id();
        });

        static::updating(function ($tagihan) {
            $tagihan->user_id = auth()->id();
        });
    }
}