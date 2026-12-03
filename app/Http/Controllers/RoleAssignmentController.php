<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RoleAssignmentController extends Controller
{
    // Menampilkan halaman utama Penugasan Role
    public function index()
    {
        $applications = Application::with([
            'roles' => function ($query) {
                $query->withCount('permissions')
                    ->withCount('users')
                    ->orderBy('name');
            }
        ])
            ->orderBy('name')
            ->get();

        return view('permission.assignments.index', compact(
            'applications'
        ));
    }

    // Menampilkan Form Pengaturan Permission pada Role
    public function editPermissions(Role $role)
    {
        $role->load('application');

        $permissions = $role->application
            ->permissions()
            ->orderBy('name')
            ->get();

        $selectedPermissions = $role->permissions()
            ->pluck('permissions.id')
            ->toArray();

        return view('permission.assignments.edit_assignment', compact(
            'role',
            'permissions',
            'selectedPermissions'
        ));
    }

    // Menyimpan Pengaturan Permission pada Role
    public function updatePermissions(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],

            'permissions.*' => [
                'integer',
                'distinct',
                Rule::exists('permissions', 'id')
                    ->where('application_id', $role->application_id),
            ],
        ], [
            'permissions.*.exists' => 'Permission yang dipilih tidak valid untuk aplikasi Role ini.',
            'permissions.*.distinct' => 'Permission tidak boleh dipilih lebih dari satu kali.',
        ]);

        $role->permissions()->sync(
            $validated['permissions'] ?? []
        );

        return redirect()
            ->route('permissions.assignments.permissions.edit', $role->id)
            ->with('success', 'Permission Role berhasil diperbarui.');
    }

    // Menampilkan Pengguna untuk Penugasan Role
    public function editUsers(Role $role)
    {
        $role->load('application');

        $users = User::with('person')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $selectedUsers = $role->users()
            ->pluck('users.id')
            ->toArray();

        return view('permission.assignments.edit_user_assignment', compact(
            'role',
            'users',
            'selectedUsers'
        ));
    }

    // Menyimpan Penugasan Role kepada Pengguna
    public function updateUsers(Request $request, Role $role)
    {
        $validated = $request->validate([
            'users' => ['nullable', 'array'],

            'users.*' => [
                'integer',
                'distinct',
                'exists:users,id',
            ],
        ], [
            'users.*.exists' => 'Pengguna yang dipilih tidak valid.',
            'users.*.distinct' => 'Pengguna tidak boleh dipilih lebih dari satu kali.',
        ]);

        $userIds = $validated['users'] ?? [];

        // Memastikan hanya pengguna aktif yang dapat diberikan Role
        $activeUserIds = User::where('status', 'active')
            ->whereIn('id', $userIds)
            ->pluck('id')
            ->toArray();

        if (count($activeUserIds) !== count($userIds)) {
            return back()
                ->withErrors([
                    'users' => 'Hanya pengguna dengan akun aktif yang dapat diberikan Role.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($role, $activeUserIds) {

            // Mengambil daftar pengguna sebelum penugasan diperbarui
            $previousUserIds = $role->users()
                ->pluck('users.id')
                ->toArray();

            // Menyimpan Penugasan Role
            $role->users()->sync($activeUserIds);

            // Memberikan Akses Aplikasi kepada Pengguna
            foreach ($activeUserIds as $userId) {
                $user = User::findOrFail($userId);

                $user->applications()->syncWithoutDetaching([
                    $role->application_id,
                ]);
            }

            // Mengambil pengguna yang dilepas dari Role
            $removedUserIds = array_diff(
                $previousUserIds,
                $activeUserIds
            );

            foreach ($removedUserIds as $userId) {
                $user = User::find($userId);

                if (! $user) {
                    continue;
                }

                // Memeriksa apakah pengguna masih memiliki Role lain pada aplikasi yang sama
                $hasOtherRole = $user->roles()
                    ->where('application_id', $role->application_id)
                    ->exists();

                // Mencabut Akses Aplikasi jika tidak memiliki Role lain
                if (! $hasOtherRole) {
                    $user->applications()->detach(
                        $role->application_id
                    );
                }
            }
        });

        return redirect()
            ->route('permissions.assignments.users.edit', $role->id)
            ->with('success', 'Penugasan Role dan akses aplikasi berhasil diperbarui.');
    }
}
