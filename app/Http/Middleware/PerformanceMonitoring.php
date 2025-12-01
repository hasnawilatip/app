<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\ErrorTrackingService;

class PerformanceMonitoring
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $startTime = microtime(true);
        $startMemory = memory_get_usage(true);

        $response = $next($request);

        $endTime = microtime(true);
        $endMemory = memory_get_usage(true);
        
        $duration = $endTime - $startTime;
        $memoryUsed = $endMemory - $startMemory;

        // Log slow requests (>2 seconds)
        if ($duration > 2.0) {
            Log::warning('Slow Request Detected', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'duration' => round($duration, 3) . 's',
                'memory_used' => $this->formatBytes($memoryUsed),
                'user_id' => auth()->id(),
                'ip' => $request->ip(),
                'status_code' => $response->getStatusCode()
            ]);
        }

        // Log high memory usage (>50MB)
        if ($memoryUsed > 50 * 1024 * 1024) {
            Log::warning('High Memory Usage Detected', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'memory_used' => $this->formatBytes($memoryUsed),
                'duration' => round($duration, 3) . 's',
                'user_id' => auth()->id()
            ]);
        }

        // Add performance headers for debugging
        if (config('app.debug')) {
            $response->headers->set('X-Response-Time', round($duration * 1000, 2) . 'ms');
            $response->headers->set('X-Memory-Usage', $this->formatBytes($memoryUsed));
        }

        return $response;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $size, int $precision = 2): string
    {
        $base = log($size, 1024);
        $suffixes = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        return round(pow(1024, $base - floor($base)), $precision) . ' ' . $suffixes[floor($base)];
    }
}
