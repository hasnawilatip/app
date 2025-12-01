<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Guru;

class GuruMiddleware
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
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->withErrors([
                'access' => 'Anda harus login terlebih dahulu.'
            ]);
        }

        $user = auth()->user();
        
        // Simple check: Allow any user with 'guru' in email
        if (strpos($user->email, 'guru') !== false) {
            return $next($request);
        }
        
        // If not guru email, deny access
        return redirect()->route('homepage')->withErrors([
            'access' => 'Anda tidak memiliki akses sebagai guru.'
        ]);
    }
}
