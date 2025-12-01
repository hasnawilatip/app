<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * App\Models\Notification
 *
 * @property-read Model|\Eloquent $entity
 * @property-read mixed $is_expired
 * @property-read mixed $is_read
 * @property-read mixed $priority_color
 * @property-read mixed $time_ago
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Notification active()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification priority($priority)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification query()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification read()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification readyToSend()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification type($type)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification unread()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification urgent()
 * @mixin \Eloquent
 */
class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'role',
        'target_criteria',
        'type',
        'title',
        'message',
        'action_text',
        'action_url',
        'icon',
        'color',
        'entity_type',
        'entity_id',
        'data',
        'metadata',
        'priority',
        'is_urgent',
        'requires_action',
        'channels',
        'channel_status',
        'read_at',
        'action_taken_at',
        'expires_at',
        'is_archived',
        'scheduled_for',
        'sent_at',
        'view_count',
        'last_viewed_at',
    ];

    protected $casts = [
        'target_criteria' => 'array',
        'data' => 'array',
        'metadata' => 'array',
        'channels' => 'array',
        'channel_status' => 'array',
        'is_urgent' => 'boolean',
        'requires_action' => 'boolean',
        'is_archived' => 'boolean',
        'read_at' => 'datetime',
        'action_taken_at' => 'datetime',
        'expires_at' => 'datetime',
        'scheduled_for' => 'datetime',
        'sent_at' => 'datetime',
        'last_viewed_at' => 'datetime',
    ];

    /**
     * Get the user this notification belongs to
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related entity
     */
    public function entity(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope for unread notifications
     */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    /**
     * Scope for read notifications
     */
    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }

    /**
     * Scope for urgent notifications
     */
    public function scopeUrgent($query)
    {
        return $query->where('is_urgent', true);
    }

    /**
     * Scope for notifications by priority
     */
    public function scopePriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope for notifications by type
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for active notifications (not expired and not archived)
     */
    public function scopeActive($query)
    {
        return $query->where('is_archived', false)
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Scope for scheduled notifications ready to send
     */
    public function scopeReadyToSend($query)
    {
        return $query->whereNull('sent_at')
            ->where(function($q) {
                $q->whereNull('scheduled_for')
                  ->orWhere('scheduled_for', '<=', now());
            });
    }

    /**
     * Mark notification as read
     */
    public function markAsRead()
    {
        if (!$this->read_at) {
            $this->update([
                'read_at' => now(),
                'view_count' => $this->view_count + 1,
                'last_viewed_at' => now(),
            ]);
        }

        return $this;
    }

    /**
     * Mark notification as unread
     */
    public function markAsUnread()
    {
        $this->update(['read_at' => null]);
        return $this;
    }

    /**
     * Mark action as taken
     */
    public function markActionTaken()
    {
        $this->update(['action_taken_at' => now()]);
        return $this;
    }

    /**
     * Archive notification
     */
    public function archive()
    {
        $this->update(['is_archived' => true]);
        return $this;
    }

    /**
     * Mark as sent
     */
    public function markAsSent()
    {
        $this->update(['sent_at' => now()]);
        return $this;
    }

    /**
     * Update channel status
     */
    public function updateChannelStatus($channel, $status, $details = null)
    {
        $channelStatus = $this->channel_status ?? [];
        $channelStatus[$channel] = [
            'status' => $status,
            'timestamp' => now()->toISOString(),
            'details' => $details,
        ];

        $this->update(['channel_status' => $channelStatus]);
        return $this;
    }

    /**
     * Check if notification is read
     */
    public function getIsReadAttribute()
    {
        return !is_null($this->read_at);
    }

    /**
     * Check if notification is expired
     */
    public function getIsExpiredAttribute()
    {
        return $this->expires_at && $this->expires_at <= now();
    }

    /**
     * Get priority color
     */
    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'low' => 'secondary',
            'normal' => 'info',
            'high' => 'warning',
            'urgent' => 'danger',
            default => 'info'
        };
    }

    /**
     * Get time ago
     */
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Create notification for user
     */
    public static function createForUser($userId, $type, $title, $message, $options = [])
    {
        return static::create(array_merge([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'priority' => 'normal',
            'color' => 'info',
        ], $options));
    }

    /**
     * Create notification for role
     */
    public static function createForRole($role, $type, $title, $message, $options = [])
    {
        return static::create(array_merge([
            'role' => $role,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'priority' => 'normal',
            'color' => 'info',
        ], $options));
    }

    /**
     * Create urgent notification
     */
    public static function createUrgent($userId, $type, $title, $message, $options = [])
    {
        return static::createForUser($userId, $type, $title, $message, array_merge([
            'priority' => 'urgent',
            'is_urgent' => true,
            'color' => 'danger',
        ], $options));
    }

    /**
     * Broadcast notification to multiple users
     */
    public static function broadcast($userIds, $type, $title, $message, $options = [])
    {
        $notifications = [];
        
        foreach ($userIds as $userId) {
            $notifications[] = static::createForUser($userId, $type, $title, $message, $options);
        }

        return $notifications;
    }

    /**
     * Clean up old notifications
     */
    public static function cleanup($daysOld = 30)
    {
        return static::where('created_at', '<', now()->subDays($daysOld))
            ->where('is_archived', true)
            ->delete();
    }

    /**
     * Auto-expire old notifications
     */
    public static function autoExpire()
    {
        return static::where('expires_at', '<=', now())
            ->where('is_archived', false)
            ->update(['is_archived' => true]);
    }
}
