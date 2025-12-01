<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Configuration;
use App\Models\Jenjang;
use App\Models\Lembaga;

class ConfigurationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Configuration::query();
        
        // Filter by entity type
        if ($request->filled('entity_type')) {
            if ($request->entity_type === 'global') {
                $query->whereNull('entity_type');
            } else {
                $query->where('entity_type', $request->entity_type);
            }
        }
        
        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        // Filter by search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('key', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $configurations = $query->orderBy('category')
                               ->orderBy('key')
                               ->paginate(25);
        
        $categories = Configuration::getCategories();
        $entityTypes = Configuration::getEntityTypes();
        
        return view('lembaga.master.configurations.index', compact(
            'configurations', 
            'categories', 
            'entityTypes'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Configuration::getCategories();
        $entityTypes = Configuration::getEntityTypes();
        $jenjangs = Jenjang::active()->get();
        $lembagas = Lembaga::all();
        
        return view('lembaga.master.configurations.create', compact(
            'categories', 
            'entityTypes', 
            'jenjangs', 
            'lembagas'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'entity_type' => 'nullable|in:global,yayasan,lembaga,jenjang,user',
            'entity_id' => 'nullable|integer',
            'key' => 'required|string|max:255',
            'value' => 'required',
            'type' => 'required|in:string,integer,boolean,json,array',
            'description' => 'nullable|string',
            'category' => 'required|string|max:50',
            'is_public' => 'boolean',
            'is_encrypted' => 'boolean'
        ]);

        // Convert entity_type 'global' to null
        if ($validated['entity_type'] === 'global') {
            $validated['entity_type'] = null;
            $validated['entity_id'] = null;
        }

        // Process value based on type
        $value = $this->processValueByType($validated['value'], $validated['type']);

        try {
            Configuration::create([
                'entity_type' => $validated['entity_type'],
                'entity_id' => $validated['entity_id'],
                'key' => $validated['key'],
                'value' => $value,
                'type' => $validated['type'],
                'description' => $validated['description'],
                'category' => $validated['category'],
                'is_public' => $request->boolean('is_public'),
                'is_encrypted' => $request->boolean('is_encrypted')
            ]);

            return redirect()->route('configurations.index')
                ->with('success', 'Konfigurasi berhasil ditambahkan.');
                
        } catch (\Exception $e) {
            return back()->withErrors(['key' => 'Konfigurasi dengan key ini sudah ada untuk entity yang sama.'])
                        ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Configuration $configuration)
    {
        return view('lembaga.master.configurations.show', compact('configuration'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Configuration $configuration)
    {
        $categories = Configuration::getCategories();
        $entityTypes = Configuration::getEntityTypes();
        $jenjangs = Jenjang::active()->get();
        $lembagas = Lembaga::all();
        
        return view('lembaga.master.configurations.edit', compact(
            'configuration',
            'categories', 
            'entityTypes', 
            'jenjangs', 
            'lembagas'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Configuration $configuration)
    {
        $validated = $request->validate([
            'entity_type' => 'nullable|in:global,yayasan,lembaga,jenjang,user',
            'entity_id' => 'nullable|integer',
            'key' => 'required|string|max:255',
            'value' => 'required',
            'type' => 'required|in:string,integer,boolean,json,array',
            'description' => 'nullable|string',
            'category' => 'required|string|max:50',
            'is_public' => 'boolean',
            'is_encrypted' => 'boolean'
        ]);

        // Convert entity_type 'global' to null
        if ($validated['entity_type'] === 'global') {
            $validated['entity_type'] = null;
            $validated['entity_id'] = null;
        }

        // Process value based on type
        $value = $this->processValueByType($validated['value'], $validated['type']);

        try {
            $configuration->update([
                'entity_type' => $validated['entity_type'],
                'entity_id' => $validated['entity_id'],
                'key' => $validated['key'],
                'value' => $value,
                'type' => $validated['type'],
                'description' => $validated['description'],
                'category' => $validated['category'],
                'is_public' => $request->boolean('is_public'),
                'is_encrypted' => $request->boolean('is_encrypted')
            ]);

            // Clear cache
            Configuration::clearCache();

            return redirect()->route('configurations.index')
                ->with('success', 'Konfigurasi berhasil diperbarui.');
                
        } catch (\Exception $e) {
            return back()->withErrors(['key' => 'Konfigurasi dengan key ini sudah ada untuk entity yang sama.'])
                        ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Configuration $configuration)
    {
        try {
            $configuration->delete();
            
            // Clear cache
            Configuration::clearCache();
            
            return redirect()->route('configurations.index')
                ->with('success', 'Konfigurasi berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('configurations.index')
                ->with('error', 'Konfigurasi tidak dapat dihapus.');
        }
    }

    /**
     * Show configurations by category
     */
    public function byCategory($category)
    {
        $configurations = Configuration::where('category', $category)
                                     ->orderBy('key')
                                     ->paginate(25);
        
        $categories = Configuration::getCategories();
        $categoryName = $categories[$category] ?? ucfirst($category);
        
        return view('lembaga.master.configurations.by-category', compact(
            'configurations', 
            'category', 
            'categoryName'
        ));
    }

    /**
     * Bulk update configurations
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'configurations' => 'required|array',
            'configurations.*.id' => 'required|exists:configurations,id',
            'configurations.*.value' => 'required'
        ]);

        $updated = 0;
        
        foreach ($validated['configurations'] as $configData) {
            $config = Configuration::find($configData['id']);
            if ($config) {
                $value = $this->processValueByType($configData['value'], $config->type);
                $config->update(['value' => $value]);
                $updated++;
            }
        }

        // Clear cache
        Configuration::clearCache();

        return redirect()->route('configurations.index')
            ->with('success', "Berhasil memperbarui {$updated} konfigurasi.");
    }

    /**
     * Reset to default configurations
     */
    public function resetDefaults()
    {
        try {
            // Run the seeder to reset defaults
            \Artisan::call('db:seed', ['--class' => 'ConfigurationSeeder']);
            
            // Clear cache
            Configuration::clearCache();
            
            return redirect()->route('configurations.index')
                ->with('success', 'Konfigurasi berhasil direset ke default.');
        } catch (\Exception $e) {
            return redirect()->route('configurations.index')
                ->with('error', 'Gagal mereset konfigurasi.');
        }
    }

    /**
     * Clear configuration cache
     */
    public function clearCache()
    {
        Configuration::clearCache();
        
        return redirect()->route('configurations.index')
            ->with('success', 'Cache konfigurasi berhasil dibersihkan.');
    }

    /**
     * Export configurations
     */
    public function export()
    {
        $configurations = Configuration::all();
        
        $data = $configurations->map(function ($config) {
            return [
                'entity_type' => $config->entity_type,
                'entity_id' => $config->entity_id,
                'key' => $config->key,
                'value' => $config->actual_value,
                'type' => $config->type,
                'description' => $config->description,
                'category' => $config->category,
                'is_public' => $config->is_public,
                'is_encrypted' => $config->is_encrypted
            ];
        });

        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="configurations.json"');
    }

    /**
     * Process value based on type
     */
    private function processValueByType($value, $type)
    {
        return match ($type) {
            'boolean' => $value ? '1' : '0',
            'integer' => (string) $value,
            'json', 'array' => is_string($value) ? $value : json_encode($value),
            default => (string) $value
        };
    }
}
