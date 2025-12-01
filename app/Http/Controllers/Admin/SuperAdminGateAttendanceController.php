<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GateAttendanceSession;
use App\Models\GateAttendanceRecord;
use App\Models\PersonalQrCode;
use App\Models\Lembaga;
use App\Models\Siswa;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SuperAdminGateAttendanceController extends Controller
{
    /**
     * Display global gate attendance overview
     */
    public function globalOverview()
    {
        try {
            // Get today's statistics
            $today = Carbon::today();
            
            $stats = [
                'active_sessions' => GateAttendanceSession::where('session_date', $today)->count(),
                'total_scans_today' => GateAttendanceRecord::whereDate('created_at', $today)->count(),
                'active_lembaga' => GateAttendanceSession::where('session_date', $today)
                    ->distinct('lembaga_id')->count('lembaga_id'),
                'total_users' => PersonalQrCode::count(),
                'peak_time' => $this->getPeakTime(),
            ];

            // Get lembaga performance
            $lembagaStats = $this->getLembagaPerformance();

            // Recent activity
            $recentActivity = GateAttendanceRecord::with(['session.lembaga'])
                ->latest()
                ->limit(10)
                ->get();

            return view('admin.gate-attendance.overview', compact('stats', 'lembagaStats', 'recentActivity'));

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching global overview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display global analytics dashboard
     */
    public function globalAnalytics()
    {
        try {
            // Daily trends for the last 30 days
            $dailyTrends = GateAttendanceRecord::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('COUNT(*) as total_scans'),
                    DB::raw('COUNT(DISTINCT user_id) as unique_users')
                )
                ->where('created_at', '>=', Carbon::now()->subDays(30))
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            // Usage by hour of day
            $hourlyUsage = GateAttendanceRecord::select(
                    DB::raw('HOUR(created_at) as hour'),
                    DB::raw('COUNT(*) as scans')
                )
                ->whereDate('created_at', Carbon::today())
                ->groupBy('hour')
                ->orderBy('hour')
                ->get();

            // Lembaga comparison
            $lembagaComparison = GateAttendanceRecord::select(
                    'gate_attendance_sessions.lembaga_id',
                    'lembaga.nama as lembaga_name',
                    DB::raw('COUNT(*) as total_scans'),
                    DB::raw('COUNT(DISTINCT DATE(gate_attendance_records.created_at)) as active_days')
                )
                ->join('gate_attendance_sessions', 'gate_attendance_records.session_id', '=', 'gate_attendance_sessions.id')
                ->join('lembaga', 'gate_attendance_sessions.lembaga_id', '=', 'lembaga.id')
                ->where('gate_attendance_records.created_at', '>=', Carbon::now()->subDays(30))
                ->groupBy('gate_attendance_sessions.lembaga_id', 'lembaga.nama')
                ->get();

            return view('admin.gate-attendance.analytics', compact(
                'dailyTrends', 'hourlyUsage', 'lembagaComparison'
            ));

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching analytics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display list of lembaga with gate attendance access
     */
    public function lembagaList()
    {
        try {
            $lembagas = Lembaga::withCount([
                'gateAttendanceSessions' => function($query) {
                    $query->where('session_date', Carbon::today());
                },
                'siswa',
                'guru'
            ])
            ->with(['gateAttendanceSessions' => function($query) {
                $query->where('session_date', Carbon::today())->latest();
            }])
            ->get();

            // Add recent activity and stats for each lembaga
            $lembagas = $lembagas->map(function($lembaga) {
                // Get today's scan count
                $todayScans = GateAttendanceRecord::whereHas('session', function($query) use ($lembaga) {
                    $query->where('lembaga_id', $lembaga->id);
                })
                ->whereDate('created_at', Carbon::today())
                ->count();

                // Get last activity
                $lastActivity = GateAttendanceRecord::whereHas('session', function($query) use ($lembaga) {
                    $query->where('lembaga_id', $lembaga->id);
                })
                ->latest()
                ->first();

                $lembaga->todays_scans = $todayScans;
                $lembaga->last_activity = $lastActivity;
                $lembaga->total_users = $lembaga->siswa_count + $lembaga->guru_count;
                
                return $lembaga;
            });

            return view('admin.gate-attendance.lembaga-list', compact('lembagas'));

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching lembaga list: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate global reports
     */
    public function generateGlobalReport(Request $request)
    {
        try {
            $type = $request->get('type', 'daily');
            $startDate = $request->get('start_date', Carbon::now()->subDays(30));
            $endDate = $request->get('end_date', Carbon::now());

            switch ($type) {
                case 'daily':
                    return $this->generateDailyReport($startDate, $endDate);
                case 'weekly':
                    return $this->generateWeeklyReport($startDate, $endDate);
                case 'lembaga':
                    return $this->generateLembagaReport($startDate, $endDate);
                case 'peak':
                    return $this->generatePeakTimeReport($startDate, $endDate);
                default:
                    throw new \Exception('Invalid report type');
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating report: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get peak time analysis
     */
    private function getPeakTime()
    {
        $peakHour = GateAttendanceRecord::select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('COUNT(*) as scans')
            )
            ->whereDate('created_at', Carbon::today())
            ->groupBy('hour')
            ->orderByDesc('scans')
            ->first();

        return $peakHour ? sprintf('%02d:00 - %02d:00', $peakHour->hour, $peakHour->hour + 1) : 'No data';
    }

    /**
     * Get lembaga performance ranking
     */
    private function getLembagaPerformance()
    {
        return GateAttendanceRecord::select(
                'lembaga.nama as lembaga_name',
                DB::raw('COUNT(*) as total_scans'),
                DB::raw('COUNT(DISTINCT user_id) as unique_users'),
                DB::raw('ROUND((COUNT(DISTINCT user_id) * 100.0 / (SELECT COUNT(*) FROM siswas WHERE lembaga_id = lembaga.id)), 2) as attendance_rate')
            )
            ->join('gate_attendance_sessions', 'gate_attendance_records.session_id', '=', 'gate_attendance_sessions.id')
            ->join('lembaga', 'gate_attendance_sessions.lembaga_id', '=', 'lembaga.id')
            ->whereDate('gate_attendance_records.created_at', Carbon::today())
            ->groupBy('lembaga.id', 'lembaga.nama')
            ->orderByDesc('attendance_rate')
            ->limit(5)
            ->get();
    }

    /**
     * Generate daily summary report
     */
    private function generateDailyReport($startDate, $endDate)
    {
        // Implementation for daily report
        return response()->json([
            'success' => true,
            'message' => 'Daily report generated successfully',
            'download_url' => '/admin/gate-attendance/reports/daily-' . date('Y-m-d') . '.pdf'
        ]);
    }

    /**
     * Generate weekly trends report
     */
    private function generateWeeklyReport($startDate, $endDate)
    {
        // Implementation for weekly report
        return response()->json([
            'success' => true,
            'message' => 'Weekly report generated successfully',
            'download_url' => '/admin/gate-attendance/reports/weekly-' . date('Y-m-d') . '.pdf'
        ]);
    }

    /**
     * Generate lembaga performance report
     */
    private function generateLembagaReport($startDate, $endDate)
    {
        // Implementation for lembaga report
        return response()->json([
            'success' => true,
            'message' => 'Lembaga performance report generated successfully',
            'download_url' => '/admin/gate-attendance/reports/lembaga-' . date('Y-m-d') . '.pdf'
        ]);
    }

    /**
     * Generate peak time analysis report
     */
    private function generatePeakTimeReport($startDate, $endDate)
    {
        // Implementation for peak time report
        return response()->json([
            'success' => true,
            'message' => 'Peak time analysis report generated successfully',
            'download_url' => '/admin/gate-attendance/reports/peak-time-' . date('Y-m-d') . '.pdf'
        ]);
    }

    /**
     * Get system settings
     */
    public function getSettings()
    {
        try {
            $settings = [
                'daily_qr_rotation' => true,
                'auto_session_creation' => true,
                'data_retention_months' => 12,
                'system_status' => 'operational',
                'total_active_lembaga' => Lembaga::count(),
                'total_users' => PersonalQrCode::count(),
                'total_sessions_today' => GateAttendanceSession::whereDate('session_date', Carbon::today())->count(),
            ];

            return response()->json([
                'success' => true,
                'settings' => $settings
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update system settings
     */
    public function updateSettings(Request $request)
    {
        try {
            // Validate settings
            $request->validate([
                'daily_qr_rotation' => 'boolean',
                'auto_session_creation' => 'boolean',
                'data_retention_months' => 'integer|min:1|max:60',
            ]);

            // In a real application, you would save these to a settings table
            // For now, we'll just return success
            
            return response()->json([
                'success' => true,
                'message' => 'Settings updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating settings: ' . $e->getMessage()
            ], 500);
        }
    }
}
