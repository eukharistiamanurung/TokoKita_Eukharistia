<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        /** @var \Illuminate\Auth\AuthManager $auth */
        $auth = auth();

        // 1. Cek apakah pengguna sudah login / membawa token Sanctum yang valid
        if (!$auth->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Belum login atau token tidak valid'
            ], 401); // Mengembalikan JSON 401 (Unauthorized), bukan redirect halaman
        }

        /** @var \App\Models\User $user */
        $user = $auth->user();

        // 2. Cek apakah role pengguna ada di dalam daftar parameter middleware
        if (!in_array($user->role, $roles)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke jalur ini.'
            ], 403); // Mengembalikan JSON 403 (Forbidden) jika role tidak sesuai
        }

        return $next($request);
    }
}