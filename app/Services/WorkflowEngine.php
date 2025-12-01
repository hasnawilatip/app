<?php

namespace App\Services;

use App\Models\Workflow;
use App\Models\WorkflowInstance;
use App\Models\AnalyticsEvent;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class WorkflowEngine
{
    /**
     * Trigger workflows for a given event
     */
    public function trigger($eventType, $entity, $eventData = [])
    {
        // Find workflows that can be triggered by this event
        $workflows = Workflow::active()
            ->forEntity(get_class($entity))
            ->get()
            ->filter(function ($workflow) use ($eventType, $eventData) {
                return $workflow->canTriggerForEvent($eventType, $eventData);
            });

        $instances = [];

        foreach ($workflows as $workflow) {
            try {
                $instance = $this->executeWorkflow($workflow, $entity, $eventType, $eventData);
                $instances[] = $instance;
            } catch (\Exception $e) {
                Log::error('Workflow execution failed', [
                    'workflow_id' => $workflow->id,
                    'entity_type' => get_class($entity),
                    'entity_id' => $entity->id,
                    'error' => $e->getMessage(),
                ]);

                // Track the error
                AnalyticsEvent::trackError('workflow_execution_failed', $e, [
                    'workflow_id' => $workflow->id,
                    'entity_type' => get_class($entity),
                    'entity_id' => $entity->id,
                ]);
            }
        }

        return $instances;
    }

    /**
     * Execute a single workflow
     */
    public function executeWorkflow($workflow, $entity, $triggerType = 'event', $triggerData = [])
    {
        // Create workflow instance
        $instance = WorkflowInstance::createFor($workflow, $entity, $triggerType, $triggerData);

        // Start execution
        $instance->start([
            'entity' => $entity->toArray(),
            'trigger_data' => $triggerData,
        ]);

        try {
            // Execute each action in the workflow
            foreach ($workflow->actions as $index => $action) {
                $stepResult = $this->executeAction($action, $entity, $instance);
                $instance->updateProgress($index + 1, $stepResult);

                // Check for failures
                if (isset($stepResult['status']) && $stepResult['status'] === 'failed') {
                    if (!$workflow->continue_on_failure) {
                        throw new \Exception($stepResult['error'] ?? 'Action failed');
                    }
                }
            }

            // Mark as completed
            $instance->complete();
            
            // Track successful execution
            AnalyticsEvent::track('workflow_completed', 'workflow', [
                'workflow_id' => $workflow->id,
                'instance_id' => $instance->instance_id,
                'execution_time_ms' => $instance->execution_time_ms,
            ]);

        } catch (\Exception $e) {
            // Mark as failed
            $instance->fail($e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            // Schedule retry if applicable
            if ($instance->canRetry()) {
                $instance->scheduleRetry();
            }

            throw $e;
        }

        return $instance;
    }

    /**
     * Execute a single workflow action
     */
    protected function executeAction($action, $entity, $instance)
    {
        $actionType = $action['type'] ?? null;

        if (!$actionType) {
            return ['status' => 'failed', 'error' => 'No action type specified'];
        }

        try {
            switch ($actionType) {
                case 'send_notification':
                    return $this->sendNotification($action, $entity, $instance);
                
                case 'send_email':
                    return $this->sendEmail($action, $entity, $instance);
                
                case 'send_sms':
                    return $this->sendSms($action, $entity, $instance);
                
                case 'log_event':
                    return $this->logEvent($action, $entity, $instance);
                
                case 'update_entity':
                    return $this->updateEntity($action, $entity, $instance);
                
                case 'create_record':
                    return $this->createRecord($action, $entity, $instance);
                
                case 'delay':
                    return $this->delay($action);
                
                case 'conditional':
                    return $this->conditional($action, $entity, $instance);
                
                default:
                    return ['status' => 'failed', 'error' => "Unknown action type: {$actionType}"];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'failed',
                'error' => $e->getMessage(),
                'exception' => get_class($e),
            ];
        }
    }

    /**
     * Send notification action
     */
    protected function sendNotification($action, $entity, $instance)
    {
        $config = $action['config'] ?? [];
        $type = $config['type'] ?? 'general';
        $title = $config['title'] ?? 'Notification';
        $message = $config['message'] ?? 'You have a new notification';

        // Replace placeholders in title and message
        $title = $this->replacePlaceholders($title, $entity, $instance);
        $message = $this->replacePlaceholders($message, $entity, $instance);

        // Determine recipients
        $recipients = $this->getRecipients($config, $entity);

        $notifications = [];
        foreach ($recipients as $userId) {
            $notification = Notification::createForUser($userId, $type, $title, $message, [
                'entity_type' => get_class($entity),
                'entity_id' => $entity->id,
                'priority' => $config['priority'] ?? 'normal',
                'color' => $config['color'] ?? 'info',
                'action_url' => $config['action_url'] ?? null,
            ]);
            $notifications[] = $notification;
        }

        return [
            'status' => 'success',
            'notifications_sent' => count($notifications),
            'notification_ids' => collect($notifications)->pluck('id')->toArray(),
        ];
    }

    /**
     * Send email action
     */
    protected function sendEmail($action, $entity, $instance)
    {
        // Implementation for email sending
        // This would integrate with your email service
        
        return [
            'status' => 'success',
            'message' => 'Email action executed (placeholder)',
        ];
    }

    /**
     * Send SMS action
     */
    protected function sendSms($action, $entity, $instance)
    {
        // Implementation for SMS sending
        // This would integrate with your SMS service
        
        return [
            'status' => 'success',
            'message' => 'SMS action executed (placeholder)',
        ];
    }

    /**
     * Log event action
     */
    protected function logEvent($action, $entity, $instance)
    {
        $message = $action['message'] ?? 'Workflow event logged';
        $message = $this->replacePlaceholders($message, $entity, $instance);

        AnalyticsEvent::track('workflow_log', 'workflow', [
            'workflow_id' => $instance->workflow_id,
            'instance_id' => $instance->instance_id,
            'entity_type' => get_class($entity),
            'entity_id' => $entity->id,
            'message' => $message,
        ]);

        return [
            'status' => 'success',
            'message' => 'Event logged successfully',
        ];
    }

    /**
     * Update entity action
     */
    protected function updateEntity($action, $entity, $instance)
    {
        $updates = $action['updates'] ?? [];
        
        if (empty($updates)) {
            return ['status' => 'failed', 'error' => 'No updates specified'];
        }

        // Process updates with placeholder replacement
        $processedUpdates = [];
        foreach ($updates as $field => $value) {
            $processedUpdates[$field] = $this->replacePlaceholders($value, $entity, $instance);
        }

        $entity->update($processedUpdates);

        return [
            'status' => 'success',
            'updated_fields' => array_keys($processedUpdates),
        ];
    }

    /**
     * Create record action
     */
    protected function createRecord($action, $entity, $instance)
    {
        $modelClass = $action['model'] ?? null;
        $data = $action['data'] ?? [];

        if (!$modelClass || !class_exists($modelClass)) {
            return ['status' => 'failed', 'error' => 'Invalid model class'];
        }

        // Process data with placeholder replacement
        $processedData = [];
        foreach ($data as $field => $value) {
            $processedData[$field] = $this->replacePlaceholders($value, $entity, $instance);
        }

        $record = $modelClass::create($processedData);

        return [
            'status' => 'success',
            'record_id' => $record->id,
            'record_type' => $modelClass,
        ];
    }

    /**
     * Delay action
     */
    protected function delay($action)
    {
        $seconds = $action['seconds'] ?? 1;
        sleep($seconds);

        return [
            'status' => 'success',
            'delayed_seconds' => $seconds,
        ];
    }

    /**
     * Conditional action
     */
    protected function conditional($action, $entity, $instance)
    {
        $condition = $action['condition'] ?? [];
        $thenActions = $action['then'] ?? [];
        $elseActions = $action['else'] ?? [];

        $conditionMet = $this->evaluateCondition($condition, $entity->toArray());

        $actionsToExecute = $conditionMet ? $thenActions : $elseActions;
        $results = [];

        foreach ($actionsToExecute as $subAction) {
            $results[] = $this->executeAction($subAction, $entity, $instance);
        }

        return [
            'status' => 'success',
            'condition_met' => $conditionMet,
            'actions_executed' => count($results),
            'results' => $results,
        ];
    }

    /**
     * Replace placeholders in strings
     */
    protected function replacePlaceholders($text, $entity, $instance)
    {
        if (!is_string($text)) {
            return $text;
        }

        // Entity placeholders
        foreach ($entity->toArray() as $key => $value) {
            if (is_scalar($value)) {
                $text = str_replace("{{entity.{$key}}}", $value, $text);
            }
        }

        // Instance placeholders
        $text = str_replace('{{instance.id}}', $instance->instance_id, $text);
        $text = str_replace('{{workflow.name}}', $instance->workflow->name, $text);

        // System placeholders
        $text = str_replace('{{date}}', now()->format('Y-m-d'), $text);
        $text = str_replace('{{time}}', now()->format('H:i:s'), $text);
        $text = str_replace('{{datetime}}', now()->format('Y-m-d H:i:s'), $text);

        return $text;
    }

    /**
     * Get recipients for notification
     */
    protected function getRecipients($config, $entity)
    {
        $recipients = [];

        // Direct user IDs
        if (isset($config['user_ids'])) {
            $recipients = array_merge($recipients, $config['user_ids']);
        }

        // Entity-related users (e.g., parent of student)
        if (isset($config['entity_relations'])) {
            foreach ($config['entity_relations'] as $relation) {
                $relatedUsers = $entity->$relation;
                if ($relatedUsers) {
                    if (is_iterable($relatedUsers)) {
                        foreach ($relatedUsers as $user) {
                            $recipients[] = $user->id;
                        }
                    } else {
                        $recipients[] = $relatedUsers->id;
                    }
                }
            }
        }

        // Role-based recipients
        if (isset($config['roles'])) {
            $roleUsers = DB::table('users')
                ->whereIn('role', $config['roles'])
                ->pluck('id')
                ->toArray();
            $recipients = array_merge($recipients, $roleUsers);
        }

        return array_unique($recipients);
    }

    /**
     * Evaluate a condition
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

        return match($operator) {
            '=' => $fieldValue == $value,
            '!=' => $fieldValue != $value,
            '>' => $fieldValue > $value,
            '<' => $fieldValue < $value,
            '>=' => $fieldValue >= $value,
            '<=' => $fieldValue <= $value,
            'in' => in_array($fieldValue, (array) $value),
            'not_in' => !in_array($fieldValue, (array) $value),
            'contains' => str_contains($fieldValue, $value),
            default => false,
        };
    }

    /**
     * Process retry queue
     */
    public function processRetryQueue()
    {
        $retryInstances = WorkflowInstance::needsRetry()->get();

        foreach ($retryInstances as $instance) {
            try {
                $this->retryWorkflowInstance($instance);
            } catch (\Exception $e) {
                Log::error('Workflow retry failed', [
                    'instance_id' => $instance->instance_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $retryInstances->count();
    }

    /**
     * Retry a workflow instance
     */
    protected function retryWorkflowInstance($instance)
    {
        $workflow = $instance->workflow;
        $entity = $instance->entity;

        if (!$entity) {
            $instance->fail('Entity no longer exists');
            return;
        }

        // Reset instance status
        $instance->start($instance->context_data);

        // Continue from where it left off or restart
        $startStep = $instance->current_step;
        
        for ($i = $startStep; $i < count($workflow->actions); $i++) {
            $action = $workflow->actions[$i];
            $stepResult = $this->executeAction($action, $entity, $instance);
            $instance->updateProgress($i + 1, $stepResult);

            if (isset($stepResult['status']) && $stepResult['status'] === 'failed') {
                if (!$workflow->continue_on_failure) {
                    throw new \Exception($stepResult['error'] ?? 'Action failed');
                }
            }
        }

        $instance->complete();
    }

    /**
     * Test workflow execution with sample data
     */
    public function testWorkflow($workflow, $entityId, $dryRun = true)
    {
        try {
            // Find the entity based on workflow's entity type
            $entityClass = $workflow->entity_type;
            $entity = $entityClass::find($entityId);

            if (!$entity) {
                return [
                    'success' => false,
                    'error' => 'Entity not found',
                    'entity_type' => $entityClass,
                    'entity_id' => $entityId
                ];
            }

            // Check if workflow conditions are met
            $conditionResults = [];
            foreach ($workflow->conditions as $condition) {
                $result = $this->evaluateCondition($condition, $entity);
                $conditionResults[] = [
                    'condition' => $condition,
                    'result' => $result,
                    'passed' => $result
                ];
            }

            $allConditionsPassed = empty($workflow->conditions) || 
                                   count(array_filter($conditionResults, fn($c) => $c['passed'])) === count($conditionResults);

            // Test each action
            $actionResults = [];
            foreach ($workflow->actions as $index => $action) {
                try {
                    if ($dryRun) {
                        // Simulate action execution
                        $result = $this->simulateAction($action, $entity);
                    } else {
                        // Actually execute the action - create a temporary instance for testing
                        $tempInstance = new WorkflowInstance([
                            'workflow_id' => $workflow->id,
                            'entity_type' => get_class($entity),
                            'entity_id' => $entity->id,
                            'status' => 'running'
                        ]);
                        $result = $this->executeAction($action, $entity, $tempInstance);
                    }
                    
                    $actionResults[] = [
                        'step' => $index + 1,
                        'action' => $action,
                        'result' => $result,
                        'success' => $result['success'] ?? true
                    ];
                } catch (\Exception $e) {
                    $actionResults[] = [
                        'step' => $index + 1,
                        'action' => $action,
                        'result' => [
                            'success' => false,
                            'error' => $e->getMessage()
                        ],
                        'success' => false
                    ];
                }
            }

            $successfulActions = count(array_filter($actionResults, fn($a) => $a['success']));

            return [
                'success' => true,
                'workflow' => [
                    'id' => $workflow->id,
                    'name' => $workflow->name,
                    'entity_type' => $workflow->entity_type
                ],
                'entity' => [
                    'type' => get_class($entity),
                    'id' => $entity->id,
                    'data' => $entity->toArray()
                ],
                'test_results' => [
                    'dry_run' => $dryRun,
                    'conditions_passed' => $allConditionsPassed,
                    'total_conditions' => count($workflow->conditions),
                    'passed_conditions' => count(array_filter($conditionResults, fn($c) => $c['passed'])),
                    'total_actions' => count($workflow->actions),
                    'successful_actions' => $successfulActions,
                    'overall_success' => $allConditionsPassed && $successfulActions === count($workflow->actions)
                ],
                'condition_details' => $conditionResults,
                'action_details' => $actionResults,
                'execution_time' => now()->toISOString()
            ];

        } catch (\Exception $e) {
            Log::error('Workflow test failed', [
                'workflow_id' => $workflow->id,
                'entity_id' => $entityId,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'workflow_id' => $workflow->id,
                'entity_id' => $entityId
            ];
        }
    }

    /**
     * Simulate action execution for testing purposes
     */
    protected function simulateAction($action, $entity)
    {
        $type = $action['type'];
        $config = $action['config'];

        switch ($type) {
            case 'send_notification':
                return [
                    'success' => true,
                    'simulated' => true,
                    'action' => 'send_notification',
                    'message' => 'Would send notification: ' . ($config['message'] ?? 'No message'),
                    'users' => $config['users'] ?? 'No users specified',
                    'channels' => $config['channels'] ?? ['app']
                ];

            case 'send_email':
                return [
                    'success' => true,
                    'simulated' => true,
                    'action' => 'send_email',
                    'message' => 'Would send email to: ' . ($config['to'] ?? 'No recipient'),
                    'subject' => $config['subject'] ?? 'No subject',
                    'template' => $config['template'] ?? 'default'
                ];

            case 'send_sms':
                return [
                    'success' => true,
                    'simulated' => true,
                    'action' => 'send_sms',
                    'message' => 'Would send SMS: ' . ($config['message'] ?? 'No message'),
                    'phone' => $config['phone'] ?? 'No phone number'
                ];

            case 'log_event':
                return [
                    'success' => true,
                    'simulated' => true,
                    'action' => 'log_event',
                    'message' => 'Would log: ' . ($config['message'] ?? 'No message'),
                    'level' => $config['level'] ?? 'info'
                ];

            case 'update_entity':
                return [
                    'success' => true,
                    'simulated' => true,
                    'action' => 'update_entity',
                    'message' => 'Would update entity with: ' . json_encode($config['updates'] ?? []),
                    'target_entity' => $config['target_entity'] ?? get_class($entity)
                ];

            case 'create_record':
                return [
                    'success' => true,
                    'simulated' => true,
                    'action' => 'create_record',
                    'message' => 'Would create record in: ' . ($config['table'] ?? 'No table specified'),
                    'data' => $config['data'] ?? []
                ];

            case 'call_webhook':
                return [
                    'success' => true,
                    'simulated' => true,
                    'action' => 'call_webhook',
                    'message' => 'Would call webhook: ' . ($config['url'] ?? 'No URL'),
                    'method' => $config['method'] ?? 'POST',
                    'payload' => $config['payload'] ?? []
                ];

            case 'run_custom_code':
                return [
                    'success' => true,
                    'simulated' => true,
                    'action' => 'run_custom_code',
                    'message' => 'Would execute custom code',
                    'class' => $config['class'] ?? 'No class specified',
                    'method' => $config['method'] ?? 'No method specified'
                ];

            default:
                return [
                    'success' => false,
                    'simulated' => true,
                    'error' => 'Unknown action type: ' . $type
                ];
        }
    }

    /**
     * Process workflow retries for failed instances
     */
    public function processRetries()
    {
        // Find instances that need retry and are within retry limits
        $retryInstances = WorkflowInstance::where('status', 'failed')
            ->whereNotNull('retry_at')
            ->where('retry_at', '<=', now())
            ->where('retry_count', '<', 3) // Max 3 retries
            ->with('workflow')
            ->get();

        $processed = 0;

        foreach ($retryInstances as $instance) {
            try {
                $this->retryWorkflowInstance($instance);
                $processed++;
            } catch (\Exception $e) {
                Log::error('Workflow retry failed', [
                    'instance_id' => $instance->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if ($processed > 0) {
            Log::info('Processed workflow retries', ['count' => $processed]);
        }

        return $processed;
    }
}
