<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

/**
 * App\Models\Configuration
 *
 * @property int $id
 * @property int|null $lembaga_id
 * @property string $key
 * @property string|null $value
 * @property string $type
 * @property string|null $description
 * @property int $is_system
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $actual_value
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration category($category)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration forEntity($entityType, $entityId = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration global()
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration public()
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration query()
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereIsSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereValue($value)
 * @mixin \Eloquent
 */
class Configuration extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_type',
        'entity_id',
        'key',
        'value',
        'type',
        'description',
        'category',
        'is_public',
        'is_encrypted'
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'is_encrypted' => 'boolean',
        'entity_id' => 'integer'
    ];

    /**
     * Get the actual value based on type
     */
    public function getActualValueAttribute()
    {
        $value = $this->is_encrypted ? Crypt::decrypt($this->value) : $this->value;

        return match ($this->type) {
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $value,
            'json', 'array' => json_decode($value, true),
            default => $value
        };
    }

    /**
     * Set value with proper encoding and encryption
     */
    public function setValueAttribute($value)
    {
        $processedValue = match ($this->type) {
            'boolean' => $value ? '1' : '0',
            'integer' => (string) $value,
            'json', 'array' => json_encode($value),
            default => (string) $value
        };

        $this->attributes['value'] = $this->is_encrypted 
            ? Crypt::encrypt($processedValue) 
            : $processedValue;
    }

    /**
     * Scope for entity configurations
     */
    public function scopeForEntity($query, $entityType, $entityId = null)
    {
        return $query->where('entity_type', $entityType)
                    ->where('entity_id', $entityId);
    }

    /**
     * Scope for global configurations
     */
    public function scopeGlobal($query)
    {
        return $query->whereNull('entity_type')->whereNull('entity_id');
    }

    /**
     * Scope for public configurations
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope for category
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get configuration value with caching
     */
    public static function getValue($key, $entityType = null, $entityId = null, $default = null)
    {
        $cacheKey = self::getCacheKey($key, $entityType, $entityId);
        
        return Cache::remember($cacheKey, 3600, function () use ($key, $entityType, $entityId, $default) {
            $config = self::where('key', $key)
                         ->where('entity_type', $entityType)
                         ->where('entity_id', $entityId)
                         ->first();

            return $config ? $config->actual_value : $default;
        });
    }

    /**
     * Set configuration value with caching
     */
    public static function setValue($key, $value, $entityType = null, $entityId = null, $options = [])
    {
        $config = self::updateOrCreate(
            [
                'key' => $key,
                'entity_type' => $entityType,
                'entity_id' => $entityId
            ],
            array_merge([
                'value' => $value,
                'type' => self::detectType($value),
                'category' => 'general',
                'is_public' => false,
                'is_encrypted' => false
            ], $options)
        );

        // Clear cache
        $cacheKey = self::getCacheKey($key, $entityType, $entityId);
        Cache::forget($cacheKey);

        return $config;
    }

    /**
     * Get global configuration
     */
    public static function getGlobal($key, $default = null)
    {
        return self::getValue($key, null, null, $default);
    }

    /**
     * Set global configuration
     */
    public static function setGlobal($key, $value, $options = [])
    {
        return self::setValue($key, $value, null, null, $options);
    }

    /**
     * Get configuration for specific entity
     */
    public static function getForEntity($key, $entityType, $entityId, $default = null)
    {
        // Try entity-specific first, then global fallback
        $value = self::getValue($key, $entityType, $entityId);
        
        if ($value === null) {
            $value = self::getGlobal($key, $default);
        }
        
        return $value;
    }

    /**
     * Get all configurations for entity as array
     */
    public static function getAllForEntity($entityType, $entityId = null, $category = null)
    {
        $query = self::query();
        
        if ($entityType) {
            $query->where('entity_type', $entityType)->where('entity_id', $entityId);
        } else {
            $query->whereNull('entity_type')->whereNull('entity_id');
        }
        
        if ($category) {
            $query->where('category', $category);
        }
        
        return $query->get()->mapWithKeys(function ($config) {
            return [$config->key => $config->actual_value];
        })->toArray();
    }

    /**
     * Detect value type automatically
     */
    private static function detectType($value)
    {
        if (is_bool($value)) return 'boolean';
        if (is_int($value)) return 'integer';
        if (is_array($value) || is_object($value)) return 'json';
        return 'string';
    }

    /**
     * Generate cache key
     */
    private static function getCacheKey($key, $entityType, $entityId)
    {
        return "config:{$entityType}:{$entityId}:{$key}";
    }

    /**
     * Clear all configuration cache
     */
    public static function clearCache()
    {
        Cache::flush(); // For simplicity, could be more targeted
    }

    /**
     * Get configuration categories
     */
    public static function getCategories()
    {
        return [
            'general' => 'Umum',
            'academic' => 'Akademik',
            'financial' => 'Keuangan',
            'system' => 'Sistem',
            'notification' => 'Notifikasi',
            'security' => 'Keamanan',
            'integration' => 'Integrasi'
        ];
    }

    /**
     * Get entity types
     */
    public static function getEntityTypes()
    {
        return [
            'global' => 'Global',
            'yayasan' => 'Yayasan',
            'lembaga' => 'Lembaga',
            'jenjang' => 'Jenjang',
            'user' => 'User'
        ];
    }
}
