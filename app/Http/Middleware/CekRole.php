<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if ($request->user() && $request->user()->role === $role) {
            return $next($request);
        }

        $roleTerbaru = $request->user() ? $request->user()->role : 'guest';

        return response()->json([
            'message' => 'Akses Ditolak! Role Anda telah diubah oleh sistem.',
            'new_role' => $roleTerbaru
        ], 403);
    }
}
