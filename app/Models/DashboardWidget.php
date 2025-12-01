<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\DashboardWidget
 *
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget active()
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget byRole($role)
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget byUser($userId)
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget dashboardType($type)
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget query()
 * @mixin \Eloquent
 */
class DashboardWidget extends Model
{
    protected $fillable = [
        'widget_type',
        'title',
        'description',
        'config',
        'data_source',
        'display_options',
        'dashboard_type',
        'position_x',
        'position_y',
        'width',
        'height',
        'order_index',
        'user_id',
        'role',
        'permissions',
        'is_active',
        'is_default',
        'is_customizable',
        'cache_duration',
        'cache_expires_at',
        'cached_data',
    ];

    protected $casts = [
        'config' => 'array',
        'data_source' => 'array',
        'display_options' => 'array',
        'permissions' => 'array',
        'cache_expires_at' => 'datetime',
        'cached_data' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'is_customizable' => 'boolean',
    ];

    /**
     * Get the user that owns the widget
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to filter active widgets
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter widgets by dashboard type
     */
    public function scopeDashboardType($query, $type)
    {
        return $query->where('dashboard_type', $type);
    }

    /**
     * Scope to filter widgets by user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to filter widgets by role
     */
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Get default widgets
     */
    public static function getDefaultWidgets($dashboardType = 'main')
    {
        return static::where('is_default', true)
            ->where('dashboard_type', $dashboardType)
            ->active()
            ->orderBy('order_index')
            ->get();
    }

    /**
     * Get widgets for a user
     */
    public static function getUserWidgets($userId, $dashboardType = 'main')
    {
        return static::where('user_id', $userId)
            ->where('dashboard_type', $dashboardType)
            ->active()
            ->orderBy('order_index')
            ->get();
    }

    /**
     * Get widgets for a role
     */
    public static function getRoleWidgets($role, $dashboardType = 'main')
    {
        return static::where('role', $role)
            ->where('dashboard_type', $dashboardType)
            ->active()
            ->orderBy('order_index')
            ->get();
    }

    /**
     * Get all widgets for dashboard
     */
    public static function getAllForDashboard($dashboardType = 'main')
    {
        return static::where('dashboard_type', $dashboardType)
            ->active()
            ->orderBy('order_index')
            ->get();
    }
}
