<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\ErrorLog
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $lembaga_id
 * @property string $level
 * @property string $message
 * @property array|null $context
 * @property string|null $file
 * @property int|null $line
 * @property string|null $trace
 * @property string|null $url
 * @property string|null $method
 * @property string|null $ip
 * @property string|null $user_agent
 * @property bool $is_resolved
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $summary
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog critical()
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog query()
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog recent($days = 7)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereContext($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereIsResolved($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereLine($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereTrace($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereUserId($value)
 * @mixin \Eloquent
 */
class ErrorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lembaga_id',
        'level',
        'message',
        'context',
        'file',
        'line',
        'trace',
        'url',
        'method',
        'ip',
        'user_agent',
        'is_resolved',
    ];

    protected $casts = [
        'context' => 'array',
        'is_resolved' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that triggered this error
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the lembaga associated with this error
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Scope for recent errors
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Scope for critical errors
     */
    public function scopeCritical($query)
    {
        return $query->whereIn('level', [
            'critical',
            'error',
            'emergency',
            'alert',
        ]);
    }

    /**
     * Get formatted error summary
     */
    public function getSummaryAttribute(): string
    {
        $level = ucfirst($this->level);
        $file = basename($this->file);
        return "{$level} in {$file}:{$this->line}";
    }
}
