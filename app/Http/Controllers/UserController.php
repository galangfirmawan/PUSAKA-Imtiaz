<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Person;
use App\Models\Application;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Memeriksa apakah pengguna yang sedang login adalah Administrator PUSAKA
    private function isAdministrator(): bool
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return false;
        }

        return $user->isPusakaAdministrator();
    }

    // Menampilkan daftar pengguna
    public function index()
    {
        $users = User::with([
            'person',
            'applications',
            'roles',
        ])
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderByRaw('LOWER(name) ASC')
            ->paginate(10);

        $totalActive = User::where('status', 'active')->count();
        $totalInactive = User::where('status', 'inactive')->count();

        $isAdministrator = $this->isAdministrator();

        return view('user.view_user', compact(
            'users',
            'totalActive',
            'totalInactive',
            'isAdministrator'
        ));
    }

    // Menampilkan form tambah pengguna
    public function create()
    {
        $applications = Application::with('roles')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('user.create_user', compact('applications'));
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],

            'identity_number' => [
                'nullable',
                'string',
                'max:255',
                'unique:persons,identity_number',
            ],

            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', Rule::in(['L', 'P'])],

            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            'applications' => ['required', 'array', 'min:1'],
            'applications.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('applications', 'id')
                    ->where('status', 'active'),
            ],

            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => [
                'required',
                'integer',
                'distinct',
                'exists:roles,id',
            ],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'identity_number.unique' => 'NIK sudah terdaftar.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'applications.required' => 'Pilih minimal satu aplikasi.',
            'applications.*.exists' => 'Aplikasi tidak tersedia atau tidak aktif.',
            'roles.required' => 'Pilih minimal satu role.',
            'roles.*.exists' => 'Role yang dipilih tidak ditemukan.',
        ]);

        // Memastikan Role sesuai dengan aplikasi yang dipilih
        $roles = Role::whereIn('id', $validated['roles'])
            ->whereIn('application_id', $validated['applications'])
            ->get();

        if ($roles->count() !== count($validated['roles'])) {
            return back()
                ->withErrors([
                    'roles' => 'Role yang dipilih tidak sesuai dengan aplikasi.',
                ])
                ->withInput();
        }

        // Memastikan setiap aplikasi memiliki minimal satu Role
        foreach ($validated['applications'] as $applicationId) {
            if (! $roles->contains('application_id', $applicationId)) {
                return back()
                    ->withErrors([
                        'roles' => 'Setiap aplikasi harus memiliki minimal satu role.',
                    ])
                    ->withInput();
            }
        }

        // Menyimpan identitas, akun, aplikasi, dan Role
        DB::transaction(function () use ($validated, $roles) {
            $person = Person::create([
                'full_name' => $validated['full_name'],
                'identity_number' => $validated['identity_number'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'gender' => $validated['gender'] ?? null,
            ]);

            $user = User::create([
                'person_id' => $person->id,
                'name' => $person->full_name,
                'email' => $validated['email'],
                'password' => $validated['password'],
                'status' => 'active',
            ]);

            $user->applications()->sync($validated['applications']);
            $user->roles()->sync($roles->pluck('id')->all());
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Menampilkan detail pengguna
    public function show(User $user)
    {
        $user->load([
            'person',
            'applications',
            'roles.application',
        ]);

        return view('user.partials.show_user', compact('user'));
    }

    // Menampilkan form edit pengguna
    public function edit(User $user)
    {
        $user->load([
            'person',
            'applications',
            'roles',
        ]);

        $applications = Application::with('roles')
            ->where(function ($query) use ($user) {
                $query->where('status', 'active')
                    ->orWhereHas('users', function ($userQuery) use ($user) {
                        $userQuery->where('users.id', $user->id);
                    });
            })
            ->orderBy('name')
            ->get();

        return view('user.edit_user', compact('user', 'applications'));
    }

    // Memperbarui data pengguna
    public function update(Request $request, User $user)
    {
        $person = $user->person;

        if (! $person) {
            return back()
                ->withInput()
                ->withErrors([
                    'full_name' => 'Data identitas pengguna tidak ditemukan.',
                ]);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],

            'identity_number' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('persons', 'identity_number')->ignore($person->id),
            ],

            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', Rule::in(['L', 'P'])],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => ['nullable', 'string', 'min:8', 'confirmed'],

            'status' => ['required', Rule::in(['active', 'inactive'])],

            'applications' => ['required', 'array', 'min:1'],
            'applications.*' => [
                'required',
                'integer',
                'distinct',
                'exists:applications,id',
            ],

            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => [
                'required',
                'integer',
                'distinct',
                'exists:roles,id',
            ],
        ], [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'identity_number.unique' => 'NIK sudah terdaftar.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'status.required' => 'Status akun wajib dipilih.',
            'status.in' => 'Status akun tidak valid.',
            'applications.required' => 'Pilih minimal satu aplikasi.',
            'roles.required' => 'Pilih minimal satu role.',
        ]);

        // Mengambil aplikasi yang dipilih
        $selectedApplications = Application::whereIn(
            'id',
            $validated['applications']
        )->get();

        $currentApplicationIds = $user->applications()
            ->pluck('applications.id')
            ->toArray();

        // Memastikan aplikasi baru yang dipilih masih aktif
        foreach ($selectedApplications as $application) {
            if (
                $application->status !== 'active' &&
                ! in_array($application->id, $currentApplicationIds)
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'applications' => 'Aplikasi yang dipilih tidak aktif.',
                    ]);
            }
        }

        // Mengambil Role yang dipilih
        $selectedRoles = Role::whereIn(
            'id',
            $validated['roles']
        )->get();

        // Memastikan seluruh Role berasal dari aplikasi yang dipilih
        if ($selectedRoles->count() !== count($validated['roles'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'roles' => 'Role yang dipilih tidak valid.',
                ]);
        }

        foreach ($selectedRoles as $role) {
            if (! in_array($role->application_id, $validated['applications'])) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'roles' => 'Role harus sesuai dengan aplikasi yang dipilih.',
                    ]);
            }
        }

        // Memastikan setiap aplikasi memiliki minimal satu Role
        foreach ($validated['applications'] as $applicationId) {
            $roleCount = $selectedRoles
                ->where('application_id', $applicationId)
                ->count();

            if ($roleCount < 1) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'roles' => 'Setiap aplikasi harus memiliki minimal satu role.',
                    ]);
            }
        }

        // Memperbarui identitas, akun, aplikasi, dan Role
        DB::transaction(function () use ($validated, $user, $person) {
            $person->update([
                'full_name' => $validated['full_name'],
                'identity_number' => $validated['identity_number'] ?? null,
                'birth_date' => $validated['birth_date'] ?? null,
                'gender' => $validated['gender'] ?? null,
            ]);

            $userData = [
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'status' => $validated['status'],
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = $validated['password'];
            }

            $user->update($userData);

            $user->applications()->sync($validated['applications']);
            $user->roles()->sync($validated['roles']);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna secara permanen
    public function destroy(User $user)
    {
        // Hanya Administrator PUSAKA yang dapat menghapus akun
        if (! $this->isAdministrator()) {
            abort(403, 'Hanya Administrator PUSAKA yang dapat menghapus akun pengguna.');
        }

        // Mencegah pengguna menghapus akunnya sendiri
        if (Auth::user()?->getAuthIdentifier() == $user->id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Kamu tidak dapat menghapus akun yang sedang digunakan.');
        }

        // Memeriksa apakah akun yang akan dihapus adalah Administrator PUSAKA
        $targetIsAdministrator = $user->isPusakaAdministrator();

        if ($targetIsAdministrator) {
            // Menghitung jumlah Administrator khusus aplikasi PUSAKA
            $administratorCount = User::whereHas('roles', function ($query) {
                $query->where('slug', 'administrator')
                    ->whereHas('application', function ($applicationQuery) {
                        $applicationQuery->where('code', 'PUSAKA');
                    });
            })->count();

            // Mencegah penghapusan Administrator PUSAKA terakhir
            if ($administratorCount <= 1) {
                return redirect()
                    ->route('users.index')
                    ->with('error', 'Administrator PUSAKA terakhir tidak dapat dihapus.');
            }
        }

        try {
            DB::transaction(function () use ($user) {
                $user->delete();
            });

            return redirect()
                ->route('users.index')
                ->with('success', 'Akun pengguna berhasil dihapus secara permanen.');
        } catch (\Illuminate\Database\QueryException $exception) {
            return redirect()
                ->route('users.index')
                ->with(
                    'error',
                    'Akun tidak dapat dihapus karena masih digunakan oleh data atau riwayat lain.'
                );
        }
    }
}
