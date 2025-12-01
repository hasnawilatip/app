<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\Jenjang;
use App\Services\EventTracker;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MataPelajaranController extends Controller
{
    protected EventTracker $eventTracker;

    public function __construct(EventTracker $eventTracker)
    {
        $this->eventTracker = $eventTracker;
        $this->middleware('auth');
    }

    /**
     * Display listing of mata pelajaran with advanced filters
     */
    public function index(Request $request): View
    {
        $query = MataPelajaran::with('jenjang');

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->get('kategori'));
        }

        if ($request->filled('kelompok')) {
            $query->where('kelompok', $request->get('kelompok'));
        }

        if ($request->filled('jenjang_id')) {
            $query->whereHas('jenjang', function ($q) use ($request) {
                $q->where('jenjang.id', $request->get('jenjang_id'));
            });
        }

        if ($request->filled('status')) {
            $isActive = $request->get('status') === 'active';
            $query->where('is_active', $isActive);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'nama');
        $sortDir = $request->get('sort_dir', 'asc');
        $query->orderBy($sortBy, $sortDir);

        $mataPelajaran = $query->paginate(15)->appends($request->query());

        // Statistics for dashboard cards
        $stats = [
            'total' => MataPelajaran::count(),
            'active' => MataPelajaran::where('is_active', true)->count(),
            'wajib' => MataPelajaran::where('is_wajib', true)->count(),
            'by_kategori' => MataPelajaran::select('kategori', DB::raw('count(*) as total'))
                ->groupBy('kategori')
                ->pluck('total', 'kategori')
                ->toArray()
        ];

        $jenjangList = Jenjang::where('is_active', true)->get();

        // Track page view
        $this->eventTracker->trackPageView('mata_pelajaran.index', [
            'filters' => $request->only(['search', 'kategori', 'kelompok', 'jenjang_id', 'status'])
        ]);

        return view('admin.mata_pelajaran.index', compact('mataPelajaran', 'stats', 'jenjangList'));
    }

    /**
     * Show form for creating new mata pelajaran
     */
    public function create(): View
    {
        $jenjangList = Jenjang::where('is_active', true)->get();
        return view('admin.mata_pelajaran.create', compact('jenjangList'));
    }

    /**
     * Store new mata pelajaran
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kode' => 'required|string|max:20|unique:mata_pelajaran,kode',
            'kategori' => 'required|in:Umum,Agama,Peminatan,Muatan Lokal',
            'kelompok' => 'required|in:A,B,C',
            'is_wajib' => 'boolean',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
            'jenjang' => 'array',
            'jenjang.*.id' => 'required|exists:jenjang,id',
            'jenjang.*.tingkat_kelas' => 'required|array',
            'jenjang.*.jam_per_minggu' => 'required|integer|min:1|max:10',
            'jenjang.*.is_wajib' => 'boolean',
            'jenjang.*.semester' => 'required|in:Ganjil,Genap,Kedua'
        ]);

        try {
            DB::beginTransaction();

            $mataPelajaran = MataPelajaran::create([
                'nama' => $validated['nama'],
                'kode' => $validated['kode'],
                'kategori' => $validated['kategori'],
                'kelompok' => $validated['kelompok'],
                'is_wajib' => $validated['is_wajib'] ?? true,
                'deskripsi' => $validated['deskripsi'],
                'is_active' => $validated['is_active'] ?? true,
            ]);

            // Attach jenjang with pivot data
            if (!empty($validated['jenjang'])) {
                foreach ($validated['jenjang'] as $jenjangData) {
                    $mataPelajaran->jenjang()->attach($jenjangData['id'], [
                        'tingkat_kelas' => json_encode($jenjangData['tingkat_kelas']),
                        'jam_per_minggu' => $jenjangData['jam_per_minggu'],
                        'is_wajib' => $jenjangData['is_wajib'] ?? true,
                        'semester' => $jenjangData['semester']
                    ]);
                }
            }

            DB::commit();

            // Track creation event
            $this->eventTracker->trackCreate('mata_pelajaran', $mataPelajaran->id, [
                'nama' => $mataPelajaran->nama,
                'kategori' => $mataPelajaran->kategori,
                'jenjang_count' => count($validated['jenjang'] ?? [])
            ]);

            return redirect()->route('admin.mata-pelajaran.index')
                ->with('success', 'Mata pelajaran berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating mata pelajaran: ' . $e->getMessage());
            
            return back()->withInput()
                ->with('error', 'Gagal menambahkan mata pelajaran: ' . $e->getMessage());
        }
    }

    /**
     * Show mata pelajaran details
     */
    public function show(MataPelajaran $mataPelajaran): View
    {
        $mataPelajaran->load('jenjang');
        
        // Track view event
        $this->eventTracker->track('view', 'academic', 'mata_pelajaran', $mataPelajaran->id);

        return view('admin.mata_pelajaran.show', compact('mataPelajaran'));
    }

    /**
     * Show form for editing mata pelajaran
     */
    public function edit(MataPelajaran $mataPelajaran): View
    {
        $mataPelajaran->load('jenjang');
        $jenjangList = Jenjang::where('is_active', true)->get();
        
        return view('admin.mata_pelajaran.edit', compact('mataPelajaran', 'jenjangList'));
    }

    /**
     * Update mata pelajaran
     */
    public function update(Request $request, MataPelajaran $mataPelajaran): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'kode' => 'required|string|max:20|unique:mata_pelajaran,kode,' . $mataPelajaran->id,
            'kategori' => 'required|in:Umum,Agama,Peminatan,Muatan Lokal',
            'kelompok' => 'required|in:A,B,C',
            'is_wajib' => 'boolean',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
            'jenjang' => 'array',
            'jenjang.*.id' => 'required|exists:jenjang,id',
            'jenjang.*.tingkat_kelas' => 'required|array',
            'jenjang.*.jam_per_minggu' => 'required|integer|min:1|max:10',
            'jenjang.*.is_wajib' => 'boolean',
            'jenjang.*.semester' => 'required|in:Ganjil,Genap,Kedua'
        ]);

        try {
            DB::beginTransaction();

            $oldData = $mataPelajaran->toArray();

            $mataPelajaran->update([
                'nama' => $validated['nama'],
                'kode' => $validated['kode'],
                'kategori' => $validated['kategori'],
                'kelompok' => $validated['kelompok'],
                'is_wajib' => $validated['is_wajib'] ?? true,
                'deskripsi' => $validated['deskripsi'],
                'is_active' => $validated['is_active'] ?? true,
            ]);

            // Sync jenjang relationships
            $syncData = [];
            if (!empty($validated['jenjang'])) {
                foreach ($validated['jenjang'] as $jenjangData) {
                    $syncData[$jenjangData['id']] = [
                        'tingkat_kelas' => json_encode($jenjangData['tingkat_kelas']),
                        'jam_per_minggu' => $jenjangData['jam_per_minggu'],
                        'is_wajib' => $jenjangData['is_wajib'] ?? true,
                        'semester' => $jenjangData['semester']
                    ];
                }
            }
            $mataPelajaran->jenjang()->sync($syncData);

            DB::commit();

            // Track update event
            $this->eventTracker->trackUpdate('mata_pelajaran', $mataPelajaran->id, [
                'changes' => array_diff_assoc($mataPelajaran->toArray(), $oldData),
                'jenjang_count' => count($validated['jenjang'] ?? [])
            ]);

            return redirect()->route('admin.mata-pelajaran.index')
                ->with('success', 'Mata pelajaran berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating mata pelajaran: ' . $e->getMessage());
            
            return back()->withInput()
                ->with('error', 'Gagal memperbarui mata pelajaran: ' . $e->getMessage());
        }
    }

    /**
     * Delete mata pelajaran
     */
    public function destroy(MataPelajaran $mataPelajaran): RedirectResponse
    {
        try {
            $mataPelajaranData = [
                'id' => $mataPelajaran->id,
                'nama' => $mataPelajaran->nama,
                'kode' => $mataPelajaran->kode
            ];

            $mataPelajaran->delete();

            // Track deletion
            $this->eventTracker->trackDelete('mata_pelajaran', $mataPelajaranData['id'], $mataPelajaranData);

            return redirect()->route('admin.mata-pelajaran.index')
                ->with('success', 'Mata pelajaran berhasil dihapus!');

        } catch (\Exception $e) {
            Log::error('Error deleting mata pelajaran: ' . $e->getMessage());
            
            return back()->with('error', 'Gagal menghapus mata pelajaran: ' . $e->getMessage());
        }
    }

    /**
     * Toggle status mata pelajaran
     */
    public function toggleStatus(MataPelajaran $mataPelajaran): JsonResponse
    {
        try {
            $mataPelajaran->update(['is_active' => !$mataPelajaran->is_active]);

            $this->eventTracker->track(
                $mataPelajaran->is_active ? 'activate' : 'deactivate',
                'academic',
                'mata_pelajaran',
                $mataPelajaran->id
            );

            return response()->json([
                'success' => true,
                'status' => $mataPelajaran->is_active,
                'message' => 'Status mata pelajaran berhasil diperbarui!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk operations
     */
    public function bulkAction(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:mata_pelajaran,id'
        ]);

        try {
            $count = 0;
            $mataPelajaran = MataPelajaran::whereIn('id', $validated['ids'])->get();

            DB::beginTransaction();

            foreach ($mataPelajaran as $mp) {
                switch ($validated['action']) {
                    case 'activate':
                        $mp->update(['is_active' => true]);
                        $this->eventTracker->track('bulk_activate', 'academic', 'mata_pelajaran', $mp->id);
                        break;
                    case 'deactivate':
                        $mp->update(['is_active' => false]);
                        $this->eventTracker->track('bulk_deactivate', 'academic', 'mata_pelajaran', $mp->id);
                        break;
                    case 'delete':
                        $this->eventTracker->trackDelete('mata_pelajaran', $mp->id, ['bulk_action' => true]);
                        $mp->delete();
                        break;
                }
                $count++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil memproses {$count} mata pelajaran"
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk action error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses bulk action: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API endpoint for getting mata pelajaran by jenjang
     */
    public function getByJenjang(Jenjang $jenjang): JsonResponse
    {
        $mataPelajaran = $jenjang->mataPelajaran()
            ->where('mata_pelajaran.is_active', true)
            ->get()
            ->map(function ($mp) {
                return [
                    'id' => $mp->id,
                    'nama' => $mp->nama,
                    'kode' => $mp->kode,
                    'kategori' => $mp->kategori,
                    'kelompok' => $mp->kelompok,
                    'tingkat_kelas' => json_decode($mp->pivot->tingkat_kelas),
                    'jam_per_minggu' => $mp->pivot->jam_per_minggu,
                    'is_wajib' => $mp->pivot->is_wajib,
                    'semester' => $mp->pivot->semester
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $mataPelajaran
        ]);
    }
}
