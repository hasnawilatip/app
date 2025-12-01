<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use App\Services\ConfigurationService;
use App\Services\EventTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class ConfigurationController extends Controller
{
    protected $configService;
    protected $eventTracker;

    public function __construct(ConfigurationService $configService, EventTracker $eventTracker)
    {
        $this->configService = $configService;
        $this->eventTracker = $eventTracker;
    }

    /**
     * Display configuration management interface
     */
    public function index(Request $request)
    {
        $this->eventTracker->trackPageView('configuration.index');

        $query = Configuration::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('key_name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('value', 'LIKE', "%{$search}%");
            });
        }

        // Filter by entity type
        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->entity_type);
        }

        // Filter by data type
        if ($request->filled('data_type')) {
            $query->where('data_type', $request->data_type);
        }

        // Filter by public status
        if ($request->filled('is_public')) {
            $query->where('is_public', $request->is_public === 'true');
        }

        $configurations = $query->orderBy('entity_type')
                               ->orderBy('key_name')
                               ->paginate(20);

        // Statistics
        $stats = [
            'total' => Configuration::count(),
            'global' => Configuration::where('entity_type', 'global')->count(),
            'lembaga' => Configuration::where('entity_type', 'lembaga')->count(),
            'user' => Configuration::where('entity_type', 'user')->count(),
            'public' => Configuration::where('is_public', true)->count(),
            'by_type' => Configuration::selectRaw('data_type, count(*) as total')
                ->groupBy('data_type')
                ->pluck('total', 'data_type')
                ->toArray()
        ];

        return view('admin.configuration.index', compact('configurations', 'stats'));
    }

    /**
     * Show form for creating new configuration
     */
    public function create()
    {
        $this->eventTracker->trackPageView('configuration.create');
        
        return view('admin.configuration.create');
    }

    /**
     * Store new configuration
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'entity_type' => 'required|in:global,lembaga,user',
            'entity_id' => 'nullable|integer',
            'key_name' => 'required|string|max:100',
            'value' => 'required',
            'data_type' => 'required|in:string,integer,boolean,json,array',
            'description' => 'nullable|string',
            'is_public' => 'boolean'
        ]);

        // Custom validation for unique key per entity
        $validator->after(function ($validator) use ($request) {
            $exists = Configuration::where('entity_type', $request->entity_type)
                ->where('entity_id', $request->entity_id)
                ->where('key_name', $request->key_name)
                ->exists();
                
            if ($exists) {
                $validator->errors()->add('key_name', 'Configuration key already exists for this entity.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $configuration = $this->configService->set(
                $request->key_name,
                $request->value,
                $request->entity_type,
                $request->entity_id,
                $request->data_type,
                $request->description
            );

            if ($request->boolean('is_public')) {
                $configuration->update(['is_public' => true]);
            }

            $this->eventTracker->trackCreate('configuration', $configuration->id, [
                'key_name' => $configuration->key_name,
                'entity_type' => $configuration->entity_type,
                'data_type' => $configuration->data_type
            ]);

            return redirect()->route('admin.configuration.index')
                ->with('success', 'Configuration berhasil ditambahkan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan configuration: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show specific configuration
     */
    public function show(Configuration $configuration)
    {
        $this->eventTracker->trackPageView('configuration.show', [
            'configuration_id' => $configuration->id
        ]);

        // Get parsed value
        $parsedValue = $this->configService->get(
            $configuration->key_name,
            null,
            $configuration->entity_type,
            $configuration->entity_id
        );

        return view('admin.configuration.show', compact('configuration', 'parsedValue'));
    }

    /**
     * Show form for editing configuration
     */
    public function edit(Configuration $configuration)
    {
        $this->eventTracker->trackPageView('configuration.edit', [
            'configuration_id' => $configuration->id
        ]);

        return view('admin.configuration.edit', compact('configuration'));
    }

    /**
     * Update configuration
     */
    public function update(Request $request, Configuration $configuration)
    {
        $validator = Validator::make($request->all(), [
            'entity_type' => 'required|in:global,lembaga,user',
            'entity_id' => 'nullable|integer',
            'key_name' => 'required|string|max:100',
            'value' => 'required',
            'data_type' => 'required|in:string,integer,boolean,json,array',
            'description' => 'nullable|string',
            'is_public' => 'boolean'
        ]);

        // Custom validation for unique key per entity (excluding current)
        $validator->after(function ($validator) use ($request, $configuration) {
            $exists = Configuration::where('entity_type', $request->entity_type)
                ->where('entity_id', $request->entity_id)
                ->where('key_name', $request->key_name)
                ->where('id', '!=', $configuration->id)
                ->exists();
                
            if ($exists) {
                $validator->errors()->add('key_name', 'Configuration key already exists for this entity.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Update using service to handle cache
            $this->configService->set(
                $request->key_name,
                $request->value,
                $request->entity_type,
                $request->entity_id,
                $request->data_type,
                $request->description
            );

            // Update additional fields
            $configuration->update([
                'is_public' => $request->boolean('is_public')
            ]);

            $this->eventTracker->trackUpdate('configuration', $configuration->id, [
                'key_name' => $configuration->key_name,
                'entity_type' => $configuration->entity_type,
                'data_type' => $configuration->data_type
            ]);

            return redirect()->route('admin.configuration.index')
                ->with('success', 'Configuration berhasil diperbarui');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui configuration: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Delete configuration
     */
    public function destroy(Configuration $configuration)
    {
        try {
            $keyName = $configuration->key_name;
            $entityType = $configuration->entity_type;
            
            // Clear cache before deleting
            Cache::forget("config:{$entityType}:{$configuration->entity_id}:{$keyName}");
            
            $this->eventTracker->trackDelete('configuration', $configuration->id, [
                'key_name' => $keyName,
                'entity_type' => $entityType
            ]);

            $configuration->delete();

            return redirect()->route('admin.configuration.index')
                ->with('success', "Configuration '{$keyName}' berhasil dihapus");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus configuration: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:public,private,delete',
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:configurations,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid'
            ], 422);
        }

        try {
            $count = 0;
            $configurations = Configuration::whereIn('id', $request->ids);

            switch ($request->action) {
                case 'public':
                    $count = $configurations->update(['is_public' => true]);
                    $message = "Berhasil membuat {$count} configuration menjadi public";
                    break;

                case 'private':
                    $count = $configurations->update(['is_public' => false]);
                    $message = "Berhasil membuat {$count} configuration menjadi private";
                    break;

                case 'delete':
                    // Clear cache for each configuration
                    foreach ($configurations->get() as $config) {
                        Cache::forget("config:{$config->entity_type}:{$config->entity_id}:{$config->key_name}");
                    }
                    $count = $configurations->count();
                    $configurations->delete();
                    $message = "Berhasil menghapus {$count} configuration";
                    break;
            }

            $this->eventTracker->track('bulk_action', 'data_management', 'configuration', null, [
                'action' => $request->action,
                'count' => $count,
                'ids' => $request->ids
            ]);

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal melakukan aksi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear configuration cache
     */
    public function clearCache()
    {
        try {
            // Clear all configuration cache
            $cacheKeys = Cache::get('config_cache_keys', []);
            foreach ($cacheKeys as $key) {
                Cache::forget($key);
            }
            Cache::forget('config_cache_keys');

            $this->eventTracker->track('clear_cache', 'system', 'configuration', null, [
                'cache_keys_cleared' => count($cacheKeys)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cache configuration berhasil dibersihkan'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membersihkan cache: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import configurations from JSON
     */
    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:json|max:2048'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        try {
            $content = file_get_contents($request->file('file')->path());
            $data = json_decode($content, true);

            if (!$data || !is_array($data)) {
                throw new \Exception('Invalid JSON format');
            }

            $imported = 0;
            $errors = [];

            foreach ($data as $index => $config) {
                try {
                    $this->configService->set(
                        $config['key_name'],
                        $config['value'],
                        $config['entity_type'] ?? 'global',
                        $config['entity_id'] ?? null,
                        $config['data_type'] ?? 'string',
                        $config['description'] ?? null
                    );
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 1) . ": " . $e->getMessage();
                }
            }

            $this->eventTracker->track('import', 'data_management', 'configuration', null, [
                'imported_count' => $imported,
                'error_count' => count($errors)
            ]);

            $message = "Berhasil import {$imported} configuration";
            if (!empty($errors)) {
                $message .= ". Errors: " . implode(', ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $message .= " and " . (count($errors) - 3) . " more";
                }
            }

            return redirect()->route('admin.configuration.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal import configuration: ' . $e->getMessage());
        }
    }

    /**
     * Export configurations to JSON
     */
    public function export()
    {
        try {
            $configurations = Configuration::all()->map(function($config) {
                return [
                    'key_name' => $config->key_name,
                    'value' => $config->value,
                    'data_type' => $config->data_type,
                    'entity_type' => $config->entity_type,
                    'entity_id' => $config->entity_id,
                    'description' => $config->description,
                    'is_public' => $config->is_public
                ];
            });

            $this->eventTracker->track('export', 'data_management', 'configuration', null, [
                'exported_count' => $configurations->count()
            ]);

            return response()->json($configurations)
                ->header('Content-Disposition', 'attachment; filename="configurations_' . date('Y-m-d') . '.json"');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal export configuration: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Get configuration value
     */
    public function getValue(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string',
            'entity_type' => 'string|in:global,lembaga,user',
            'entity_id' => 'nullable|integer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid parameters'
            ], 422);
        }

        try {
            $value = $this->configService->get(
                $request->key,
                null,
                $request->entity_type ?? 'global',
                $request->entity_id
            );

            return response()->json([
                'success' => true,
                'value' => $value
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
