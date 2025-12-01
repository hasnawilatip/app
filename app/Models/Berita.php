<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * App\Models\Berita
 *
 * @property-read \App\Models\User|null $author
 * @property-read mixed $excerpt
 * @property-read mixed $formatted_published_at
 * @property-read mixed $reading_time
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|Berita byKategori($kategori)
 * @method static \Illuminate\Database\Eloquent\Builder|Berita byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|Berita newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Berita newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Berita published()
 * @method static \Illuminate\Database\Eloquent\Builder|Berita query()
 * @method static \Illuminate\Database\Eloquent\Builder|Berita yayasan()
 * @mixin \Eloquent
 */
class Berita extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'judul',
        'konten',
        'excerpt',
        'gambar',
        'slug',
        'status',
        'kategori',
        'lembaga_id',
        'author_id',
        'published_at',
        'views',
        // 'is_featured', // Column does not exist in database
        'tags'
    ];
    
    protected $casts = [
        'published_at' => 'datetime',
        'tags' => 'array',
        // 'is_featured' => 'boolean' // Column does not exist in database
    ];
    
    protected $dates = [
        'published_at'
    ];
    
    // Relationships
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }
    
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
    
    // Scopes
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
    
    // DISABLED: is_featured column does not exist in beritas table
    // public function scopeFeatured($query)
    // {
    //     return $query->where('is_featured', true);
    // }
    
    public function scopeByLembaga($query, $lembagaId)
    {
        return $query->where('lembaga_id', $lembagaId);
    }
    
    public function scopeYayasan($query)
    {
        return $query->whereNull('lembaga_id');
    }
    
    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }
    
    // Accessors
    public function getExcerptAttribute($value)
    {
        return $value ?: Str::limit(strip_tags($this->konten), 150);
    }
    
    public function getReadingTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->konten));
        return ceil($wordCount / 200); // Assume 200 words per minute
    }
    
    public function getFormattedPublishedAtAttribute()
    {
        return $this->published_at ? $this->published_at->format('d M Y') : null;
    }
    
    // Methods
    public function incrementViews()
    {
        $this->increment('views');
    }
    
    public function isPublished()
    {
        return $this->status === 'published' && 
               $this->published_at && 
               $this->published_at <= now();
    }
    
    // Boot method for auto-generating slug
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($berita) {
            if (!$berita->slug) {
                $berita->slug = Str::slug($berita->judul);
                
                // Ensure slug is unique
                $originalSlug = $berita->slug;
                $count = 1;
                while (static::where('slug', $berita->slug)->exists()) {
                    $berita->slug = $originalSlug . '-' . $count;
                    $count++;
                }
            }
        });
        
        static::updating(function ($berita) {
            if ($berita->isDirty('judul') && !$berita->isDirty('slug')) {
                $berita->slug = Str::slug($berita->judul);
                
                // Ensure slug is unique
                $originalSlug = $berita->slug;
                $count = 1;
                while (static::where('slug', $berita->slug)->where('id', '!=', $berita->id)->exists()) {
                    $berita->slug = $originalSlug . '-' . $count;
                    $count++;
                }
            }
        });
    }
}
