<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        // Memastikan pengguna sudah login
        if (! $user instanceof User) {
            abort(401);
        }

        // Memastikan akun pengguna masih aktif
        if ($user->status !== 'active') {
            abort(403, 'Akun Anda sudah tidak aktif.');
        }

        // Memeriksa Permission khusus aplikasi PUSAKA
        if (! $user->hasPusakaPermission($permission)) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
