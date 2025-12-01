<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\SoalUjian
 *
 * @property-read \App\Models\UjianOnline|null $ujianOnline
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian active()
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian byUjian($ujianId)
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian ordered()
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian query()
 * @mixin \Eloquent
 */
class SoalUjian extends Model
{
    use HasFactory;

    protected $fillable = [
        'ujian_online_id',
        'pertanyaan',
        'tipe_soal',
        'pilihan_jawaban',
        'jawaban_benar',
        'penjelasan',
        'bobot_nilai',
        'urutan',
        'gambar',
        'status'
    ];

    protected $casts = [
        'pilihan_jawaban' => 'array',
        'bobot_nilai' => 'decimal:2',
        'status' => 'boolean'
    ];

    public function ujianOnline()
    {
        return $this->belongsTo(UjianOnline::class);
    }

    public function getPilihanJawabanFormatted()
    {
        if ($this->tipe_soal === 'pilihan_ganda' && $this->pilihan_jawaban) {
            return collect($this->pilihan_jawaban)->map(function ($pilihan, $key) {
                return [
                    'key' => chr(65 + $key), // A, B, C, D
                    'text' => $pilihan
                ];
            });
        }
        return collect();
    }

    public function getJawabanBenarFormatted()
    {
        if ($this->tipe_soal === 'pilihan_ganda' && $this->jawaban_benar) {
            // Convert index to letter (0 = A, 1 = B, etc.)
            return chr(65 + (int)$this->jawaban_benar);
        }
        return $this->jawaban_benar;
    }

    public function scopeByUjian($query, $ujianId)
    {
        return $query->where('ujian_online_id', $ujianId);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan', 'asc');
    }
}
