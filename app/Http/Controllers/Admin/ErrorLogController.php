<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ErrorReportingService;
use App\Models\ErrorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ErrorLogController extends Controller
{
    protected ErrorReportingService $errorReporting;

    public function __construct(ErrorReportingService $errorReporting)
    {
        $this->middleware('auth');
        $this->middleware('auth.admin');
        $this->errorReporting = $errorReporting;
    }

    /**
     * Display error dashboard
     */
    public function index(Request $request)
    {
        $days = $request->get('days', 7);
        $stats = $this->errorReporting->getErrorStats($days);
        
        // Get recent errors
        $recentErrors = ErrorLog::with('user')
            ->recent($days)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Get top error types
        $topErrors = ErrorLog::recent($days)
            ->select('level', DB::raw('COUNT(*) as count'))
            ->groupBy('level')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // Get error frequency by hour
        $hourlyErrors = ErrorLog::recent($days)
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('COUNT(*) as count'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->pluck('count', 'hour')
            ->toArray();

        return view('admin.errors.index', compact(
            'stats', 'recentErrors', 'topErrors', 'hourlyErrors', 'days'
        ));
    }

    /**
     * Show specific error details
     */
    public function show(ErrorLog $errorLog)
    {
        $errorLog->load('user');
        
        // Get similar errors
        $similarErrors = ErrorLog::where('level', $errorLog->level)
            ->where('file', $errorLog->file)
            ->where('line', $errorLog->line)
            ->where('id', '!=', $errorLog->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.errors.show', compact('errorLog', 'similarErrors'));
    }

    /**
     * Delete old error logs
     */
    public function cleanup(Request $request)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365'
        ]);

        $days = $request->get('days', 30);
        $deletedCount = ErrorLog::where('created_at', '<', now()->subDays($days))->delete();

        return redirect()->route('admin.errors.index')
            ->with('success', "Berhasil menghapus {$deletedCount} log error yang lebih dari {$days} hari.");
    }

    /**
     * Mark error as resolved
     */
    public function resolve(ErrorLog $errorLog)
    {
        $errorLog->update(['resolved_at' => now()]);

        return redirect()->back()
            ->with('success', 'Error berhasil ditandai sebagai resolved.');
    }

    /**
     * Export error logs
     */
    public function export(Request $request)
    {
        $days = $request->get('days', 7);
        $errors = ErrorLog::recent($days)->get();

        $filename = 'error_logs_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($errors) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID', 'Level', 'Message', 'File', 'Line', 
                'URL', 'Method', 'IP', 'User ID', 'Created At'
            ]);

            foreach ($errors as $error) {
                fputcsv($file, [
                    $error->id,
                    $error->level,
                    $error->message,
                    $error->file,
                    $error->line,
                    $error->url,
                    $error->method,
                    $error->ip,
                    $error->user_id,
                    $error->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
