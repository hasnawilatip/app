<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\DashboardWidget;
use App\Models\AnalyticsEvent;

class DashboardController extends Controller
{
    /**
     * Get all widgets for the main dashboard
     */
    public function widgets(Request $request)
    {
        $user = $request->user();
        $dashboardType = $request->get('dashboard_type', 'main');

        // Priority: user widgets > role widgets > default widgets
        if ($user) {
            $widgets = DashboardWidget::getUserWidgets($user->id, $dashboardType);
            if ($widgets->isEmpty() && $user->role) {
                $widgets = DashboardWidget::getRoleWidgets($user->role, $dashboardType);
            }
        }
        if (empty($widgets) || $widgets->isEmpty()) {
            $widgets = DashboardWidget::getDefaultWidgets($dashboardType);
        }

        return response()->json($widgets);
    }

    /**
     * Get analytics summary for dashboard
     */
    public function analyticsSummary(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $summary = [
            'events_daily' => AnalyticsEvent::getDailyStats($startDate, $endDate),
            'top_events' => AnalyticsEvent::getTopEvents($startDate, $endDate),
        ];

        return response()->json($summary);
    }
}
