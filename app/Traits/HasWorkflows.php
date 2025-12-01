<?php

namespace App\Traits;

use App\Services\WorkflowEngine;
use Illuminate\Support\Facades\App;

trait HasWorkflows
{
    /**
     * Boot the HasWorkflows trait for a model.
     */
    public static function bootHasWorkflows()
    {
        // Register model events that should trigger workflows
        static::created(function ($model) {
            $model->triggerWorkflows('created');
        });

        static::updated(function ($model) {
            $model->triggerWorkflows('updated', [
                'changes' => $model->getChanges(),
                'original' => $model->getOriginal()
            ]);
        });

        static::deleted(function ($model) {
            $model->triggerWorkflows('deleted');
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function ($model) {
                $model->triggerWorkflows('restored');
            });
        }
    }

    /**
     * Trigger workflows for this model instance
     */
    public function triggerWorkflows(string $eventType, array $eventData = []): void
    {
        try {
            $workflowEngine = App::make(WorkflowEngine::class);
            $workflowEngine->trigger($eventType, $this, $eventData);
        } catch (\Exception $e) {
            logger()->error('Failed to trigger workflows', [
                'model' => get_class($this),
                'model_id' => $this->id,
                'event_type' => $eventType,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Manually trigger a specific workflow event
     */
    public function triggerWorkflowEvent(string $eventName, array $data = []): void
    {
        $this->triggerWorkflows($eventName, $data);
    }

    /**
     * Get workflows that can be triggered for this model
     */
    public function getAvailableWorkflows()
    {
        return \App\Models\Workflow::active()
            ->forEntity(get_class($this))
            ->get();
    }

    /**
     * Get workflow instances for this model
     */
    public function workflowInstances()
    {
        return $this->morphMany(\App\Models\WorkflowInstance::class, 'entity');
    }

    /**
     * Get recent workflow executions
     */
    public function recentWorkflowExecutions($limit = 10)
    {
        return $this->workflowInstances()
            ->with('workflow')
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Check if this model has any running workflows
     */
    public function hasRunningWorkflows(): bool
    {
        return $this->workflowInstances()
            ->whereIn('status', ['pending', 'running'])
            ->exists();
    }

    /**
     * Get workflow execution statistics for this model
     */
    public function getWorkflowStats(): array
    {
        $instances = $this->workflowInstances();

        return [
            'total_executions' => $instances->count(),
            'successful_executions' => $instances->where('status', 'completed')->count(),
            'failed_executions' => $instances->where('status', 'failed')->count(),
            'running_executions' => $instances->whereIn('status', ['pending', 'running'])->count(),
            'last_execution' => $instances->latest()->first()?->created_at,
        ];
    }
}
