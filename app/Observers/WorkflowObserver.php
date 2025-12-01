<?php

namespace App\Observers;

use App\Services\WorkflowEngine;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class WorkflowObserver
{
    protected $workflowEngine;

    public function __construct(WorkflowEngine $workflowEngine)
    {
        $this->workflowEngine = $workflowEngine;
    }

    /**
     * Handle the model "created" event.
     */
    public function created(Model $model): void
    {
        $this->triggerWorkflows('created', $model);
    }

    /**
     * Handle the model "updated" event.
     */
    public function updated(Model $model): void
    {
        $this->triggerWorkflows('updated', $model, [
            'changes' => $model->getChanges(),
            'original' => $model->getOriginal()
        ]);
    }

    /**
     * Handle the model "deleted" event.
     */
    public function deleted(Model $model): void
    {
        $this->triggerWorkflows('deleted', $model);
    }

    /**
     * Handle the model "restored" event.
     */
    public function restored(Model $model): void
    {
        $this->triggerWorkflows('restored', $model);
    }

    /**
     * Trigger workflows for the given event
     */
    protected function triggerWorkflows(string $eventType, Model $model, array $eventData = []): void
    {
        try {
            $this->workflowEngine->trigger($eventType, $model, $eventData);
        } catch (\Exception $e) {
            Log::error('Failed to trigger workflows for ' . $eventType, [
                'model' => get_class($model),
                'model_id' => $model->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
