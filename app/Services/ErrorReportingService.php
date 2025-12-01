<?php

namespace App\Services;

use Throwable;
use App\Models\ErrorLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ErrorReportingService
{
    /**
     * Report error with enhanced logging and monitoring
     */
    public function reportError(Throwable $exception, array $context = []): void
    {
        try {
            $errorData = $this->prepareErrorData($exception, $context);
            
            // Log to Laravel log
            Log::error('Application Error', $errorData);
            
            // Store in database if table exists
            $this->storeErrorInDatabase($errorData);
            
            // Send alert if critical
            if ($this->isCriticalError($exception)) {
                $this->sendCriticalErrorAlert($errorData);
            }
            
            // Rate limiting for notifications
            $this->handleErrorRateLimit($exception);
            
        } catch (Throwable $e) {
            // Prevent infinite loop - just log basic info
            Log::emergency('Error reporting service failed', [
                'original_error' => $exception->getMessage(),
                'reporting_error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Prepare comprehensive error data
     */
    private function prepareErrorData(Throwable $exception, array $context): array
    {
        $request = request();
        
        return [
            'timestamp' => now()->toISOString(),
            'environment' => config('app.env'),
            'exception_class' => get_class($exception),
            'message' => $exception->getMessage(),
            'code' => $exception->getCode(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            
            // Request information
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'headers' => $this->sanitizeHeaders($request->headers->all()),
            'input' => $this->sanitizeInput($request->all()),
            
            // User context
            'user_id' => auth()->id(),
            'user_email' => auth()->user()->email ?? null,
            'user_role' => auth()->user()->role ?? null,
            
            // System information
            'memory_usage' => memory_get_usage(true),
            'memory_peak' => memory_get_peak_usage(true),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            
            // Additional context
            'context' => $context,
        ];
    }

    /**
     * Store error in database for analysis
     */
    private function storeErrorInDatabase(array $errorData): void
    {
        try {
            // Check if error_logs table exists
            if (!$this->tableExists('error_logs')) {
                return;
            }

            ErrorLog::create([
                'level' => $this->mapExceptionToLevel($errorData['exception_class']),
                'message' => substr($errorData['message'], 0, 500),
                'file' => $errorData['file'],
                'line' => $errorData['line'],
                'url' => $errorData['url'],
                'method' => $errorData['method'],
                'ip' => $errorData['ip'],
                'user_id' => $errorData['user_id'],
                'user_agent' => substr($errorData['user_agent'] ?? '', 0, 500),
                'context' => json_encode($errorData),
                'created_at' => now(),
            ]);
        } catch (Throwable $e) {
            Log::warning('Failed to store error in database', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Check if error is critical and needs immediate attention
     */
    private function isCriticalError(Throwable $exception): bool
    {
        $criticalErrors = [
            'Illuminate\Database\QueryException',
            'PDOException',
            'Symfony\Component\Debug\Exception\FatalErrorException',
            'Error', // PHP 7+ Error class
        ];

        foreach ($criticalErrors as $criticalError) {
            if ($exception instanceof $criticalError) {
                return true;
            }
        }

        // Check for critical keywords in message
        $criticalKeywords = [
            'database',
            'connection refused',
            'out of memory',
            'fatal error',
            'segmentation fault',
        ];

        $message = strtolower($exception->getMessage());
        foreach ($criticalKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Send critical error alert
     */
    private function sendCriticalErrorAlert(array $errorData): void
    {
        $cacheKey = 'critical_error_alert_' . md5($errorData['exception_class'] . $errorData['file'] . $errorData['line']);
        
        // Rate limit: only send alert every 30 minutes for same error
        if (Cache::has($cacheKey)) {
            return;
        }

        Cache::put($cacheKey, true, 30 * 60); // 30 minutes

        try {
            $adminEmails = config('app.admin_emails', []);
            if (empty($adminEmails)) {
                return;
            }

            $subject = '[CRITICAL] Error in ' . config('app.name');
            $body = "Critical error occurred:\n\n" .
                   "Exception: {$errorData['exception_class']}\n" .
                   "Message: {$errorData['message']}\n" .
                   "File: {$errorData['file']}:{$errorData['line']}\n" .
                   "URL: {$errorData['url']}\n" .
                   "Time: {$errorData['timestamp']}\n" .
                   "User: {$errorData['user_email']}\n\n" .
                   "Please check the logs for more details.";

            // Simple mail sending (you might want to use a proper mail class)
            foreach ($adminEmails as $email) {
                mail($email, $subject, $body);
            }
        } catch (Throwable $e) {
            Log::warning('Failed to send critical error alert', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle error rate limiting to prevent spam
     */
    private function handleErrorRateLimit(Throwable $exception): void
    {
        $errorKey = md5(get_class($exception) . $exception->getFile() . $exception->getLine());
        $cacheKey = 'error_rate_limit_' . $errorKey;
        
        $count = Cache::get($cacheKey, 0);
        Cache::put($cacheKey, $count + 1, 60); // 1 minute window
        
        if ($count > 10) {
            Log::warning('Error rate limit exceeded', [
                'exception_class' => get_class($exception),
                'count' => $count,
            ]);
        }
    }

    /**
     * Sanitize request headers (remove sensitive data)
     */
    private function sanitizeHeaders(array $headers): array
    {
        $sensitiveHeaders = ['authorization', 'cookie', 'x-api-key'];
        
        foreach ($sensitiveHeaders as $header) {
            if (isset($headers[$header])) {
                $headers[$header] = ['***REDACTED***'];
            }
        }
        
        return $headers;
    }

    /**
     * Sanitize request input (remove sensitive data)
     */
    private function sanitizeInput(array $input): array
    {
        $sensitiveFields = [
            'password', 'password_confirmation', 'current_password',
            'token', 'api_token', 'remember_token', 'credit_card',
            'ssn', 'social_security_number', 'bank_account',
        ];
        
        foreach ($sensitiveFields as $field) {
            if (isset($input[$field])) {
                $input[$field] = '***REDACTED***';
            }
        }
        
        return $input;
    }

    /**
     * Check if database table exists
     */
    private function tableExists(string $table): bool
    {
        try {
            return Schema::hasTable($table);
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * Get error statistics for dashboard
     */
    public function getErrorStats(int $days = 7): array
    {
        try {
            if (!$this->tableExists('error_logs')) {
                return [
                    'total_errors' => 0,
                    'unique_errors' => 0,
                    'critical_errors' => 0,
                    'error_trend' => [],
                ];
            }

            $startDate = now()->subDays($days);
            
            $totalErrors = ErrorLog::where('created_at', '>=', $startDate)->count();
            $uniqueErrors = ErrorLog::where('created_at', '>=', $startDate)
                ->distinct(['level', 'file', 'line'])
                ->count();
            
            $criticalErrors = ErrorLog::where('created_at', '>=', $startDate)
                ->whereIn('level', [
                    'error',
                    'critical',
                    'emergency',
                ])
                ->count();

            $errorTrend = ErrorLog::where('created_at', '>=', $startDate)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->pluck('count', 'date')
                ->toArray();

            return [
                'total_errors' => $totalErrors,
                'unique_errors' => $uniqueErrors,
                'critical_errors' => $criticalErrors,
                'error_trend' => $errorTrend,
            ];
        } catch (Throwable $e) {
            Log::warning('Failed to get error stats', [
                'error' => $e->getMessage(),
            ]);
            
            return [
                'total_errors' => 0,
                'unique_errors' => 0,
                'critical_errors' => 0,
                'error_trend' => [],
            ];
        }
    }

    /**
     * Map exception class to log level
     */
    private function mapExceptionToLevel(string $exceptionClass): string
    {
        $levelMap = [
            'Error' => 'error',
            'Exception' => 'error',
            'Illuminate\Database\QueryException' => 'error',
            'PDOException' => 'error',
            'Illuminate\Validation\ValidationException' => 'warning',
            'Symfony\Component\HttpKernel\Exception\NotFoundHttpException' => 'warning',
            'Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException' => 'warning',
            'Illuminate\Auth\AuthenticationException' => 'warning',
            'Illuminate\Session\TokenMismatchException' => 'warning',
        ];

        // Check for exact match first
        if (isset($levelMap[$exceptionClass])) {
            return $levelMap[$exceptionClass];
        }

        // Check for partial matches (inheritance)
        foreach ($levelMap as $className => $level) {
            if (strpos($exceptionClass, $className) !== false) {
                return $level;
            }
        }

        // Default to error if no match
        return 'error';
    }
}
