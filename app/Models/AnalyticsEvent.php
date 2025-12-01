<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;
use Jenssegers\Agent\Agent;

/**
 * App\Models\AnalyticsEvent
 *
 * @property-read Model|\Eloquent $entity
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent byEntity($entityType, $entityId = null)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent byUser($userId)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent category($category)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent dateRange($startDate, $endDate)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent eventName($name)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent failed()
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent query()
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent recent($minutes = 60)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent successful()
 * @mixin \Eloquent
 */
class AnalyticsEvent extends Model
{
    protected $fillable = [
        'event_name',
        'event_category',
        'event_action',
        'event_description',
        'entity_type',
        'entity_id',
        'user_id',
        'session_id',
        'user_agent',
        'ip_address',
        'properties',
        'metadata',
        'duration_ms',
        'status',
        'page_url',
        'referrer_url',
        'browser',
        'platform',
        'device_type',
        'occurred_at',
    ];

    protected $casts = [
        'properties' => 'array',
        'metadata' => 'array',
        'occurred_at' => 'datetime',
        'duration_ms' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            // Auto-fill user information
            if (Auth::check() && !$event->user_id) {
                $event->user_id = Auth::id();
            }

            // Auto-fill session information
            if (!$event->session_id) {
                $event->session_id = session()->getId();
            }

            // Auto-fill request information
            if (request()) {
                if (!$event->ip_address) {
                    $event->ip_address = request()->ip();
                }

                if (!$event->user_agent) {
                    $event->user_agent = request()->userAgent();
                }

                if (!$event->page_url) {
                    $event->page_url = request()->fullUrl();
                }

                if (!$event->referrer_url) {
                    $event->referrer_url = request()->header('referer');
                }
            }

            // Set occurred_at if not provided
            if (!$event->occurred_at) {
                $event->occurred_at = now();
            }
        });
    }

    /**
     * Get the user that owns the event
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the owning entity
     */
    public function entity(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope to filter events by date range
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('occurred_at', [$startDate, $endDate]);
    }

    /**
     * Scope to filter events by category
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('event_category', $category);
    }

    /**
     * Scope to filter events by name
     */
    public function scopeEventName($query, $name)
    {
        return $query->where('event_name', $name);
    }

    /**
     * Scope to filter events by user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to filter events by entity
     */
    public function scopeByEntity($query, $entityType, $entityId = null)
    {
        $query = $query->where('entity_type', $entityType);
        
        if ($entityId !== null) {
            $query = $query->where('entity_id', $entityId);
        }
        
        return $query;
    }

    /**
     * Scope to get recent events
     */
    public function scopeRecent($query, $minutes = 60)
    {
        return $query->where('occurred_at', '>=', now()->subMinutes($minutes));
    }

    /**
     * Scope to get successful events
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    /**
     * Scope to get failed events
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'error');
    }

    /**
     * Get events grouped by hour
     */
    public static function getHourlyStats($startDate, $endDate, $eventName = null)
    {
        $query = static::selectRaw('
            DATE_FORMAT(occurred_at, "%Y-%m-%d %H:00:00") as hour,
            COUNT(*) as count,
            AVG(duration_ms) as avg_duration
        ')
        ->whereBetween('occurred_at', [$startDate, $endDate])
        ->groupBy('hour')
        ->orderBy('hour');

        if ($eventName) {
            $query->where('event_name', $eventName);
        }

        return $query->get();
    }

    /**
     * Get events grouped by day
     */
    public static function getDailyStats($startDate, $endDate, $eventName = null)
    {
        $query = static::selectRaw('
            DATE(occurred_at) as date,
            COUNT(*) as count,
            COUNT(DISTINCT user_id) as unique_users,
            AVG(duration_ms) as avg_duration
        ')
        ->whereBetween('occurred_at', [$startDate, $endDate])
        ->groupBy('date')
        ->orderBy('date');

        if ($eventName) {
            $query->where('event_name', $eventName);
        }

        return $query->get();
    }

    /**
     * Get top events by frequency
     */
    public static function getTopEvents($startDate, $endDate, $limit = 10)
    {
        return static::selectRaw('
            event_name,
            event_category,
            COUNT(*) as count,
            COUNT(DISTINCT user_id) as unique_users
        ')
        ->whereBetween('occurred_at', [$startDate, $endDate])
        ->groupBy('event_name', 'event_category')
        ->orderByDesc('count')
        ->limit($limit)
        ->get();
    }

    /**
     * Track an event
     */
    public static function track($eventName, $eventCategory, $properties = [], $options = [])
    {
        return static::create(array_merge([
            'event_name' => $eventName,
            'event_category' => $eventCategory,
            'properties' => $properties,
        ], $options));
    }

    /**
     * Track performance event
     */
    public static function trackPerformance($eventName, $duration, $properties = [], $options = [])
    {
        return static::create(array_merge([
            'event_name' => $eventName,
            'event_category' => 'performance',
            'duration_ms' => $duration,
            'properties' => $properties,
        ], $options));
    }

    /**
     * Track error event
     */
    public static function trackError($eventName, $error, $properties = [], $options = [])
    {
        return static::create(array_merge([
            'event_name' => $eventName,
            'event_category' => 'error',
            'status' => 'error',
            'event_description' => is_string($error) ? $error : $error->getMessage(),
            'properties' => array_merge($properties, [
                'error_type' => is_object($error) ? get_class($error) : 'string',
                'error_code' => is_object($error) && method_exists($error, 'getCode') ? $error->getCode() : null,
            ]),
        ], $options));
    }
}
