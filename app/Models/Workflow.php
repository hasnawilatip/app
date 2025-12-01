<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * App\Models\Workflow
 *
 * @property-read \App\Models\User|null $creator
 * @property-read mixed $failure_rate
 * @property-read mixed $success_rate
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkflowInstance> $instances
 * @property-read int|null $instances_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkflowInstance> $recentInstances
 * @property-read int|null $recent_instances_count
 * @property-read \App\Models\User|null $updater
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow active()
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow category($category)
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow forEntity($entityType)
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow manuallyTriggerable()
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow query()
 * @mixin \Eloquent
 */
class Workflow extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'entity_type',
        'triggers',
        'conditions',
        'actions',
        'priority',
        'is_active',
        'is_system',
        'allow_manual_trigger',
        'max_executions_per_hour',
        'timeout_seconds',
        'continue_on_failure',
        'version',
        'created_by',
        'updated_by',
        'last_executed_at',
        'total_executions',
        'successful_executions',
        'failed_executions',
    ];

    protected $casts = [
        'triggers' => 'array',
        'conditions' => 'array',
        'actions' => 'array',
        'is_active' => 'boolean',
        'is_system' => 'boolean',
        'allow_manual_trigger' => 'boolean',
        'continue_on_failure' => 'boolean',
        'last_executed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($workflow) {
            if (!$workflow->slug) {
                $workflow->slug = Str::slug($workflow->name);
            }
        });
    }

    /**
     * Get the user who created this workflow
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this workflow
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get all instances of this workflow
     */
    public function instances(): HasMany
    {
        return $this->hasMany(WorkflowInstance::class);
    }

    /**
     * Get recent instances
     */
    public function recentInstances(): HasMany
    {
        return $this->instances()->orderBy('created_at', 'desc')->limit(10);
    }

    /**
     * Scope for active workflows
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for workflows by category
     */
    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope for workflows by entity type
     */
    public function scopeForEntity($query, $entityType)
    {
        return $query->where('entity_type', $entityType);
    }

    /**
     * Scope for manually triggerable workflows
     */
    public function scopeManuallyTriggerable($query)
    {
        return $query->where('allow_manual_trigger', true);
    }

    /**
     * Check if workflow can be triggered for given event
     */
    public function canTriggerForEvent($eventType, $eventData = [])
    {
        if (!$this->is_active) {
            return false;
        }

        // Check if this event type is in our triggers
        if (!in_array($eventType, $this->triggers)) {
            return false;
        }

        // Check rate limiting
        if ($this->max_executions_per_hour) {
            $recentExecutions = $this->instances()
                ->where('created_at', '>=', now()->subHour())
                ->count();
                
            if ($recentExecutions >= $this->max_executions_per_hour) {
                return false;
            }
        }

        // Check conditions if any
        if ($this->conditions) {
            return $this->evaluateConditions($eventData);
        }

        return true;
    }

    /**
     * Evaluate workflow conditions
     */
    protected function evaluateConditions($data)
    {
        foreach ($this->conditions as $condition) {
            if (!$this->evaluateCondition($condition, $data)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Evaluate a single condition
     */
    protected function evaluateCondition($condition, $data)
    {
        $field = $condition['field'] ?? null;
        $operator = $condition['operator'] ?? '=';
        $value = $condition['value'] ?? null;

        if (!$field || !isset($data[$field])) {
            return false;
        }

        $fieldValue = $data[$field];

        switch ($operator) {
            case '=':
            case '==':
                return $fieldValue == $value;
            case '!=':
                return $fieldValue != $value;
            case '>':
                return $fieldValue > $value;
            case '<':
                return $fieldValue < $value;
            case '>=':
                return $fieldValue >= $value;
            case '<=':
                return $fieldValue <= $value;
            case 'in':
                return in_array($fieldValue, (array) $value);
            case 'not_in':
                return !in_array($fieldValue, (array) $value);
            case 'contains':
                return str_contains($fieldValue, $value);
            case 'starts_with':
                return str_starts_with($fieldValue, $value);
            case 'ends_with':
                return str_ends_with($fieldValue, $value);
            default:
                return false;
        }
    }

    /**
     * Get success rate percentage
     */
    public function getSuccessRateAttribute()
    {
        if ($this->total_executions == 0) {
            return 0;
        }
        
        return round(($this->successful_executions / $this->total_executions) * 100, 2);
    }

    /**
     * Get failure rate percentage
     */
    public function getFailureRateAttribute()
    {
        if ($this->total_executions == 0) {
            return 0;
        }
        
        return round(($this->failed_executions / $this->total_executions) * 100, 2);
    }

    /**
     * Increment execution counters
     */
    public function incrementExecutionCount($success = true)
    {
        $this->increment('total_executions');
        
        if ($success) {
            $this->increment('successful_executions');
        } else {
            $this->increment('failed_executions');
        }

        $this->update(['last_executed_at' => now()]);
    }

    /**
     * Get default workflows for entity type
     */
    public static function getDefaultWorkflowsFor($entityType)
    {
        return static::active()
            ->forEntity($entityType)
            ->where('is_system', true)
            ->orderBy('priority', 'desc')
            ->get();
    }

    /**
     * Create a default set of workflows
     */
    public static function createDefaultWorkflows()
    {
        $workflows = [
            [
                'name' => 'Payment Reminder Automation',
                'category' => 'financial',
                'entity_type' => 'tagihan',
                'triggers' => ['tagihan.created', 'tagihan.due_soon'],
                'conditions' => [
                    ['field' => 'status', 'operator' => '=', 'value' => 'unpaid']
                ],
                'actions' => [
                    ['type' => 'send_notification', 'config' => ['type' => 'payment_reminder']],
                    ['type' => 'send_email', 'template' => 'payment_reminder'],
                    ['type' => 'log_event', 'message' => 'Payment reminder sent']
                ],
                'is_system' => true,
                'is_active' => true,
                'priority' => 10,
            ],
            [
                'name' => 'Student Absence Alert',
                'category' => 'academic',
                'entity_type' => 'absensi',
                'triggers' => ['absensi.absent'],
                'conditions' => [
                    ['field' => 'status', 'operator' => '=', 'value' => 'alpha']
                ],
                'actions' => [
                    ['type' => 'send_notification', 'config' => ['type' => 'student_absence']],
                    ['type' => 'notify_parent', 'method' => 'whatsapp'],
                    ['type' => 'log_event', 'message' => 'Parent notified of student absence']
                ],
                'is_system' => true,
                'is_active' => true,
                'priority' => 20,
            ],
            [
                'name' => 'New Student Registration Workflow',
                'category' => 'administrative',
                'entity_type' => 'siswa',
                'triggers' => ['siswa.created'],
                'actions' => [
                    ['type' => 'create_user_account'],
                    ['type' => 'send_welcome_email'],
                    ['type' => 'assign_to_class'],
                    ['type' => 'generate_tagihan'],
                    ['type' => 'notify_admins', 'message' => 'New student registered']
                ],
                'is_system' => true,
                'is_active' => true,
                'priority' => 30,
            ]
        ];

        foreach ($workflows as $workflowData) {
            static::create($workflowData);
        }
    }
}
