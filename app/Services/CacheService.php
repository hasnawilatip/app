<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Lembaga;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Berita;
use App\Models\Tagihan;
use Carbon\Carbon;

class CacheService
{
    protected int $defaultTtl = 3600; // 1 hour
    protected int $dashboardTtl = 900; // 15 minutes
    protected int $reportTtl = 1800; // 30 minutes

    /**
     * Get dashboard statistics with caching
     */
    public function getDashboardStats(int $lembagaId = null): array
    {
        $cacheKey = $lembagaId 
            ? "dashboard_stats_lembaga_{$lembagaId}" 
            : "dashboard_stats_global";

        return Cache::store('dashboard')->remember($cacheKey, $this->dashboardTtl, function () use ($lembagaId) {
            if ($lembagaId) {
                return $this->getLembagaStats($lembagaId);
            }
            return $this->getGlobalStats();
        });
    }

    /**
     * Get lembaga-specific statistics
     */
    private function getLembagaStats(int $lembagaId): array
    {
        return [
            'total_guru' => Guru::where('lembaga_id', $lembagaId)
                ->where('status', true)
                ->count(),
            
            'total_kelas' => Kelas::where('lembaga_id', $lembagaId)
                ->where('status', true)
                ->count(),
            
            'total_siswa' => Siswa::whereHas('kelas', function ($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId);
            })->where('status_aktif', true)->count(),
            
            'total_berita' => Berita::where('lembaga_id', $lembagaId)
                ->where('is_published', true)
                ->count(),
            
            'tagihan_pending' => Tagihan::whereHas('siswa.kelas', function ($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId);
            })->where('tagihans.status', 'pending')
            ->join('tagihan_details', 'tagihans.id', '=', 'tagihan_details.tagihan_id')
            ->sum('tagihan_details.jumlah'),
            
            'tagihan_lunas' => Tagihan::whereHas('siswa.kelas', function ($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId);
            })->where('tagihans.status', 'lunas')
            ->join('tagihan_details', 'tagihans.id', '=', 'tagihan_details.tagihan_id')
            ->sum('tagihan_details.jumlah'),
            
            'siswa_per_kelas' => $this->getSiswaPerKelas($lembagaId),
            'recent_activities' => $this->getRecentActivities($lembagaId),
        ];
    }

    /**
     * Get global statistics for superadmin
     */
    private function getGlobalStats(): array
    {
        return [
            'total_lembaga' => Lembaga::where('status', 'aktif')->count(),
            'total_guru' => Guru::where('status', true)->count(),
            'total_siswa' => Siswa::where('status_aktif', true)->count(),
            'total_users' => User::count(),
            'lembaga_terbaru' => Lembaga::latest()->limit(5)->get(),
            'registrasi_bulanan' => $this->getMonthlyRegistrations(),
            'revenue_overview' => $this->getRevenueOverview(),
            'top_lembaga' => $this->getTopLembaga(),
        ];
    }

    /**
     * Get students per class for a lembaga
     */
    private function getSiswaPerKelas(int $lembagaId): array
    {
        return Kelas::where('lembaga_id', $lembagaId)
            ->withCount('siswas')
            ->get()
            ->pluck('siswas_count', 'nama_kelas')
            ->toArray();
    }

    /**
     * Get recent activities for a lembaga
     */
    private function getRecentActivities(int $lembagaId): array
    {
        $activities = collect();

        // Recent berita
        $berita = Berita::where('lembaga_id', $lembagaId)
            ->latest()
            ->limit(3)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'berita',
                    'title' => $item->judul,
                    'date' => $item->created_at,
                    'icon' => 'bx-news',
                    'color' => 'info'
                ];
            });

        // Recent siswa registrations
        $siswa = Siswa::whereHas('kelas', function ($query) use ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        })->latest()->limit(3)->get()->map(function ($item) {
            return [
                'type' => 'siswa',
                'title' => "Siswa baru: {$item->nama}",
                'date' => $item->created_at,
                'icon' => 'bx-user-plus',
                'color' => 'success'
            ];
        });

        return $activities->merge($berita)
            ->merge($siswa)
            ->sortByDesc('date')
            ->take(10)
            ->values()
            ->toArray();
    }

    /**
     * Get monthly registrations
     */
    private function getMonthlyRegistrations(): array
    {
        return Siswa::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();
    }

    /**
     * Get revenue overview
     */
    private function getRevenueOverview(): array
    {
        $thisMonth = Tagihan::where('tagihans.status', 'lunas')
            ->whereMonth('updated_at', now()->month)
            ->join('tagihan_details', 'tagihans.id', '=', 'tagihan_details.tagihan_id')
            ->sum('tagihan_details.jumlah');

        $lastMonth = Tagihan::where('tagihans.status', 'lunas')
            ->whereMonth('updated_at', now()->subMonth()->month)
            ->join('tagihan_details', 'tagihans.id', '=', 'tagihan_details.tagihan_id')
            ->sum('tagihan_details.jumlah');

        return [
            'this_month' => $thisMonth,
            'last_month' => $lastMonth,
            'growth' => $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : 0,
        ];
    }

    /**
     * Get top performing lembaga
     */
    private function getTopLembaga(): array
    {
        return Lembaga::withCount(['guru', 'kelas', 'siswas'])
            ->orderByDesc('siswas_count')
            ->limit(5)
            ->get()
            ->toArray();
    }

    /**
     * Cache user permissions and roles
     */
    public function getUserPermissions(int $userId): array
    {
        $cacheKey = "user_permissions_{$userId}";

        return Cache::remember($cacheKey, $this->defaultTtl, function () use ($userId) {
            $user = User::with('roles')->find($userId);
            
            if (!$user) {
                return [];
            }

            return [
                'roles' => $user->roles->pluck('role_name')->toArray(),
                'lembaga_access' => $user->roles->where('role_name', 'admin_lembaga')
                    ->pluck('lembaga_id')
                    ->filter()
                    ->toArray(),
                'is_superadmin' => $user->roles->contains('role_name', 'admin'),
                'permissions' => $this->buildUserPermissions($user),
            ];
        });
    }

    /**
     * Build detailed user permissions
     */
    private function buildUserPermissions(User $user): array
    {
        $permissions = [
            'can_manage_users' => false,
            'can_manage_lembaga' => false,
            'can_view_reports' => false,
            'can_manage_finance' => false,
            'can_view_errors' => false,
        ];

        foreach ($user->roles as $role) {
            switch ($role->role_name) {
                case 'admin':
                    $permissions = array_fill_keys(array_keys($permissions), true);
                    break;
                case 'admin_lembaga':
                    $permissions['can_view_reports'] = true;
                    $permissions['can_manage_finance'] = true;
                    break;
                case 'guru':
                    $permissions['can_view_reports'] = true;
                    break;
            }
        }

        return $permissions;
    }

    /**
     * Cache financial reports
     */
    public function getFinancialReport(int $lembagaId, string $period = 'month'): array
    {
        $cacheKey = "financial_report_{$lembagaId}_{$period}";

        return Cache::store('reports')->remember($cacheKey, $this->reportTtl, function () use ($lembagaId, $period) {
            $startDate = $this->getStartDateForPeriod($period);

            return [
                'total_tagihan' => $this->getTotalTagihan($lembagaId, $startDate),
                'total_pembayaran' => $this->getTotalPembayaran($lembagaId, $startDate),
                'pending_payments' => $this->getPendingPayments($lembagaId),
                'payment_trend' => $this->getPaymentTrend($lembagaId, $period),
                'top_paying_classes' => $this->getTopPayingClasses($lembagaId, $startDate),
            ];
        });
    }

    /**
     * Get start date for reporting period
     */
    private function getStartDateForPeriod(string $period): Carbon
    {
        switch ($period) {
            case 'week':
                return now()->startOfWeek();
            case 'month':
                return now()->startOfMonth();
            case 'quarter':
                return now()->startOfQuarter();
            case 'year':
                return now()->startOfYear();
            default:
                return now()->startOfMonth();
        }
    }

    /**
     * Get total tagihan for period
     */
    private function getTotalTagihan(int $lembagaId, Carbon $startDate): int
    {
        return Tagihan::whereHas('siswa.kelas', function ($query) use ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        })->where('created_at', '>=', $startDate)
        ->join('tagihan_details', 'tagihans.id', '=', 'tagihan_details.tagihan_id')
        ->sum('tagihan_details.jumlah');
    }

    /**
     * Get total pembayaran for period
     */
    private function getTotalPembayaran(int $lembagaId, Carbon $startDate): int
    {
        return Tagihan::whereHas('siswa.kelas', function ($query) use ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        })->where('tagihans.status', 'lunas')
        ->where('updated_at', '>=', $startDate)
        ->join('tagihan_details', 'tagihans.id', '=', 'tagihan_details.tagihan_id')
        ->sum('tagihan_details.jumlah');
    }

    /**
     * Get pending payments
     */
    private function getPendingPayments(int $lembagaId): array
    {
        return Tagihan::with('siswa')
            ->whereHas('siswa.kelas', function ($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId);
            })
            ->where('status', 'pending')
            ->orderBy('tanggal_jatuh_tempo')
            ->limit(10)
            ->get()
            ->toArray();
    }

    /**
     * Get payment trend for period
     */
    private function getPaymentTrend(int $lembagaId, string $period): array
    {
        $dateFormat = $period === 'month' ? '%Y-%m-%d' : '%Y-%m';
        
        return Tagihan::selectRaw("DATE_FORMAT(updated_at, '{$dateFormat}') as date, SUM(jumlah) as total")
            ->whereHas('siswa.kelas', function ($query) use ($lembagaId) {
                $query->where('lembaga_id', $lembagaId);
            })
            ->where('status', 'lunas')
            ->where('updated_at', '>=', $this->getStartDateForPeriod($period))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total', 'date')
            ->toArray();
    }

    /**
     * Get top paying classes
     */
    private function getTopPayingClasses(int $lembagaId, Carbon $startDate): array
    {
        return DB::table('tagihan')
            ->join('siswas', 'tagihan.siswa_id', '=', 'siswas.id')
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->where('kelas.lembaga_id', $lembagaId)
            ->where('tagihan.status', 'lunas')
            ->where('tagihan.updated_at', '>=', $startDate)
            ->select('kelas.nama_kelas', DB::raw('SUM(tagihan.jumlah) as total_payment'))
            ->groupBy('kelas.id', 'kelas.nama_kelas')
            ->orderByDesc('total_payment')
            ->limit(5)
            ->get()
            ->toArray();
    }

    /**
     * Clear cache for specific keys
     */
    public function clearCache(array $keys = []): void
    {
        if (empty($keys)) {
            Cache::flush();
            return;
        }

        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Clear all dashboard caches
     */
    public function clearDashboardCache(int $lembagaId = null): void
    {
        if ($lembagaId) {
            Cache::store('dashboard')->forget("dashboard_stats_lembaga_{$lembagaId}");
        } else {
            // Clear all dashboard cache keys
            $cacheStore = Cache::store('dashboard');
            $keys = ['dashboard_stats_global'];
            
            // Try to get all lembaga IDs to clear their caches
            try {
                $lembagaIds = \App\Models\Lembaga::pluck('id');
                foreach ($lembagaIds as $id) {
                    $keys[] = "dashboard_stats_lembaga_{$id}";
                }
            } catch (\Exception $e) {
                // Fallback if database is not available
            }
            
            foreach ($keys as $key) {
                $cacheStore->forget($key);
            }
        }
    }

    /**
     * Clear user permission cache
     */
    public function clearUserCache(int $userId): void
    {
        Cache::forget("user_permissions_{$userId}");
    }

    /**
     * Clear financial report cache
     */
    public function clearFinancialCache(int $lembagaId): void
    {
        $periods = ['week', 'month', 'quarter', 'year'];
        foreach ($periods as $period) {
            Cache::store('reports')->forget("financial_report_{$lembagaId}_{$period}");
        }
    }

    /**
     * Get cache statistics for monitoring
     */
    public function getCacheStats(): array
    {
        try {
            // Try to get Redis connection through Laravel Redis facade
            $redis = \Illuminate\Support\Facades\Redis::connection('cache');
            $info = $redis->info();
            
            return [
                'status' => 'Connected',
                'used_memory' => $info['used_memory_human'] ?? 'N/A',
                'connected_clients' => $info['connected_clients'] ?? 0,
                'total_commands_processed' => $info['total_commands_processed'] ?? 0,
                'keyspace_hits' => $info['keyspace_hits'] ?? 0,
                'keyspace_misses' => $info['keyspace_misses'] ?? 0,
                'hit_rate' => $this->calculateHitRate($info),
            ];
        } catch (\Exception $e) {
            // Fallback to basic cache testing
            return $this->getBasicCacheStats();
        }
    }

    /**
     * Get basic cache statistics when Redis is not available
     */
    private function getBasicCacheStats(): array
    {
        try {
            // Test cache functionality
            $testKey = 'cache_test_' . time();
            $testValue = 'test_value';
            
            Cache::put($testKey, $testValue, 60);
            $retrieved = Cache::get($testKey);
            Cache::forget($testKey);
            
            $isWorking = $retrieved === $testValue;
            
            return [
                'status' => $isWorking ? 'Working (File Cache)' : 'Error',
                'driver' => config('cache.default'),
                'test_result' => $isWorking ? 'PASS' : 'FAIL',
                'used_memory' => 'N/A',
                'connected_clients' => 'N/A',
                'total_commands_processed' => 'N/A',
                'keyspace_hits' => 'N/A',
                'keyspace_misses' => 'N/A',
                'hit_rate' => 'N/A',
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'Error',
                'error' => $e->getMessage(),
                'driver' => config('cache.default'),
            ];
        }
    }

    /**
     * Calculate cache hit rate
     */
    private function calculateHitRate(array $info): float
    {
        $hits = $info['keyspace_hits'] ?? 0;
        $misses = $info['keyspace_misses'] ?? 0;
        $total = $hits + $misses;

        return $total > 0 ? round(($hits / $total) * 100, 2) : 0;
    }

    /**
     * Clear cache for specific lembaga when data changes
     */
    public function clearLembagaCache(int $lembagaId): void
    {
        $keys = [
            "dashboard_stats_{$lembagaId}",
            "siswa_count_{$lembagaId}",
            "guru_count_{$lembagaId}",
            "kelas_list_{$lembagaId}",
            "lembaga_profile_{$lembagaId}",
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        Log::info('Cache cleared for lembaga', ['lembaga_id' => $lembagaId]);
    }

    /**
     * Warm up essential caches for better performance
     */
    public function warmUpCache(): void
    {
        Log::info('Starting cache warm up process');

        try {
            // Warm up active lembagas
            Cache::remember('active_lembagas', $this->defaultTtl, function () {
                return Lembaga::where('status', true)->with('yayasan')->get();
            });

            // Warm up dashboard stats for each lembaga
            $lembagas = Lembaga::where('status', true)->get();
            foreach ($lembagas as $lembaga) {
                $this->getDashboardStats($lembaga->id);
            }

            Log::info('Cache warm up completed successfully');
        } catch (\Exception $e) {
            Log::error('Cache warm up failed', ['error' => $e->getMessage()]);
        }
    }
}
