<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\Models\TagihanDetail
 *
 * @property int $id
 * @property int $tagihan_id
 * @property string $keterangan
 * @property string $jumlah
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $jumlah_biaya
 * @property-read mixed $nama_biaya
 * @property-read \App\Models\Pembayaran|null $pembayaran
 * @property-read \App\Models\Tagihan $tagihan
 * @method static \Database\Factories\TagihanDetailFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereTagihanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class TagihanDetail extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'tagihan_id',
        'keterangan',
        'jumlah'
    ];

    /**
     * Get the tagihan that owns the TagihanDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class);
    }

    /**
     * Get the pembayaran that owns the TagihanDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class);
    }   

    /**
     * Accessor for backward compatibility
     */
    public function getNamaBiayaAttribute()
    {
        return $this->keterangan;
    }

    /**
     * Accessor for backward compatibility  
     */
    public function getJumlahBiayaAttribute()
    {
        return $this->jumlah;
    }
    
}
