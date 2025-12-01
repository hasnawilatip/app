<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserRole;

class CheckLembaga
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
        $lembagaParam = $request->route('lembaga');
        
        // Handle both model binding and direct ID
        if ($lembagaParam instanceof \App\Models\Lembaga) {
            $lembagaId = $lembagaParam->id;
        } else {
            $lembagaId = (int) $lembagaParam;
        }

        // Debug logging
        \Log::info('CheckLembaga Middleware Debug', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'lembaga_param_type' => gettype($lembagaParam),
            'lembaga_param_class' => is_object($lembagaParam) ? get_class($lembagaParam) : 'not_object',
            'lembaga_id' => $lembagaId,
            'url' => $request->fullUrl()
        ]);

        if (!$lembagaId) {
            \Log::error('CheckLembaga: Lembaga ID is required');
            abort(400, 'Lembaga ID is required.');
        }

        // Super admin has access to all lembaga (check this first)
        $isSuperAdmin = UserRole::where('user_id', $user->id)
            ->where('role_name', 'admin')
            ->where('is_active', true)
            ->exists();

        \Log::info('CheckLembaga: Super admin check', [
            'is_super_admin' => $isSuperAdmin
        ]);

        if ($isSuperAdmin) {
            \Log::info('CheckLembaga: Super admin access granted');
            // Set current lembaga in request
            $request->merge(['current_lembaga_id' => $lembagaId]);
            return $next($request);
        }

        // Check if user has access to this specific lembaga
        $hasAccess = UserRole::where('user_id', $user->id)
            ->where('lembaga_id', $lembagaId)
            ->where('is_active', true)
            ->exists();

        \Log::info('CheckLembaga: Lembaga access check', [
            'has_access' => $hasAccess,
            'query_lembaga_id' => $lembagaId
        ]);

        if (!$hasAccess) {
            \Log::error('CheckLembaga: Access denied', [
                'user_id' => $user->id,
                'lembaga_id' => $lembagaId
            ]);
            abort(403, 'Anda tidak memiliki akses ke lembaga ini.');
        }

        \Log::info('CheckLembaga: Access granted');
        // Set current lembaga in request
        $request->merge(['current_lembaga_id' => $lembagaId]);

        return $next($request);
    }
}
