<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

/**
 * App\Models\WorkflowInstance
 *
 * @property-read Model|\Eloquent $entity
 * @property-read mixed $execution_duration
 * @property-read mixed $status_color
 * @property-read \App\Models\User|null $triggerUser
 * @property-read \App\Models\Workflow|null $workflow
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance completed()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance failed()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance needsRetry()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance query()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance running()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance status($status)
 * @mixin \Eloquent
 */
class WorkflowInstance extends Model
{
    protected $fillable = [
        'workflow_id',
        'instance_id',
        'entity_type',
        'entity_id',
        'status',
        'current_step',
        'total_steps',
        'progress_percentage',
        'trigger_type',
        'triggered_by',
        'trigger_data',
        'context_data',
        'step_results',
        'error_message',
        'error_details',
        'started_at',
        'completed_at',
        'execution_time_ms',
        'retry_count',
        'max_retries',
        'next_retry_at',
    ];

    protected $casts = [
        'trigger_data' => 'array',
        'context_data' => 'array',
        'step_results' => 'array',
        'error_details' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'next_retry_at' => 'datetime',
        'progress_percentage' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($instance) {
            if (!$instance->instance_id) {
                $instance->instance_id = Str::uuid();
            }
        });
    }

    /**
     * Get the workflow this instance belongs to
     */
    public function workflow(): BelongsTo
    {
        return $this->belongsTo(Workflow::class);
    }

    /**
     * Get the user who triggered this instance
     */
    public function triggerUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'triggered_by');
    }

    /**
     * Get the entity this workflow is operating on
     */
    public function entity(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope for instances by status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for running instances
     */
    public function scopeRunning($query)
    {
        return $query->whereIn('status', ['pending', 'running']);
    }

    /**
     * Scope for completed instances
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for failed instances
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Scope for instances that need retry
     */
    public function scopeNeedsRetry($query)
    {
        return $query->where('status', 'failed')
            ->where('retry_count', '<', 'max_retries')
            ->where(function($q) {
                $q->whereNull('next_retry_at')
                  ->orWhere('next_retry_at', '<=', now());
            });
    }

    /**
     * Start the workflow instance
     */
    public function start($contextData = [])
    {
        $this->update([
            'status' => 'running',
            'started_at' => now(),
            'context_data' => array_merge($this->context_data ?? [], $contextData),
            'current_step' => 0,
            'total_steps' => count($this->workflow->actions),
        ]);

        return $this;
    }

    /**
     * Complete the workflow instance
     */
    public function complete()
    {
        $executionTime = $this->started_at ? now()->diffInMilliseconds($this->started_at) : 0;
        
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'execution_time_ms' => $executionTime,
            'progress_percentage' => 100,
        ]);

        // Update workflow statistics
        $this->workflow->incrementExecutionCount(true);

        return $this;
    }

    /**
     * Fail the workflow instance
     */
    public function fail($errorMessage, $errorDetails = [])
    {
        $executionTime = $this->started_at ? now()->diffInMilliseconds($this->started_at) : 0;
        
        $this->update([
            'status' => 'failed',
            'completed_at' => now(),
            'execution_time_ms' => $executionTime,
            'error_message' => $errorMessage,
            'error_details' => $errorDetails,
        ]);

        // Update workflow statistics
        $this->workflow->incrementExecutionCount(false);

        return $this;
    }

    /**
     * Cancel the workflow instance
     */
    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'completed_at' => now(),
            'error_message' => $reason,
        ]);

        return $this;
    }

    /**
     * Update progress
     */
    public function updateProgress($step, $stepResult = null)
    {
        $progress = $this->total_steps > 0 ? ($step / $this->total_steps) * 100 : 0;
        
        $stepResults = $this->step_results ?? [];
        if ($stepResult !== null) {
            $stepResults[$step] = $stepResult;
        }

        $this->update([
            'current_step' => $step,
            'progress_percentage' => $progress,
            'step_results' => $stepResults,
        ]);

        return $this;
    }

    /**
     * Schedule retry
     */
    public function scheduleRetry($delay = null)
    {
        $delay = $delay ?? (60 * ($this->retry_count + 1)); // Exponential backoff
        
        $this->update([
            'status' => 'pending',
            'retry_count' => $this->retry_count + 1,
            'next_retry_at' => now()->addSeconds($delay),
            'error_message' => null,
            'error_details' => null,
        ]);

        return $this;
    }

    /**
     * Check if instance can be retried
     */
    public function canRetry()
    {
        return $this->status === 'failed' 
            && $this->retry_count < $this->max_retries
            && ($this->next_retry_at === null || $this->next_retry_at <= now());
    }

    /**
     * Get execution duration in human readable format
     */
    public function getExecutionDurationAttribute()
    {
        if (!$this->execution_time_ms) {
            return null;
        }

        $seconds = $this->execution_time_ms / 1000;
        
        if ($seconds < 60) {
            return round($seconds, 2) . 's';
        } else {
            $minutes = floor($seconds / 60);
            $seconds = $seconds % 60;
            return $minutes . 'm ' . round($seconds, 2) . 's';
        }
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'running' => 'info',
            'completed' => 'success',
            'failed' => 'danger',
            'cancelled' => 'secondary',
            'timeout' => 'dark',
            default => 'secondary'
        };
    }

    /**
     * Create workflow instance for entity
     */
    public static function createFor($workflow, $entity, $triggerType = 'event', $triggerData = [], $triggeredBy = null)
    {
        return static::create([
            'workflow_id' => $workflow->id,
            'entity_type' => get_class($entity),
            'entity_id' => $entity->id,
            'trigger_type' => $triggerType,
            'trigger_data' => $triggerData,
            'triggered_by' => $triggeredBy,
            'total_steps' => count($workflow->actions),
            'max_retries' => 3,
        ]);
    }
}
