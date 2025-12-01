<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class AdminSecurityMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Log admin access for security audit
        $this->logAdminAccess($request, $user);

        // Check for suspicious activity patterns
        if ($this->detectSuspiciousActivity($request, $user)) {
            $this->handleSuspiciousActivity($request, $user);
            return response()->view('errors.403', [
                'message' => 'Aktivitas mencurigakan terdeteksi. Akses Anda telah diblokir sementara.',
                'error_code' => 'SUSPICIOUS_ACTIVITY'
            ], 403);
        }

        // Check session security
        if ($this->isSessionCompromised($request, $user)) {
            auth()->logout();
            return redirect()->route('login')->withErrors([
                'security' => 'Sesi Anda telah berakhir karena alasan keamanan. Silakan login kembali.'
            ]);
        }

        // Update last activity timestamp
        $this->updateLastActivity($user);

        return $next($request);
    }

    /**
     * Log admin access for security monitoring
     */
    private function logAdminAccess(Request $request, $user): void
    {
        Log::info('Admin Access', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'timestamp' => now()->toISOString(),
        ]);
    }

    /**
     * Detect suspicious activity patterns
     */
    private function detectSuspiciousActivity(Request $request, $user): bool
    {
        $userId = $user->id;
        $ip = $request->ip();
        $userAgent = $request->userAgent();

        // Check for multiple IP addresses in short time
        $ipKey = "admin_ips_{$userId}";
        $recentIps = Cache::get($ipKey, []);
        
        if (!in_array($ip, $recentIps)) {
            $recentIps[] = $ip;
            // Keep only last 3 IPs
            $recentIps = array_slice($recentIps, -3);
            Cache::put($ipKey, $recentIps, 3600); // 1 hour
            
            // Alert if more than 2 different IPs in 1 hour
            if (count($recentIps) > 2) {
                Log::warning('Multiple IP Access Detected', [
                    'user_id' => $userId,
                    'ips' => $recentIps,
                    'current_ip' => $ip,
                ]);
                return true;
            }
        }

        // Check for unusual user agent
        $userAgentKey = "admin_ua_{$userId}";
        $storedUserAgent = Cache::get($userAgentKey);
        
        if ($storedUserAgent && $storedUserAgent !== $userAgent) {
            Log::warning('User Agent Change Detected', [
                'user_id' => $userId,
                'old_ua' => $storedUserAgent,
                'new_ua' => $userAgent,
            ]);
            return true;
        }
        
        Cache::put($userAgentKey, $userAgent, 3600); // 1 hour

        // Check for rapid requests (potential bot)
        $requestKey = "admin_requests_{$userId}_{$ip}";
        $requestCount = Cache::get($requestKey, 0);
        
        if ($requestCount > 100) { // More than 100 requests per minute
            Log::warning('High Request Rate Detected', [
                'user_id' => $userId,
                'ip' => $ip,
                'request_count' => $requestCount,
            ]);
            return true;
        }
        
        Cache::put($requestKey, $requestCount + 1, 60); // 1 minute window

        return false;
    }

    /**
     * Handle suspicious activity
     */
    private function handleSuspiciousActivity(Request $request, $user): void
    {
        // Log security incident
        Log::emergency('Security Incident: Suspicious Admin Activity', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'timestamp' => now()->toISOString(),
        ]);

        // Temporarily block the IP
        $blockKey = "blocked_ip_{$request->ip()}";
        Cache::put($blockKey, true, 1800); // Block for 30 minutes

        // Optional: Send notification to admins
        $this->notifyAdministrators($user, $request);
    }

    /**
     * Check if session is compromised
     */
    private function isSessionCompromised(Request $request, $user): bool
    {
        // Check session age
        $sessionStart = session('login_timestamp');
        if ($sessionStart && (time() - $sessionStart) > 28800) { // 8 hours
            return true;
        }

        // Check if session IP changed (optional, might be too strict)
        $sessionIp = session('login_ip');
        if ($sessionIp && $sessionIp !== $request->ip()) {
            // Allow IP change but log it
            Log::info('IP Change During Session', [
                'user_id' => $user->id,
                'old_ip' => $sessionIp,
                'new_ip' => $request->ip(),
            ]);
            
            // Update session IP
            session(['login_ip' => $request->ip()]);
        }

        return false;
    }

    /**
     * Update user's last activity
     */
    private function updateLastActivity($user): void
    {
        $cacheKey = "user_activity_{$user->id}";
        Cache::put($cacheKey, now()->toISOString(), 300); // 5 minutes
    }

    /**
     * Notify administrators of security incident
     */
    private function notifyAdministrators($user, Request $request): void
    {
        try {
            $adminEmails = config('app.admin_emails', []);
            
            if (!empty($adminEmails)) {
                $subject = '[SECURITY ALERT] Suspicious Admin Activity';
                $message = "Suspicious activity detected for admin user:\n\n" .
                          "User: {$user->email}\n" .
                          "IP: {$request->ip()}\n" .
                          "Time: " . now()->toDateTimeString() . "\n" .
                          "URL: {$request->fullUrl()}\n\n" .
                          "Please investigate immediately.";

                foreach ($adminEmails as $email) {
                    mail($email, $subject, $message);
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to send security notification', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
