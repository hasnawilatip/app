<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserRole;

class WaliMuridMiddleware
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
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Check if user has wali_murid role
        $hasWaliRole = UserRole::where('user_id', $user->id)
            ->where('role_name', 'wali_murid')
            ->where('is_active', true)
            ->exists();

        if (!$hasWaliRole) {
            abort(403, 'Unauthorized. Parent access required.');
        }

        return $next($request);
    }
}
