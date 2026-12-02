<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    // Menampilkan daftar role
    public function index()
    {
        $roles = Role::with(['application'])
            ->withCount(['users', 'permissions'])
            ->orderBy('application_id')
            ->orderBy('name')
            ->paginate(10);

        return view('permission.roles.index', compact('roles'));
    }

    // Menampilkan form tambah role
    public function create()
    {
        $applications = Application::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('permission.roles.create_role', compact('applications'));
    }

    // Menyimpan role baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'application_id' => [
                'required',
                'integer',
                'exists:applications,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'application_id.required' => 'Aplikasi wajib dipilih.',
            'application_id.exists' => 'Aplikasi yang dipilih tidak valid.',
            'name.required' => 'Nama role wajib diisi.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.regex' => 'Slug hanya boleh menggunakan huruf kecil, angka, dan tanda hubung.',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);

        $request->validate([
            'slug' => [
                Rule::unique('roles', 'slug')
                    ->where('application_id', $validated['application_id']),
            ],
        ], [
            'slug.unique' => 'Slug tersebut sudah digunakan pada aplikasi yang dipilih.',
        ]);

        Role::create($validated);

        return redirect()
            ->route('permissions.roles.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    // Menampilkan Form Edit Role
    public function edit(Role $role)
    {
        $applications = Application::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('permission.roles.edit_role', compact(
            'role',
            'applications'
        ));
    }

    // Memproses Update Role
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'application_id' => [
                'required',
                'integer',
                'exists:applications,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('roles', 'slug')
                    ->where('application_id', $request->application_id)
                    ->ignore($role->id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'application_id.required' => 'Aplikasi wajib dipilih.',
            'application_id.exists' => 'Aplikasi yang dipilih tidak valid.',
            'name.required' => 'Nama role wajib diisi.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.regex' => 'Slug hanya boleh menggunakan huruf kecil, angka, dan tanda hubung.',
            'slug.unique' => 'Slug tersebut sudah digunakan pada aplikasi yang dipilih.',
        ]);

        $role->update($validated);

        return redirect()
            ->route('permissions.roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }


    // Menghapus Role
    public function destroy(Role $role)
    {
        // Memeriksa apakah Role masih digunakan oleh pengguna
        if ($role->users()->exists()) {
            return redirect()
                ->route('permissions.roles.index')
                ->with(
                    'error',
                    'Role tidak dapat dihapus karena masih digunakan oleh pengguna. Pindahkan pengguna ke Role lain terlebih dahulu.'
                );
        }

        // Menghapus Role
        $role->delete();

        return redirect()
            ->route('permissions.roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
