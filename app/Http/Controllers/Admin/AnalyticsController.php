<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class AnalyticsController extends Controller
{
    protected AnalyticsService $analytics;
    protected CacheService $cache;

    public function __construct(AnalyticsService $analytics, CacheService $cache)
    {
        $this->middleware('auth');
        $this->middleware('throttle:reports');
        $this->analytics = $analytics;
        $this->cache = $cache;
    }

    /**
     * Display analytics dashboard
     */
    public function index(Request $request)
    {
        $lembagaId = $this->getLembagaId($request);
        $period = $request->get('period', '30_days');
        
        $analyticsData = $this->analytics->getDashboardAnalytics($lembagaId);
        $cacheStats = $this->cache->getCacheStats();
        
        return view('admin.analytics.index', compact(
            'analyticsData', 
            'cacheStats', 
            'period',
            'lembagaId'
        ));
    }

    /**
     * Get financial reports
     */
    public function financial(Request $request)
    {
        $lembagaId = $this->getLembagaId($request);
        $period = $request->get('period', 'month');
        
        $financialData = $this->cache->getFinancialReport($lembagaId, $period);
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $financialData,
            ]);
        }
        
        return view('admin.analytics.financial', compact('financialData', 'period', 'lembagaId'));
    }

    /**
     * Get academic analytics
     */
    public function academic(Request $request)
    {
        $lembagaId = $this->getLembagaId($request);
        $analyticsData = $this->analytics->getDashboardAnalytics($lembagaId);
        
        $academicData = $analyticsData['academic'] ?? [];
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $academicData,
            ]);
        }
        
        return view('admin.analytics.academic', compact('academicData', 'lembagaId'));
    }

    /**
     * Get user activity analytics
     */
    public function userActivity(Request $request)
    {
        $lembagaId = $this->getLembagaId($request);
        $analyticsData = $this->analytics->getDashboardAnalytics($lembagaId);
        
        $activityData = $analyticsData['user_activity'] ?? [];
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $activityData,
            ]);
        }
        
        return view('admin.analytics.user-activity', compact('activityData', 'lembagaId'));
    }

    /**
     * Get system performance metrics
     */
    public function performance(Request $request)
    {
        $lembagaId = $this->getLembagaId($request);
        $analyticsData = $this->analytics->getDashboardAnalytics($lembagaId);
        
        $performanceData = $analyticsData['performance'] ?? [];
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $performanceData,
            ]);
        }
        
        return view('admin.analytics.performance', compact('performanceData'));
    }

    /**
     * Export analytics data
     */
    public function export(Request $request)
    {
        $request->validate([
            'type' => 'required|in:overview,financial,academic,user_activity,performance',
            'format' => 'required|in:csv,json,pdf',
            'period' => 'nullable|in:7_days,30_days,90_days',
        ]);

        $lembagaId = $this->getLembagaId($request);
        $type = $request->get('type');
        $format = $request->get('format');
        
        $analyticsData = $this->analytics->getDashboardAnalytics($lembagaId);
        $data = $analyticsData[$type] ?? [];
        
        switch ($format) {
            case 'csv':
                return $this->exportToCsv($data, $type);
            case 'json':
                return $this->exportToJson($data, $type);
            case 'pdf':
                return $this->exportToPdf($data, $type, $lembagaId);
            default:
                return redirect()->back()->withErrors(['format' => 'Format tidak didukung']);
        }
    }

    /**
     * Clear analytics cache
     */
    public function clearCache(Request $request)
    {
        $lembagaId = $this->getLembagaId($request);
        
        $this->analytics->clearAnalyticsCache($lembagaId);
        $this->cache->clearDashboardCache($lembagaId);
        
        if ($lembagaId) {
            $this->cache->clearFinancialCache($lembagaId);
        }
        
        return redirect()->back()->with('success', 'Cache analytics berhasil dibersihkan');
    }

    /**
     * Get real-time metrics (for AJAX updates)
     */
    public function realtime(Request $request)
    {
        $lembagaId = $this->getLembagaId($request);
        
        // Get lightweight real-time data (not cached)
        $realtimeData = [
            'timestamp' => now()->toISOString(),
            'active_sessions' => $this->getActiveSessionCount(),
            'cache_hit_rate' => $this->getCacheHitRate(),
            'memory_usage' => round(memory_get_usage(true) / 1024 / 1024, 2),
            'recent_errors' => $this->getRecentErrorCount(),
        ];
        
        return response()->json([
            'success' => true,
            'data' => $realtimeData,
        ]);
    }

    /**
     * Generate analytics summary report
     */
    public function summary(Request $request)
    {
        $lembagaId = $this->getLembagaId($request);
        $period = $request->get('period', '30_days');
        
        $analyticsData = $this->analytics->getDashboardAnalytics($lembagaId);
        
        $summary = [
            'period' => $period,
            'generated_at' => now()->toDateTimeString(),
            'lembaga_id' => $lembagaId,
            'key_metrics' => [
                'total_users' => $analyticsData['overview']['total_users'] ?? 0,
                'revenue_trend' => $this->calculateRevenueTrend($analyticsData),
                'growth_rate' => $this->calculateGrowthRate($analyticsData),
                'system_health' => $this->getSystemHealthScore($analyticsData),
            ],
            'recommendations' => $this->generateRecommendations($analyticsData),
        ];
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $summary,
            ]);
        }
        
        return view('admin.analytics.summary', compact('summary', 'analyticsData'));
    }

    /**
     * Get lembaga ID based on user permissions
     */
    private function getLembagaId(Request $request): ?int
    {
        $user = auth()->user();
        
        // If user is superadmin, they can view all or specific lembaga
        if ($this->isSuperAdmin($user)) {
            return $request->get('lembaga_id') ? (int) $request->get('lembaga_id') : null;
        }
        
        // If user is admin_lembaga, they can only view their assigned lembaga
        $userRole = \App\Models\UserRole::where('user_id', $user->id)
            ->where('role_name', 'admin_lembaga')
            ->where('is_active', true)
            ->first();
        
        return $userRole ? $userRole->lembaga_id : null;
    }

    /**
     * Check if user is superadmin
     */
    private function isSuperAdmin($user): bool
    {
        return \App\Models\UserRole::where('user_id', $user->id)
            ->where('role_name', 'admin')
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Export data to CSV
     */
    private function exportToCsv(array $data, string $type)
    {
        $filename = "analytics_{$type}_" . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];
        
        return Response::stream(function () use ($data) {
            $handle = fopen('php://output', 'w');
            
            // Write CSV headers based on data structure
            if (!empty($data)) {
                $headers = array_keys(is_array(reset($data)) ? reset($data) : $data);
                fputcsv($handle, $headers);
                
                // Write data rows
                foreach ($data as $row) {
                    fputcsv($handle, is_array($row) ? $row : [$row]);
                }
            }
            
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Export data to JSON
     */
    private function exportToJson(array $data, string $type)
    {
        $filename = "analytics_{$type}_" . now()->format('Y-m-d_H-i-s') . '.json';
        
        return response()->json($data)
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }

    /**
     * Export data to PDF
     */
    private function exportToPdf(array $data, string $type, ?int $lembagaId)
    {
        // This would require a PDF library like DomPDF or TCPDF
        // For now, return a simple text response
        $filename = "analytics_{$type}_" . now()->format('Y-m-d_H-i-s') . '.txt';
        
        $content = "Analytics Report - " . ucfirst($type) . "\n";
        $content .= "Generated: " . now()->toDateTimeString() . "\n";
        $content .= "Lembaga ID: " . ($lembagaId ?? 'All') . "\n\n";
        $content .= print_r($data, true);
        
        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }

    /**
     * Get active session count
     */
    private function getActiveSessionCount(): int
    {
        try {
            return \DB::table('sessions')->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get cache hit rate
     */
    private function getCacheHitRate(): float
    {
        $stats = $this->cache->getCacheStats();
        return is_numeric($stats['hit_rate']) ? (float) $stats['hit_rate'] : 0.0;
    }

    /**
     * Get recent error count
     */
    private function getRecentErrorCount(): int
    {
        try {
            if (!\Schema::hasTable('error_logs')) {
                return 0;
            }
            
            return \DB::table('error_logs')
                ->where('created_at', '>=', now()->subHour())
                ->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Calculate revenue trend
     */
    private function calculateRevenueTrend(array $analyticsData): string
    {
        $financial = $analyticsData['financial'] ?? [];
        $monthlyRevenue = $financial['monthly_revenue'] ?? [];
        
        if (count($monthlyRevenue) < 2) {
            return 'insufficient_data';
        }
        
        $values = array_values($monthlyRevenue);
        $current = end($values);
        $previous = prev($values);
        
        if ($previous == 0) {
            return 'new';
        }
        
        $changePercent = (($current - $previous) / $previous) * 100;
        
        if ($changePercent > 10) {
            return 'increasing';
        } elseif ($changePercent < -10) {
            return 'decreasing';
        } else {
            return 'stable';
        }
    }

    /**
     * Calculate growth rate
     */
    private function calculateGrowthRate(array $analyticsData): float
    {
        $overview = $analyticsData['overview'] ?? [];
        return $overview['growth_rate']['growth_percentage'] ?? 0;
    }

    /**
     * Get system health score
     */
    private function getSystemHealthScore(array $analyticsData): string
    {
        $performance = $analyticsData['performance'] ?? [];
        $errorRate = $performance['error_rate']['error_rate'] ?? 0;
        $cacheHitRate = $this->getCacheHitRate();
        
        if ($errorRate < 1 && $cacheHitRate > 80) {
            return 'excellent';
        } elseif ($errorRate < 5 && $cacheHitRate > 60) {
            return 'good';
        } elseif ($errorRate < 10 && $cacheHitRate > 40) {
            return 'fair';
        } else {
            return 'poor';
        }
    }

    /**
     * Generate recommendations based on analytics
     */
    private function generateRecommendations(array $analyticsData): array
    {
        $recommendations = [];
        
        $financial = $analyticsData['financial'] ?? [];
        $academic = $analyticsData['academic'] ?? [];
        $performance = $analyticsData['performance'] ?? [];
        
        // Financial recommendations
        if (isset($financial['collection_rate']) && $financial['collection_rate'] < 80) {
            $recommendations[] = [
                'type' => 'financial',
                'priority' => 'high',
                'message' => 'Collection rate rendah (' . $financial['collection_rate'] . '%). Perlu meningkatkan follow-up pembayaran.',
            ];
        }
        
        // Academic recommendations
        if (isset($academic['average_class_size']) && $academic['average_class_size'] > 35) {
            $recommendations[] = [
                'type' => 'academic',
                'priority' => 'medium',
                'message' => 'Ukuran kelas rata-rata tinggi (' . $academic['average_class_size'] . '). Pertimbangkan menambah kelas baru.',
            ];
        }
        
        // Performance recommendations
        $cacheHitRate = $this->getCacheHitRate();
        if ($cacheHitRate < 60) {
            $recommendations[] = [
                'type' => 'performance',
                'priority' => 'medium',
                'message' => 'Cache hit rate rendah (' . $cacheHitRate . '%). Optimalkan strategi caching.',
            ];
        }
        
        return $recommendations;
    }
}
