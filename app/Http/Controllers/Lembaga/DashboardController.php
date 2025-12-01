<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\UserRole;
use App\Models\WaliMurid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(Request $request, Lembaga $lembaga)
    {
        // Use the lembaga from route parameter to ensure consistency
        $lembagaId = $lembaga->id;
        
        // Load relationships
        $lembaga->load(['yayasan']);

        // DISABLE CACHE COMPLETELY - Get fresh data every time
        $stats = [
            'total_guru' => DB::table('users')
                ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
                ->where('user_roles.role_name', 'guru')
                ->where('users.lembaga_id', $lembagaId)
                ->where('users.status', 1)
                ->count(),
            'total_kelas' => DB::table('kelas')
                ->where('lembaga_id', $lembagaId)
                ->where('status', true)
                ->count(),
            'total_siswa' => DB::table('siswas')
                ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
                ->where('kelas.lembaga_id', $lembagaId)
                ->where('siswas.status_aktif', 1)
                ->count(),
            'total_mata_pelajaran' => DB::table('mata_pelajarans')
                ->where('lembaga_id', $lembagaId)
                ->where('status', true)
                ->count(),
            'total_wali_murid' => DB::table('wali_murids')
                ->where('lembaga_id', $lembagaId)
                ->where('status', 1)
                ->count(),
            'total_jurusan' => DB::table('jurusan')
                ->where('lembaga_id', $lembagaId)
                ->where('status', true)
                ->count()
        ];

        // Add timestamp for debugging cache issues
        $stats['last_updated'] = now()->format('Y-m-d H:i:s');
        $stats['cache_key'] = 'NO_CACHE_' . $lembagaId;
        $stats['refresh_requested'] = 'ALWAYS_FRESH';

        // Recent activities - using direct DB queries for now
        $recentGuru = DB::table('users')
            ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
            ->select('users.*')
            ->where('user_roles.role_name', 'guru')
            ->where('users.lembaga_id', $lembagaId)
            ->where('users.status', 1)
            ->orderBy('users.created_at', 'desc')
            ->limit(5)
            ->get();

        $recentKelas = DB::table('kelas')
            ->leftJoin('guru', 'kelas.wali_kelas_id', '=', 'guru.id')
            ->leftJoin('tahun_ajaran', 'kelas.tahun_ajaran_id', '=', 'tahun_ajaran.id')
            ->select('kelas.*', 'guru.nama as wali_nama', 'tahun_ajaran.nama as tahun_nama')
            ->where('kelas.lembaga_id', $lembagaId)
            ->where('kelas.status', true)
            ->orderBy('kelas.created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($kelas) {
                // Add siswa count using consistent kelas_id field
                $siswaCount = DB::table('siswas')
                    ->where('kelas_id', $kelas->id)
                    ->where('status_aktif', 1)
                    ->count();
                $kelas->siswa_count = $siswaCount;
                return $kelas;
            });

        // Students per class for chart - using consistent kelas_id
        $kelasStatsCacheKey = "kelas_stats_{$lembagaId}";
        $kelasStats = Cache::remember($kelasStatsCacheKey, 300, function() use ($lembagaId) {
            return DB::table('kelas')
                ->where('lembaga_id', $lembagaId)
                ->where('status', true)
                ->orderBy('nama')
                ->get()
                ->mapWithKeys(function($kelas) {
                    $siswaCount = DB::table('siswas')
                        ->where('kelas_id', $kelas->id)
                        ->where('status_aktif', 1)
                        ->count();
                    return [$kelas->nama => $siswaCount];
                })
                ->toArray();
        });

        $response = response()->view('lembaga.dashboard', compact(
            'lembaga', 
            'stats', 
            'recentGuru', 
            'recentKelas', 
            'kelasStats'
        ));
        
        // Prevent browser caching
        $response->header('Cache-Control', 'no-cache, no-store, must-revalidate');
        $response->header('Pragma', 'no-cache');
        $response->header('Expires', '0');
        
        return $response;
    }

    /**
     * Clear dashboard cache and redirect back
     */
    public function clearCache(Request $request, Lembaga $lembaga)
    {
        $lembagaId = $lembaga->id;
        
        // Clear specific cache keys
        Cache::forget("lembaga_stats_{$lembagaId}");
        Cache::forget("kelas_stats_{$lembagaId}");
        
        return redirect()->route('lembaga.dashboard', ['lembaga' => $lembaga->id])
            ->with('success', 'Dashboard cache cleared successfully!');
    }

    /**
     * Get academic overview
     */
    public function getAcademicOverview(Request $request, $lembagaId)
    {
        $lembaga = Lembaga::findOrFail($lembagaId);
        
        $overview = [
            'kelas_per_tingkat' => $lembaga->kelas()
                ->selectRaw('tingkat, COUNT(*) as total')
                ->where('status', true)
                ->groupBy('tingkat')
                ->get()
                ->pluck('total', 'tingkat'),
            'siswa_per_tingkat' => $lembaga->kelas()
                ->with('siswa')
                ->where('status', true)
                ->get()
                ->groupBy('tingkat')
                ->map(function ($kelasGroup) {
                    return $kelasGroup->sum(function ($kelas) {
                        return $kelas->siswa ? $kelas->siswa->count() : 0;
                    });
                }),
            'mata_pelajaran_per_tingkat' => $lembaga->mataPelajaran()
                ->selectRaw('tingkat, COUNT(*) as total')
                ->where('status', true)
                ->groupBy('tingkat')
                ->get()
                ->pluck('total', 'tingkat')
        ];

        return response()->json($overview);
    }

    /**
     * Get financial summary
     */
    public function getFinancialSummary(Request $request, $lembagaId)
    {
        // This would be implemented when financial modules are created
        $summary = [
            'total_tagihan' => 0,
            'total_terbayar' => 0,
            'total_outstanding' => 0,
            'persentase_pembayaran' => 0
        ];

        return response()->json($summary);
    }
}
