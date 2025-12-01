<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Guru;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Berita;
use App\Models\Lembaga;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AnalyticsService
{
    protected CacheService $cache;
    protected int $cacheTtl = 1800; // 30 minutes

    public function __construct(CacheService $cache)
    {
        $this->cache = $cache;
    }

    /**
     * Get comprehensive dashboard analytics
     */
    public function getDashboardAnalytics(int $lembagaId = null): array
    {
        $cacheKey = $lembagaId 
            ? "analytics_dashboard_lembaga_{$lembagaId}" 
            : "analytics_dashboard_global";

        return Cache::store('statistics')->remember($cacheKey, $this->cacheTtl, function () use ($lembagaId) {
            return [
                'overview' => $this->getOverviewStats($lembagaId),
                'trends' => $this->getTrendAnalytics($lembagaId),
                'financial' => $this->getFinancialAnalytics($lembagaId),
                'academic' => $this->getAcademicAnalytics($lembagaId),
                'user_activity' => $this->getUserActivityAnalytics($lembagaId),
                'performance' => $this->getPerformanceMetrics($lembagaId),
            ];
        });
    }

    /**
     * Get overview statistics
     */
    private function getOverviewStats(int $lembagaId = null): array
    {
        if ($lembagaId) {
            return $this->getLembagaOverview($lembagaId);
        }

        return [
            'total_lembaga' => Lembaga::where('status', 'aktif')->count(),
            'total_siswa' => Siswa::where('status_aktif', true)->count(),
            'total_guru' => Guru::where('status', true)->count(),
            'total_kelas' => Kelas::where('status', true)->count(),
            'total_users' => User::count(),
            'growth_rate' => $this->calculateGrowthRate(),
        ];
    }

    /**
     * Get lembaga-specific overview
     */
    private function getLembagaOverview(int $lembagaId): array
    {
        $siswaCount = Siswa::whereHas('kelas', function ($query) use ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        })->where('status_aktif', true)->count();

        $guruCount = Guru::where('lembaga_id', $lembagaId)
            ->where('status', true)
            ->count();

        $kelasCount = Kelas::where('lembaga_id', $lembagaId)
            ->where('status', true)
            ->count();

        return [
            'total_siswa' => $siswaCount,
            'total_guru' => $guruCount,
            'total_kelas' => $kelasCount,
            'avg_siswa_per_kelas' => $kelasCount > 0 ? round($siswaCount / $kelasCount, 1) : 0,
            'guru_siswa_ratio' => $guruCount > 0 ? round($siswaCount / $guruCount, 1) : 0,
        ];
    }

    /**
     * Get trend analytics
     */
    private function getTrendAnalytics(int $lembagaId = null): array
    {
        $periods = ['7_days', '30_days', '90_days'];
        $trends = [];

        foreach ($periods as $period) {
            $days = (int) explode('_', $period)[0];
            $startDate = now()->subDays($days);

            $trends[$period] = [
                'siswa_registrations' => $this->getSiswaRegistrationTrend($startDate, $lembagaId),
                'berita_published' => $this->getBeritaTrend($startDate, $lembagaId),
                'payment_collections' => $this->getPaymentTrend($startDate, $lembagaId),
                'user_logins' => $this->getUserLoginTrend($startDate, $lembagaId),
            ];
        }

        return $trends;
    }

    /**
     * Get financial analytics
     */
    private function getFinancialAnalytics(int $lembagaId = null): array
    {
        $query = Tagihan::query();
        
        if ($lembagaId) {
            $query->whereHas('siswa.kelas', function ($q) use ($lembagaId) {
                $q->where('lembaga_id', $lembagaId);
            });
        }

        // Get total from tagihan_details (jumlah) joined with tagihans
        $baseQuery = clone $query;
        $totalTagihan = $baseQuery->join('tagihan_details', 'tagihans.id', '=', 'tagihan_details.tagihan_id')
                                 ->sum('tagihan_details.jumlah');
        
        // Get total lunas from pembayarans
        $totalLunas = Pembayaran::whereHas('tagihan', function($q) use ($query) {
            $q->whereIn('id', $query->pluck('id'));
        })->where('pembayarans.status', 'confirmed')->sum('jumlah_bayar');
        
        // For pending, we calculate total tagihan minus total lunas
        $totalPending = $totalTagihan - $totalLunas;

        $collectionRate = $totalTagihan > 0 ? ($totalLunas / $totalTagihan) * 100 : 0;

        return [
            'total_revenue' => $totalLunas,
            'pending_amount' => $totalPending,
            'collection_rate' => round($collectionRate, 2),
            'monthly_revenue' => $this->getMonthlyRevenue($lembagaId),
            'revenue_by_type' => $this->getRevenueByType($lembagaId),
            'top_paying_classes' => $this->getTopPayingClasses($lembagaId),
        ];
    }

    /**
     * Get academic analytics
     */
    private function getAcademicAnalytics(int $lembagaId = null): array
    {
        $kelasQuery = Kelas::query();
        
        if ($lembagaId) {
            $kelasQuery->where('lembaga_id', $lembagaId);
        }

        $kelasData = $kelasQuery->withCount('siswa')->get();
        
        $classUtilization = $kelasData->map(function ($kelas) {
            $capacity = $kelas->kapasitas ?? 30; // Default capacity
            $utilization = $capacity > 0 ? ($kelas->siswa_count / $capacity) * 100 : 0;
            
            return [
                'nama_kelas' => $kelas->nama_kelas,
                'siswa_count' => $kelas->siswa_count,
                'capacity' => $capacity,
                'utilization' => round($utilization, 1),
            ];
        });

        return [
            'class_utilization' => $classUtilization,
            'average_class_size' => round($kelasData->avg('siswa_count'), 1),
            'most_popular_classes' => $kelasData->sortByDesc('siswa_count')->take(5)->values(),
            'underutilized_classes' => $classUtilization->where('utilization', '<', 70)->values(),
        ];
    }

    /**
     * Get user activity analytics
     */
    private function getUserActivityAnalytics(int $lembagaId = null): array
    {
        $activeUsers = $this->getActiveUserCount($lembagaId);
        $loginFrequency = $this->getLoginFrequency($lembagaId);
        $roleDistribution = $this->getRoleDistribution($lembagaId);

        return [
            'active_users_today' => $activeUsers['today'],
            'active_users_week' => $activeUsers['week'],
            'active_users_month' => $activeUsers['month'],
            'login_frequency' => $loginFrequency,
            'role_distribution' => $roleDistribution,
            'peak_hours' => $this->getPeakUsageHours($lembagaId),
        ];
    }

    /**
     * Get performance metrics
     */
    private function getPerformanceMetrics(int $lembagaId = null): array
    {
        return [
            'system_health' => $this->getSystemHealth(),
            'database_stats' => $this->getDatabaseStats($lembagaId),
            'cache_performance' => $this->cache->getCacheStats(),
            'error_rate' => $this->getErrorRate(),
        ];
    }

    /**
     * Calculate growth rate
     */
    private function calculateGrowthRate(): array
    {
        $thisMonth = Siswa::whereMonth('created_at', now()->month)->count();
        $lastMonth = Siswa::whereMonth('created_at', now()->subMonth()->month)->count();
        
        $growthRate = $lastMonth > 0 ? (($thisMonth - $lastMonth) / $lastMonth) * 100 : 0;

        return [
            'current_month' => $thisMonth,
            'previous_month' => $lastMonth,
            'growth_percentage' => round($growthRate, 2),
        ];
    }

    /**
     * Get siswa registration trend
     */
    private function getSiswaRegistrationTrend(Carbon $startDate, int $lembagaId = null): array
    {
        $query = Siswa::where('created_at', '>=', $startDate);
        
        if ($lembagaId) {
            $query->whereHas('kelas', function ($q) use ($lembagaId) {
                $q->where('lembaga_id', $lembagaId);
            });
        }

        return $query->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();
    }

    /**
     * Get berita publication trend
     */
    private function getBeritaTrend(Carbon $startDate, int $lembagaId = null): array
    {
        $query = Berita::where('created_at', '>=', $startDate)
            ->where('is_published', true);
        
        if ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        }

        return $query->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();
    }

    /**
     * Get payment collection trend
     */
    private function getPaymentTrend(Carbon $startDate, int $lembagaId = null): array
    {
        $query = Pembayaran::where('created_at', '>=', $startDate)
            ->where('pembayarans.status', 'confirmed');
        
        if ($lembagaId) {
            $query->whereHas('tagihan.siswa.kelas', function ($q) use ($lembagaId) {
                $q->where('lembaga_id', $lembagaId);
            });
        }

        return $query->selectRaw('DATE(created_at) as date, SUM(jumlah_bayar) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total', 'date')
            ->toArray();
    }

    /**
     * Get user login trend (simplified - would need login tracking)
     */
    private function getUserLoginTrend(Carbon $startDate, int $lembagaId = null): array
    {
        // This would require login tracking implementation
        // For now, return mock data based on user activity
        return [];
    }

    /**
     * Get monthly revenue
     */
    private function getMonthlyRevenue(int $lembagaId = null): array
    {
        $query = Pembayaran::where('pembayarans.status', 'confirmed')
            ->whereYear('created_at', now()->year);
        
        if ($lembagaId) {
            $query->whereHas('tagihan.siswa.kelas', function ($q) use ($lembagaId) {
                $q->where('lembaga_id', $lembagaId);
            });
        }

        return $query->selectRaw('MONTH(created_at) as month, SUM(jumlah_bayar) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
    }

    /**
     * Get revenue by type
     */
    private function getRevenueByType(int $lembagaId = null): array
    {
        $query = Pembayaran::where('pembayarans.status', 'confirmed');
        
        if ($lembagaId) {
            $query->whereHas('tagihan.siswa.kelas', function ($q) use ($lembagaId) {
                $q->where('lembaga_id', $lembagaId);
            });
        }

        return $query->join('tagihans', 'pembayarans.tagihan_id', '=', 'tagihans.id')
            ->join('tagihan_details', 'tagihans.id', '=', 'tagihan_details.tagihan_id')
            ->selectRaw('tagihan_details.keterangan as nama_biaya, SUM(pembayarans.jumlah_bayar) as total')
            ->groupBy('tagihan_details.keterangan')
            ->orderByDesc('total')
            ->get()
            ->pluck('total', 'nama_biaya')
            ->toArray();
    }

    /**
     * Get top paying classes
     */
    private function getTopPayingClasses(int $lembagaId = null, int $limit = 5): array
    {
        $query = DB::table('pembayarans')
            ->join('tagihans', 'pembayarans.tagihan_id', '=', 'tagihans.id')
            ->join('siswas', 'tagihans.siswa_id', '=', 'siswas.id')
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->where('pembayarans.status', 'confirmed');
        
        if ($lembagaId) {
            $query->where('kelas.lembaga_id', $lembagaId);
        }

        return $query->select('kelas.nama_kelas', DB::raw('SUM(pembayarans.jumlah_bayar) as total_payment'))
            ->groupBy('kelas.id', 'kelas.nama_kelas')
            ->orderByDesc('total_payment')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * Get active user count
     */
    private function getActiveUserCount(int $lembagaId = null): array
    {
        // This would require user activity tracking
        // For now, return approximate data
        return [
            'today' => 0,
            'week' => 0,
            'month' => 0,
        ];
    }

    /**
     * Get login frequency
     */
    private function getLoginFrequency(int $lembagaId = null): array
    {
        // This would require login tracking
        return [];
    }

    /**
     * Get role distribution
     */
    private function getRoleDistribution(int $lembagaId = null): array
    {
        $query = DB::table('user_roles')
            ->select('role_name', DB::raw('COUNT(*) as count'))
            ->where('is_active', true);
        
        if ($lembagaId) {
            $query->where('lembaga_id', $lembagaId);
        }

        return $query->groupBy('role_name')
            ->get()
            ->pluck('count', 'role_name')
            ->toArray();
    }

    /**
     * Get peak usage hours
     */
    private function getPeakUsageHours(int $lembagaId = null): array
    {
        // This would require request/activity logging
        return [];
    }

    /**
     * Get system health metrics
     */
    private function getSystemHealth(): array
    {
        return [
            'memory_usage' => round(memory_get_usage(true) / 1024 / 1024, 2), // MB
            'peak_memory' => round(memory_get_peak_usage(true) / 1024 / 1024, 2), // MB
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'disk_space' => $this->getDiskSpace(),
        ];
    }

    /**
     * Get database statistics
     */
    private function getDatabaseStats(int $lembagaId = null): array
    {
        try {
            $tables = [
                'users' => 'User accounts',
                'lembaga' => 'Institutions',
                'siswas' => 'Students',
                'guru' => 'Teachers',
                'kelas' => 'Classes',
                'tagihan' => 'Bills',
                'berita' => 'News',
            ];

            $stats = [];
            foreach ($tables as $table => $description) {
                $count = DB::table($table)->count();
                $stats[$table] = [
                    'count' => $count,
                    'description' => $description,
                ];
            }

            return $stats;
        } catch (\Exception $e) {
            return ['error' => 'Unable to fetch database stats'];
        }
    }

    /**
     * Get error rate
     */
    private function getErrorRate(): array
    {
        try {
            if (!Schema::hasTable('error_logs')) {
                return ['status' => 'Error logging not configured'];
            }

            $totalErrors = DB::table('error_logs')
                ->where('created_at', '>=', now()->subDay())
                ->count();

            $criticalErrors = DB::table('error_logs')
                ->where('created_at', '>=', now()->subDay())
                ->whereIn('level', [
                    'critical',
                    'emergency',
                    'error',
                ])
                ->count();

            return [
                'total_errors_24h' => $totalErrors,
                'critical_errors_24h' => $criticalErrors,
                'error_rate' => $totalErrors > 0 ? round(($criticalErrors / $totalErrors) * 100, 2) : 0,
            ];
        } catch (\Exception $e) {
            return ['error' => 'Unable to calculate error rate'];
        }
    }

    /**
     * Get available disk space
     */
    private function getDiskSpace(): array
    {
        try {
            $bytes = disk_free_space(storage_path());
            $totalBytes = disk_total_space(storage_path());
            
            return [
                'free_space' => $this->formatBytes($bytes),
                'total_space' => $this->formatBytes($totalBytes),
                'usage_percentage' => round((($totalBytes - $bytes) / $totalBytes) * 100, 2),
            ];
        } catch (\Exception $e) {
            return ['error' => 'Unable to get disk space info'];
        }
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Clear analytics cache
     */
    public function clearAnalyticsCache(int $lembagaId = null): void
    {
        if ($lembagaId) {
            Cache::store('statistics')->forget("analytics_dashboard_lembaga_{$lembagaId}");
        } else {
            Cache::store('statistics')->forget("analytics_dashboard_global");
        }
    }
}
