<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserRole;

class Guru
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
        
        // Check if user has guru role
        $hasGuruRole = UserRole::where('user_id', $user->id)
            ->where('role_name', 'guru')
            ->where('is_active', true)
            ->exists();

        if (!$hasGuruRole) {
            abort(403, 'Unauthorized. Teacher access required.');
        }

        return $next($request);
    }
}
