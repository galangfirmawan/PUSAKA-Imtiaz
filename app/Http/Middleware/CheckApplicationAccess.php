<?php

namespace App\Http\Middleware;

use App\Models\Application;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApplicationAccess
{
    public function handle(
        Request $request,
        Closure $next,
        string $applicationCode
    ): Response {

        $user = $request->user();

        // Memastikan pengguna sudah login
        if (! $user instanceof User) {
            abort(401);
        }

        // Memastikan akun pengguna masih aktif
        if ($user->status !== 'active') {
            abort(403, 'Akun Anda sudah tidak aktif.');
        }

        // Mengambil aplikasi berdasarkan kode
        $application = Application::where('code', $applicationCode)
            ->where('status', 'active')
            ->first();

        // Memastikan aplikasi tersedia dan aktif
        if (! $application) {
            abort(404, 'Aplikasi tidak ditemukan atau tidak aktif.');
        }

        // Memastikan pengguna memiliki akses ke aplikasi
        $hasAccess = $user->applications()
            ->where('applications.id', $application->id)
            ->exists();

        if (! $hasAccess) {
            abort(403, 'Anda tidak memiliki akses ke aplikasi ini.');
        }

        return $next($request);
    }
}
