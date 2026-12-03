<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    // Menampilkan halaman utama Hak Akses
    public function index()
    {
        return view('permission.index');
    }

    // Menampilkan daftar Permission
    public function items()
    {
        $permissions = Permission::with('application')
            ->withCount('roles')
            ->orderBy('application_id')
            ->orderBy('name')
            ->paginate(10);

        return view('permission.permissions.index', compact('permissions'));
    }

    // Menampilkan Form Tambah Permission
    public function create()
    {
        $applications = Application::orderBy('name')->get();

        return view('permission.permissions.create_permission', compact('applications'));
    }

    // Menyimpan Permission Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'application_id' => ['required', 'exists:applications,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('permissions', 'slug')
                    ->where('application_id', $request->application_id),
            ],
            'description' => ['nullable', 'string'],
        ], [
            'application_id.required' => 'Aplikasi wajib dipilih.',
            'application_id.exists' => 'Aplikasi yang dipilih tidak valid.',
            'name.required' => 'Nama Permission wajib diisi.',
            'slug.required' => 'Slug Permission wajib diisi.',
            'slug.unique' => 'Slug tersebut sudah digunakan pada aplikasi ini.',
        ]);

        Permission::create($validated);

        return redirect()
            ->route('permissions.items.index')
            ->with('success', 'Permission berhasil ditambahkan.');
    }

    // Menampilkan Form Edit Permission
    public function edit(Permission $permission)
    {
        $applications = Application::orderBy('name')->get();

        return view('permission.permissions.edit_permission', compact(
            'permission',
            'applications'
        ));
    }

    // Memperbarui Permission
    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'application_id' => ['required', 'exists:applications,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('permissions', 'slug')
                    ->where('application_id', $request->application_id)
                    ->ignore($permission->id),
            ],
            'description' => ['nullable', 'string'],
        ], [
            'application_id.required' => 'Aplikasi wajib dipilih.',
            'application_id.exists' => 'Aplikasi yang dipilih tidak valid.',
            'name.required' => 'Nama Permission wajib diisi.',
            'slug.required' => 'Slug Permission wajib diisi.',
            'slug.unique' => 'Slug tersebut sudah digunakan pada aplikasi ini.',
        ]);

        $permission->update($validated);

        return redirect()
            ->route('permissions.items.index')
            ->with('success', 'Permission berhasil diperbarui.');
    }

    // Menghapus Permission
    public function destroy(Permission $permission)
    {
        // Memeriksa apakah Permission masih digunakan oleh Role
        if ($permission->roles()->exists()) {
            return redirect()
                ->route('permissions.items.index')
                ->with(
                    'error',
                    'Permission tidak dapat dihapus karena masih digunakan oleh Role. Lepaskan Permission dari Role terlebih dahulu.'
                );
        }

        // Menghapus Permission
        $permission->delete();

        return redirect()
            ->route('permissions.items.index')
            ->with('success', 'Permission berhasil dihapus.');
    }
}
