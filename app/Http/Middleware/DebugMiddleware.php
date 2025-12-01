<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DebugMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Only log in development environment
        if (config('app.env') === 'local') {
            $user = auth()->user();
            $lembagaId = $request->route('lembaga');
            
            Log::info('DebugMiddleware - Request Details:', [
                'url' => $request->fullUrl(),
                'user_id' => $user ? $user->id : null,
                'user_name' => $user ? $user->name : null,
                'lembaga_id' => $lembagaId,
                'route_name' => $request->route() ? $request->route()->getName() : null,
                'middlewares' => $request->route() ? $request->route()->middleware() : null
            ]);
            
            if ($user) {
                $roles = \App\Models\UserRole::where('user_id', $user->id)
                    ->where('is_active', true)
                    ->get();
                    
                Log::info('DebugMiddleware - User Roles:', [
                    'roles' => $roles->toArray()
                ]);
            }
        }
        
        return $next($request);
    }
}
