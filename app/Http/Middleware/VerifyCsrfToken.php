<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Support\Facades\Log;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'api/*', // API routes typically use token-based auth
        'webhook/*', // External webhook endpoints
        'callbacks/*', // Payment gateway callbacks
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, \Closure $next)
    {
        try {
            return parent::handle($request, $next);
        } catch (\Illuminate\Session\TokenMismatchException $e) {
            // Log CSRF token mismatch for security monitoring
            Log::warning('CSRF Token Mismatch', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'user_id' => auth()->id(),
                'referer' => $request->header('referer'),
                'timestamp' => now()->toISOString(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token CSRF tidak valid. Silakan refresh halaman dan coba lagi.',
                    'error_code' => 'CSRF_TOKEN_MISMATCH'
                ], 419);
            }

            return redirect()->back()
                ->withErrors(['csrf' => 'Token keamanan tidak valid. Silakan coba lagi.'])
                ->withInput($request->except(['_token', 'password', 'password_confirmation']));
        }
    }

    /**
     * Determine if the session and input CSRF tokens match.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function tokensMatch($request)
    {
        // Custom token validation logic if needed
        $token = $this->getTokenFromRequest($request);
        $sessionToken = $request->session()->token();

        if (!$token || !$sessionToken) {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }

    /**
     * Add additional headers for CSRF protection
     */
    protected function addCookieToResponse($request, $response)
    {
        $response = parent::addCookieToResponse($request, $response);
        
        // Add security headers related to CSRF
        $response->headers->set('X-CSRF-Protection', 'enabled');
        
        return $response;
    }
}
