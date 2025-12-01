<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * App\Models\BeritaLembaga
 *
 * @property-read \App\Models\User|null $author
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|BeritaLembaga newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BeritaLembaga newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BeritaLembaga published()
 * @method static \Illuminate\Database\Eloquent\Builder|BeritaLembaga query()
 * @mixin \Eloquent
 */
class BeritaLembaga extends Model
{
    use HasFactory;

    protected $fillable = [
        'lembaga_id',
        'user_id',
        'judul',
        'slug',
        'excerpt',
        'konten',
        'gambar_utama',
        'galeri',
        'kategori',
        'status',
        'is_featured',
        'allow_comments',
        'tags',
        'published_at',
        'views_count',
        'meta_description',
        'meta_keywords'
    ];

    protected $casts = [
        'galeri' => 'array',
        'tags' => 'array',
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
        'allow_comments' => 'boolean',
        'views_count' => 'integer'
    ];

    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Auto generate slug
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($berita) {
            if (empty($berita->slug)) {
                $berita->slug = Str::slug($berita->judul);
            }
        });
    }

    // Scope untuk berita published
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    // DISABLED: is_featured column does not exist in beritas table
    // public function scopeFeatured($query)
    // {
    //     return $query->where('is_featured', true);
    // }

    // Status helpers
    public function isPublished()
    {
        return $this->status === 'published';
    }

    public function isDraft()
    {
        return $this->status === 'draft';
    }
}
