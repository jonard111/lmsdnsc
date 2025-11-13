<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        
        // Normalize role comparison
        $userRole = strtolower($user->role);
        $requiredRole = strtolower($role);
        
        // Handle "head librarian" vs "head" mapping
        if ($requiredRole === 'head' && $userRole === 'head librarian') {
            return $next($request);
        }
        
        // Handle "library assistant" vs "assistant" mapping
        if ($requiredRole === 'assistant' && $userRole === 'library assistant') {
            return $next($request);
        }
        
        if ($userRole !== $requiredRole) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
