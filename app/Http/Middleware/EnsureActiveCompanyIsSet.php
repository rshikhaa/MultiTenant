<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveCompanyIsSet
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
     public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user->active_company_id) {
            return response()->json([
                'message' => 'No active company selected. Please select an active company first.'
            ], 403);
        }

        // Optional: Attach active company to request for later use
        $request->merge(['active_company_id' => $user->active_company_id]);

        return $next($request);
    }
}
