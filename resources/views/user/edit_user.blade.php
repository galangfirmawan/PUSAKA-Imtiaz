@extends('template')

@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/pusaka/user.css') }}">

    @php
        $selectedApplications = old('applications', $user->applications->pluck('id')->toArray());

        $selectedRoles = old('roles', $user->roles->pluck('id')->toArray());
    @endphp

    <div class="user-page user-edit-page">

        <div class="user-page-header">
            <div>
                <h1>Edit Pengguna</h1>
                <p>Perbarui informasi identitas, akun, dan hak akses pengguna.</p>
            </div>

            <a href="{{ route('users.index') }}" class="btn-back-user">
                <span class="material-symbols-rounded">arrow_back</span>
                Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="user-edit-alert">
                <span class="material-symbols-rounded">error</span>
                <div>
                    <strong>Periksa kembali data yang dimasukkan.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('users.update', $user->id) }}" method="POST" class="user-form">

            @csrf
            @method('PUT')

            {{-- Identitas Pengguna --}}
            <div class="user-form-card">

                <div class="user-form-card-header">
                    <div class="user-form-section-icon">
                        <span class="material-symbols-rounded">badge</span>
                    </div>

                    <div>
                        <h2>Identitas Pengguna</h2>
                        <p>Informasi identitas pribadi pengguna.</p>
                    </div>
                </div>

                <div class="user-form-card-body">

                    <div class="user-form-grid">

                        <div class="user-form-group">
                            <label for="full_name">Nama Lengkap <span>*</span></label>
                            <input type="text" id="full_name" name="full_name"
                                value="{{ old('full_name', $user->person?->full_name ?? $user->name) }}"
                                placeholder="Masukkan nama lengkap" required>
                            @error('full_name')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="user-form-group">
                            <label for="identity_number">NIK</label>
                            <input type="text" id="identity_number" name="identity_number"
                                value="{{ old('identity_number', $user->person?->identity_number) }}"
                                placeholder="Masukkan NIK">
                            @error('identity_number')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="user-form-group">
                            <label for="birth_date">Tanggal Lahir</label>
                            <input type="date" id="birth_date" name="birth_date"
                                value="{{ old('birth_date', $user->person?->birth_date?->format('Y-m-d')) }}">
                            @error('birth_date')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="user-form-group">
                            <label for="gender">Jenis Kelamin</label>
                            <select id="gender" name="gender">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="L" @selected(old('gender', $user->person?->gender) === 'L')>
                                    Laki-laki
                                </option>
                                <option value="P" @selected(old('gender', $user->person?->gender) === 'P')>
                                    Perempuan
                                </option>
                            </select>
                            @error('gender')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Informasi Akun --}}
            <div class="user-form-card">

                <div class="user-form-card-header">
                    <div class="user-form-section-icon">
                        <span class="material-symbols-rounded">account_circle</span>
                    </div>

                    <div>
                        <h2>Informasi Akun</h2>
                        <p>Atur email, password, dan status akun pengguna.</p>
                    </div>
                </div>

                <div class="user-form-card-body">

                    <div class="user-form-grid">

                        <div class="user-form-group">
                            <label for="email">Email <span>*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                placeholder="nama@email.com" required>
                            @error('email')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="user-form-group">
                            <label for="password">Password Baru</label>
                            <input type="password" id="password" name="password" placeholder="Kosongkan jika tidak diubah">
                            <small class="user-form-hint">
                                Isi hanya jika ingin mengganti password. Minimal 8 karakter.
                            </small>
                            @error('password')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="user-form-group">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                placeholder="Ulangi password baru">
                        </div>

                        {{-- Status Akun --}}
                        <div class="user-form-group">
                            <label for="status">Status Akun <span>*</span></label>
                            <select id="status" name="status" required>
                                <option value="active" @selected(old('status', $user->status) === 'active')>
                                    Aktif
                                </option>
                                <option value="inactive" @selected(old('status', $user->status) === 'inactive')>
                                    Nonaktif
                                </option>
                            </select>
                            @error('status')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <p class="user-form-hint">
                        Akun nonaktif tidak dapat digunakan untuk login. Data identitas, akses aplikasi, role, dan riwayat
                        pengguna tetap tersimpan.
                    </p>

                </div>
            </div>

            {{-- Akses Aplikasi --}}
            <div class="user-form-card">

                <div class="user-form-card-header">
                    <div class="user-form-section-icon">
                        <span class="material-symbols-rounded">apps</span>
                    </div>

                    <div>
                        <h2>Akses Aplikasi</h2>
                        <p>Pilih aplikasi yang dapat diakses oleh pengguna.</p>
                    </div>
                </div>

                <div class="user-form-card-body">

                    @error('applications')
                        <small class="user-form-error">{{ $message }}</small>
                    @enderror

                    <div class="user-application-list">

                        @forelse ($applications as $application)
                            <label class="user-application-option">
                                <input type="checkbox" name="applications[]" value="{{ $application->id }}"
                                    class="application-checkbox" data-application-id="{{ $application->id }}"
                                    @checked(in_array($application->id, $selectedApplications))>

                                <span class="application-option-content">
                                    <span class="application-option-name">{{ $application->name }}</span>
                                    <span class="application-option-code">{{ $application->code }}</span>
                                </span>
                            </label>
                        @empty
                            <p class="user-form-empty">Belum ada aplikasi tersedia.</p>
                        @endforelse

                    </div>

                    <div class="user-role-selection">

                        <div class="user-role-selection-header">
                            <h3>Role Pengguna</h3>
                            <p>Pilih minimal satu role untuk setiap aplikasi yang diberikan.</p>
                        </div>

                        @foreach ($applications as $application)
                            <div class="user-role-group" id="role-group-{{ $application->id }}"
                                data-application-id="{{ $application->id }}"
                                @if (!in_array($application->id, $selectedApplications)) hidden @endif>

                                <div class="user-role-group-header">
                                    <h3>{{ $application->name }}</h3>
                                    <p>Pilih role untuk aplikasi ini.</p>
                                </div>

                                <div class="user-role-list">

                                    @forelse ($application->roles as $role)
                                        <label class="user-role-option">
                                            <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                                class="role-checkbox" data-application-id="{{ $application->id }}"
                                                @checked(in_array($role->id, $selectedRoles))>

                                            <span>
                                                <strong>{{ $role->name }}</strong>
                                                <small>{{ $role->description ?? 'Tidak ada deskripsi role.' }}</small>
                                            </span>
                                        </label>
                                    @empty
                                        <p class="user-form-empty">Belum ada role untuk aplikasi ini.</p>
                                    @endforelse

                                </div>
                            </div>
                        @endforeach

                        @error('roles')
                            <small class="user-form-error">{{ $message }}</small>
                        @enderror

                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="user-form-actions">

                <a href="{{ route('users.index') }}" class="btn-cancel-user">Batal</a>

                <button type="submit" class="btn-save-user">
                    <span class="material-symbols-rounded">save</span>
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>

    <script src="{{ asset('assets/js/user.js') }}"></script>
    
@endsection
