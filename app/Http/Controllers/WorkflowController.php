<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use App\Models\WorkflowInstance;
use App\Services\WorkflowEngine;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WorkflowController extends Controller
{
    protected $workflowEngine;

    public function __construct(WorkflowEngine $workflowEngine)
    {
        $this->workflowEngine = $workflowEngine;
    }

    /**
     * Display a listing of workflows with filtering and pagination
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Workflow::query()->with(['instances' => function($query) {
                $query->latest()->limit(5);
            }]);

            // Filtering
            if ($request->filled('entity_type')) {
                $query->where('entity_type', $request->entity_type);
            }

            if ($request->filled('status')) {
                $query->where('is_active', $request->status === 'active');
            }

            if ($request->filled('search')) {
                $query->where(function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('description', 'like', '%' . $request->search . '%');
                });
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'priority');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $workflows = $query->paginate($request->get('per_page', 15));

            // Add statistics for each workflow
            foreach ($workflows as $workflow) {
                $workflow->statistics = $workflow->getStatistics();
            }

            return response()->json([
                'success' => true,
                'data' => $workflows,
                'summary' => [
                    'total_workflows' => Workflow::count(),
                    'active_workflows' => Workflow::where('is_active', true)->count(),
                    'total_executions' => WorkflowInstance::count(),
                    'successful_executions' => WorkflowInstance::where('status', 'completed')->count(),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching workflows: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch workflows',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created workflow
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:workflows',
            'description' => 'nullable|string',
            'entity_type' => 'required|string|max:100',
            'triggers' => 'required|array',
            'triggers.*.event' => 'required|string',
            'triggers.*.conditions' => 'nullable|array',
            'actions' => 'required|array|min:1',
            'actions.*.type' => 'required|string',
            'actions.*.config' => 'required|array',
            'conditions' => 'nullable|array',
            'priority' => 'integer|between:1,10',
            'is_active' => 'boolean',
            'max_executions_per_day' => 'nullable|integer|min:1',
            'rate_limit_window' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $workflow = Workflow::create([
                'name' => $request->name,
                'description' => $request->description,
                'entity_type' => $request->entity_type,
                'triggers' => $request->triggers,
                'actions' => $request->actions,
                'conditions' => $request->conditions ?? [],
                'priority' => $request->priority ?? 5,
                'is_active' => $request->is_active ?? true,
                'max_executions_per_day' => $request->max_executions_per_day,
                'rate_limit_window' => $request->rate_limit_window,
            ]);

            DB::commit();

            Log::info('Workflow created', ['workflow_id' => $workflow->id, 'name' => $workflow->name]);

            return response()->json([
                'success' => true,
                'message' => 'Workflow created successfully',
                'data' => $workflow->load('instances')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating workflow: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create workflow',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified workflow with detailed information
     */
    public function show($id): JsonResponse
    {
        try {
            $workflow = Workflow::with([
                'instances' => function($query) {
                    $query->latest()->limit(20);
                },
                'instances.workflow'
            ])->findOrFail($id);

            $statistics = $workflow->getStatistics();
            $recentActivity = $workflow->instances()->latest()->limit(10)->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'workflow' => $workflow,
                    'statistics' => $statistics,
                    'recent_activity' => $recentActivity,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching workflow: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Workflow not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified workflow
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255|unique:workflows,name,' . $id,
            'description' => 'nullable|string',
            'entity_type' => 'string|max:100',
            'triggers' => 'array',
            'triggers.*.event' => 'required_with:triggers|string',
            'triggers.*.conditions' => 'nullable|array',
            'actions' => 'array|min:1',
            'actions.*.type' => 'required_with:actions|string',
            'actions.*.config' => 'required_with:actions|array',
            'conditions' => 'nullable|array',
            'priority' => 'integer|between:1,10',
            'is_active' => 'boolean',
            'max_executions_per_day' => 'nullable|integer|min:1',
            'rate_limit_window' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $workflow = Workflow::findOrFail($id);
            
            DB::beginTransaction();

            $workflow->update($request->only([
                'name', 'description', 'entity_type', 'triggers', 
                'actions', 'conditions', 'priority', 'is_active',
                'max_executions_per_day', 'rate_limit_window'
            ]));

            DB::commit();

            Log::info('Workflow updated', ['workflow_id' => $workflow->id, 'name' => $workflow->name]);

            return response()->json([
                'success' => true,
                'message' => 'Workflow updated successfully',
                'data' => $workflow->fresh()->load('instances')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating workflow: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update workflow',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified workflow
     */
    public function destroy($id): JsonResponse
    {
        try {
            $workflow = Workflow::findOrFail($id);
            
            DB::beginTransaction();

            // Soft delete related instances
            $workflow->instances()->delete();
            
            // Delete the workflow
            $workflow->delete();

            DB::commit();

            Log::info('Workflow deleted', ['workflow_id' => $id, 'name' => $workflow->name]);

            return response()->json([
                'success' => true,
                'message' => 'Workflow deleted successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting workflow: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete workflow',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Execute a workflow manually for a specific entity
     */
    public function execute(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'entity_id' => 'required|integer',
            'force' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $workflow = Workflow::findOrFail($id);
            
            if (!$workflow->is_active && !$request->boolean('force')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Workflow is inactive. Use force=true to execute anyway.'
                ], 400);
            }

            $success = $this->workflowEngine->executeWorkflow($workflow, $request->entity_id);

            return response()->json([
                'success' => $success,
                'message' => $success ? 'Workflow executed successfully' : 'Workflow execution failed',
                'data' => [
                    'workflow_id' => $workflow->id,
                    'entity_id' => $request->entity_id,
                    'executed_at' => now()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error executing workflow: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to execute workflow',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle workflow active status
     */
    public function toggle($id): JsonResponse
    {
        try {
            $workflow = Workflow::findOrFail($id);
            $workflow->is_active = !$workflow->is_active;
            $workflow->save();

            Log::info('Workflow status toggled', [
                'workflow_id' => $workflow->id,
                'is_active' => $workflow->is_active
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Workflow status updated successfully',
                'data' => [
                    'workflow_id' => $workflow->id,
                    'is_active' => $workflow->is_active
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error toggling workflow: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle workflow status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get workflow execution history
     */
    public function history($id, Request $request): JsonResponse
    {
        try {
            $workflow = Workflow::findOrFail($id);
            
            $query = $workflow->instances()->with(['workflow']);
            
            // Filtering
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('entity_id')) {
                $query->where('entity_id', $request->entity_id);
            }

            if ($request->filled('date_from')) {
                $query->where('created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->where('created_at', '<=', $request->date_to);
            }

            $instances = $query->latest()->paginate($request->get('per_page', 20));

            return response()->json([
                'success' => true,
                'data' => $instances
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching workflow history: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch workflow history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test workflow with sample data
     */
    public function test(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'sample_entity_id' => 'required|integer',
            'dry_run' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $workflow = Workflow::findOrFail($id);
            $dryRun = $request->boolean('dry_run', true);

            // Simulate workflow execution for testing
            $result = $this->workflowEngine->testWorkflow($workflow, $request->sample_entity_id, $dryRun);

            return response()->json([
                'success' => true,
                'message' => 'Workflow test completed',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            Log::error('Error testing workflow: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to test workflow',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
