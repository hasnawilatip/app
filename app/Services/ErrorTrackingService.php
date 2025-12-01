<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use App\Models\ErrorLog;

class ErrorTrackingService
{
    /**
     * Track and log errors with context
     */
    public static function track(\Throwable $exception, array $context = []): void
    {
        $errorData = [
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'context' => $context,
            'user_id' => auth()->id() ?? null,
            'url' => request()->fullUrl() ?? null,
            'ip' => request()->ip() ?? null,
            'user_agent' => request()->userAgent() ?? null,
            'timestamp' => now()
        ];

        // Log to Laravel logs
        Log::error('Application Error', $errorData);

        // Store in database for tracking (optional)
        try {
            ErrorLog::create([
                'type' => get_class($exception),
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
                'context' => json_encode($context),
                'user_id' => auth()->id(),
                'url' => request()->fullUrl(),
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Silent fail if error logging fails
            Log::critical('Failed to log error to database', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Track performance issues
     */
    public static function trackSlowQuery(string $query, float $duration, array $bindings = []): void
    {
        if ($duration > 1.0) { // Log queries slower than 1 second
            Log::warning('Slow Query Detected', [
                'query' => $query,
                'duration' => $duration,
                'bindings' => $bindings,
                'url' => request()->fullUrl(),
                'user_id' => auth()->id()
            ]);
        }
    }

    /**
     * Track user activity for security monitoring
     */
    public static function trackUserActivity(string $action, array $data = []): void
    {
        Log::channel('user_activity')->info($action, [
            'user_id' => auth()->id(),
            'user_email' => auth()->user()?->email,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'data' => $data,
            'timestamp' => now()
        ]);
    }
}
