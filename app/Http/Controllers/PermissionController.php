<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PermissionController extends Controller
{
    // Menampilkan halaman utama Hak Akses
    public function index()
    {
        return view('permission.index');
    }
}
