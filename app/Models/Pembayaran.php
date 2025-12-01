<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Pembayaran
 *
 * @property int $id
 * @property int $tagihan_id
 * @property string|null $tanggal_bayar
 * @property int|null $user_id
 * @property string $nomor_pembayaran
 * @property string $jumlah_bayar
 * @property string $metode_pembayaran
 * @property string|null $referensi_pembayaran
 * @property string $tanggal_pembayaran
 * @property string|null $catatan
 * @property string|null $bukti_bayar
 * @property string|null $bukti_pembayaran
 * @property string $status
 * @property int|null $confirmed_by
 * @property string|null $confirmed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $confirmedBy
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\Tagihan $tagihan
 * @property-read Pembayaran|null $tagihan_details
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\PembayaranFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran query()
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereBuktiBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereBuktiPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereConfirmedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereConfirmedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereJumlahBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereMetodePembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereNomorPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereReferensiPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereTagihanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereTanggalBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereTanggalPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereUserId($value)
 * @mixin \Eloquent
 */
class Pembayaran extends Model
{
    use HasFactory;    
    protected $table = 'pembayarans';
    protected $fillable = [
        'tagihan_id',
        'wali_id',
        'tanggal_bayar',
        'metode_pembayaran',
        'jumlah_bayar',
        'status',
        'bukti_bayar',
        'user_id',
        'nomor_pembayaran',
        'confirmed_by',
        'confirmed_at'
    ];
    /**
     * Get the tagihan that owns the Pembayaran
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tagihan(): BelongsTo
    {
       ;
        return $this->belongsTo(Tagihan::class);
        
    }
    public function tagihan_details(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class);
    }
    // Dalam model Pembayaran

    // public function tagihan_details()
    // {
    //     return $this->belongsTo(TagihanDetail::class);
    // }



    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Get the user that owns the Pembayaran
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who confirmed the payment
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($tagihan) {
            $tagihan->user_id = auth()->id();
        });

        static::updating(function ($tagihan) {
            $tagihan->user_id = auth()->id();
        });
    }
}


