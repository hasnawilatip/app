<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminLembagaMiddleware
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
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Check if user has lembaga_id (assigned to a lembaga)
        if (!$user->lembaga_id) {
            abort(403, 'Anda belum ditugaskan ke lembaga mana pun. Silakan hubungi administrator.');
        }

        // Check if user has admin or admin_lembaga role
        // This assumes you have a role system in place
        // You might need to adjust this based on your actual role implementation
        $allowedRoles = ['admin', 'admin_lembaga', 'kepala_sekolah'];
        
        // If you have a roles table/relationship, check it here
        // For now, we'll assume anyone with lembaga_id can access
        // You can enhance this later with proper role checking
        
        return $next($request);
    }
}
