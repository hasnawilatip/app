<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ValidationErrorMiddleware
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
        $response = $next($request);

        // Check if there are validation errors in session
        if (Session::has('errors')) {
            $errors = Session::get('errors');
            
            // Log validation errors for debugging (only in development)
            if (config('app.env') === 'local') {
                \Log::info('Validation Errors:', [
                    'url' => $request->url(),
                    'method' => $request->method(),
                    'errors' => $errors->all(),
                    'input' => $request->except(['password', 'password_confirmation'])
                ]);
            }

            // Add custom CSS class to body for styling validation errors
            if ($response instanceof \Illuminate\Http\Response) {
                $content = $response->getContent();
                if (strpos($content, '<body') !== false) {
                    $content = str_replace('<body', '<body class="has-validation-errors"', $content);
                    $response->setContent($content);
                }
            }
        }

        return $response;
    }
}
