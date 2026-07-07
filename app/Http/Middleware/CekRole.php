<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        /** @var \Illuminate\Auth\AuthManager $auth */
        $auth = auth();

        // Cek login
        if (!$auth->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Belum login atau token tidak valid'
            ], 401);
        }

        /** @var \App\Models\User $user */
        $user = $auth->user();

        // Cek hak akses role
        if (!in_array($user->role, $roles)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke jalur ini.'
            ], 403);
        }

        return $next($request);
    }
}