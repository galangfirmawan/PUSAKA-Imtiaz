<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    // Menampilkan aplikasi yang dapat diakses pengguna
    public function index()
    {
        $user = Auth::user();

        // Memastikan pengguna valid dan akunnya aktif
        if (! $user instanceof User || $user->status !== 'active') {
            abort(403, 'Akun Anda tidak aktif atau tidak memiliki akses.');
        }

        // Mengambil aplikasi aktif yang diberikan kepada pengguna
        $applications = $user->applications()
            ->where('applications.status', 'active')
            ->orderBy('applications.name')
            ->get();

        return view('applications.index', compact('applications'));
    }
}
