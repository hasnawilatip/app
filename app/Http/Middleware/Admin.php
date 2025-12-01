<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Admin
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
        $user = $request->user();
        
        // Allow 'admin', 'superadmin', and 'super_admin' roles
        if ($user && ($user->hasRole('admin') || $user->hasRole('superadmin') || $user->hasRole('super_admin'))) {
            return $next($request);
        }
        
        abort(403, 'Akses khusus Super Admin');
    }
}
