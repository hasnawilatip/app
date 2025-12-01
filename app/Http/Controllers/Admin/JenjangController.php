<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jenjang;
use App\Services\EventTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class JenjangController extends Controller
{
    protected $eventTracker;

    public function __construct(EventTracker $eventTracker)
    {
        $this->eventTracker = $eventTracker;
    }

    /**
     * Display a listing of jenjang
     */
    public function index(Request $request)
    {
        $this->eventTracker->trackPageView('admin.jenjang.index');

        $query = Jenjang::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $jenjang = $query->orderBy('tingkat_awal')->paginate(10);

        return view('admin.jenjang.index', compact('jenjang'));
    }

    /**
     * Show the form for creating a new jenjang
     */
    public function create()
    {
        $this->eventTracker->trackPageView('admin.jenjang.create');
        return view('admin.jenjang.create');
    }

    /**
     * Store a newly created jenjang
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:50|unique:jenjang',
            'nama_lengkap' => 'required|string|max:100',
            'tingkat_awal' => 'required|integer|min:1|max:15',
            'tingkat_akhir' => 'required|integer|min:1|max:15|gte:tingkat_awal',
            'kode' => 'required|string|max:10|unique:jenjang',
            'has_jurusan' => 'boolean',
            'has_ujian_nasional' => 'boolean',
            'deskripsi' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $jenjang = Jenjang::create([
                'nama' => $request->nama,
                'nama_lengkap' => $request->nama_lengkap,
                'tingkat_awal' => $request->tingkat_awal,
                'tingkat_akhir' => $request->tingkat_akhir,
                'kode' => strtoupper($request->kode),
                'has_jurusan' => $request->boolean('has_jurusan'),
                'has_ujian_nasional' => $request->boolean('has_ujian_nasional'),
                'deskripsi' => $request->deskripsi,
                'is_active' => true,
            ]);

            $this->eventTracker->trackCreate('jenjang', $jenjang->id, [
                'nama' => $jenjang->nama,
                'kode' => $jenjang->kode
            ]);

            return redirect()->route('admin.jenjang.index')
                           ->with('success', 'Jenjang berhasil ditambahkan.');

        } catch (\Exception $e) {
            $this->eventTracker->trackError('jenjang_creation_failed', $e->getMessage());
            return back()->with('error', 'Gagal menambahkan jenjang: ' . $e->getMessage())
                        ->withInput();
        }
    }

    /**
     * Display the specified jenjang
     */
    public function show(Jenjang $jenjang)
    {
        $this->eventTracker->trackPageView('admin.jenjang.show', ['jenjang_id' => $jenjang->id]);

        // Load relationships with counts
        $jenjang->load(['lembaga', 'mataPelajaran']);
        
        $stats = [
            'total_lembaga' => $jenjang->lembaga()->count(),
            'total_mata_pelajaran' => $jenjang->mataPelajaran()->count(),
            'active_lembaga' => $jenjang->lembaga()->where('status', true)->count(),
        ];

        return view('admin.jenjang.show', compact('jenjang', 'stats'));
    }

    /**
     * Show the form for editing the specified jenjang
     */
    public function edit(Jenjang $jenjang)
    {
        $this->eventTracker->trackPageView('admin.jenjang.edit', ['jenjang_id' => $jenjang->id]);
        return view('admin.jenjang.edit', compact('jenjang'));
    }

    /**
     * Update the specified jenjang
     */
    public function update(Request $request, Jenjang $jenjang)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:50|unique:jenjang,nama,' . $jenjang->id,
            'nama_lengkap' => 'required|string|max:100',
            'tingkat_awal' => 'required|integer|min:1|max:15',
            'tingkat_akhir' => 'required|integer|min:1|max:15|gte:tingkat_awal',
            'kode' => 'required|string|max:10|unique:jenjang,kode,' . $jenjang->id,
            'has_jurusan' => 'boolean',
            'has_ujian_nasional' => 'boolean',
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $originalData = $jenjang->toArray();

            $jenjang->update([
                'nama' => $request->nama,
                'nama_lengkap' => $request->nama_lengkap,
                'tingkat_awal' => $request->tingkat_awal,
                'tingkat_akhir' => $request->tingkat_akhir,
                'kode' => strtoupper($request->kode),
                'has_jurusan' => $request->boolean('has_jurusan'),
                'has_ujian_nasional' => $request->boolean('has_ujian_nasional'),
                'deskripsi' => $request->deskripsi,
                'is_active' => $request->boolean('is_active'),
            ]);

            $changes = array_diff_assoc($jenjang->toArray(), $originalData);
            $this->eventTracker->trackUpdate('jenjang', $jenjang->id, $changes);

            return redirect()->route('admin.jenjang.index')
                           ->with('success', 'Jenjang berhasil diperbarui.');

        } catch (\Exception $e) {
            $this->eventTracker->trackError('jenjang_update_failed', $e->getMessage());
            return back()->with('error', 'Gagal memperbarui jenjang: ' . $e->getMessage())
                        ->withInput();
        }
    }

    /**
     * Remove the specified jenjang
     */
    public function destroy(Jenjang $jenjang)
    {
        try {
            // Check if jenjang is being used
            $lembagaCount = $jenjang->lembaga()->count();
            if ($lembagaCount > 0) {
                return back()->with('error', 
                    "Tidak dapat menghapus jenjang karena masih digunakan oleh {$lembagaCount} lembaga.");
            }

            $jenjangData = $jenjang->toArray();
            $jenjang->delete();

            $this->eventTracker->trackDelete('jenjang', $jenjang->id, [
                'nama' => $jenjangData['nama'],
                'reason' => 'admin_deletion'
            ]);

            return redirect()->route('admin.jenjang.index')
                           ->with('success', 'Jenjang berhasil dihapus.');

        } catch (\Exception $e) {
            $this->eventTracker->trackError('jenjang_deletion_failed', $e->getMessage());
            return back()->with('error', 'Gagal menghapus jenjang: ' . $e->getMessage());
        }
    }

    /**
     * Toggle jenjang status
     */
    public function toggleStatus(Jenjang $jenjang)
    {
        try {
            $oldStatus = $jenjang->is_active;
            $jenjang->update(['is_active' => !$oldStatus]);

            $this->eventTracker->trackUpdate('jenjang', $jenjang->id, [
                'is_active' => ['from' => $oldStatus, 'to' => !$oldStatus]
            ]);

            $status = $jenjang->is_active ? 'diaktifkan' : 'dinonaktifkan';
            return back()->with('success', "Jenjang berhasil {$status}.");

        } catch (\Exception $e) {
            $this->eventTracker->trackError('jenjang_status_toggle_failed', $e->getMessage());
            return back()->with('error', 'Gagal mengubah status jenjang.');
        }
    }

    /**
     * Get jenjang data for API
     */
    public function api(Request $request)
    {
        $query = Jenjang::query();

        if ($request->filled('active_only')) {
            $query->where('is_active', true);
        }

        $jenjang = $query->orderBy('tingkat_awal')->get();

        return response()->json([
            'success' => true,
            'data' => $jenjang->map(function($j) {
                return [
                    'id' => $j->id,
                    'nama' => $j->nama,
                    'nama_lengkap' => $j->nama_lengkap,
                    'kode' => $j->kode,
                    'tingkat_range' => "{$j->tingkat_awal}-{$j->tingkat_akhir}",
                    'has_jurusan' => $j->has_jurusan,
                    'is_active' => $j->is_active,
                ];
            })
        ]);
    }

    /**
     * Bulk operations
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,deactivate,delete',
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:jenjang,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $jenjangList = Jenjang::whereIn('id', $request->ids)->get();
            $count = 0;

            foreach ($jenjangList as $jenjang) {
                switch ($request->action) {
                    case 'activate':
                        $jenjang->update(['is_active' => true]);
                        $count++;
                        break;
                    case 'deactivate':
                        $jenjang->update(['is_active' => false]);
                        $count++;
                        break;
                    case 'delete':
                        if ($jenjang->lembaga()->count() == 0) {
                            $jenjang->delete();
                            $count++;
                        }
                        break;
                }
            }

            $this->eventTracker->trackBulkOperation($request->action, 'jenjang', $count, [
                'total_requested' => count($request->ids),
                'action' => $request->action
            ]);

            return response()->json([
                'success' => true,
                'message' => "{$count} jenjang berhasil diproses",
                'processed_count' => $count
            ]);

        } catch (\Exception $e) {
            $this->eventTracker->trackError('jenjang_bulk_action_failed', $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Bulk action failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
