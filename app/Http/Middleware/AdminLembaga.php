<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\UserRole;
use App\Models\User;
use App\Traits\HasMultipleRoles;

class AdminLembaga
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
        
        // Get the lembaga parameter from the route
        $lembagaParam = $request->route('lembaga');
        
        // Handle both model binding and direct ID
        if ($lembagaParam instanceof \App\Models\Lembaga) {
            $lembagaId = $lembagaParam->id;
        } else {
            $lembagaId = (int) $lembagaParam;
        }
        
        // Debug logging - only in development
        if (config('app.env') === 'local') {
            \Log::info('AdminLembaga Middleware Debug', [
                'user_id' => $user->id,
                'user_name' => $user->name,
                'lembaga_param_type' => gettype($lembagaParam),
                'lembaga_param_class' => is_object($lembagaParam) ? get_class($lembagaParam) : 'not_object',
                'lembaga_id' => $lembagaId,
                'url' => $request->fullUrl()
            ]);
        }
        
        // Check user roles
        $roles = UserRole::where('user_id', $user->id)
            ->where('is_active', true)
            ->get();
            
        if (config('app.env') === 'local') {
            \Log::info('AdminLembaga: User roles', [
                'roles_count' => $roles->count(),
                'roles' => $roles->toArray()
            ]);
        }
            
        // Check if user is super admin
        if ($roles->contains('role_name', 'admin')) {
            if (config('app.env') === 'local') {
                \Log::info('AdminLembaga: Super admin access granted');
            }
            return $next($request);
        }
        
        // Check if user has admin_lembaga role for this specific lembaga
        if ($lembagaId) {
            $hasAccess = $roles->where('role_name', 'admin_lembaga')
                ->where('lembaga_id', $lembagaId)
                ->isNotEmpty();
                
            if (config('app.env') === 'local') {
                \Log::info('AdminLembaga: Lembaga access check', [
                    'has_access' => $hasAccess,
                    'looking_for_lembaga_id' => $lembagaId
                ]);
            }
                
            if ($hasAccess) {
                if (config('app.env') === 'local') {
                    \Log::info('AdminLembaga: Lembaga admin access granted');
                }
                return $next($request);
            }
        }

        \Log::error('AdminLembaga: Access denied', [
            'user_id' => $user->id,
            'lembaga_id' => $lembagaId
        ]);
        abort(403, 'Anda tidak memiliki akses ke lembaga ini.');
    }
}
