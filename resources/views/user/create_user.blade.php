@extends('template')

@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/pusaka/user.css') }}">

    <div class="user-page">

        <div class="user-page-header">
            <div>
                <h1>Tambah Pengguna</h1>
                <p>Tambahkan akun pengguna baru ke dalam PUSAKA IMTIAZ.</p>
            </div>

            <a href="{{ route('users.index') }}" class="btn-back-user">
                <span class="material-symbols-rounded">arrow_back</span>
                Kembali
            </a>
        </div>

        <form action="{{ route('users.store') }}" method="POST" class="user-form">
            @csrf

            {{-- Identity Information --}}
            <div class="user-form-card">

                <div class="user-form-card-header">
                    <div class="user-form-section-icon">
                        <span class="material-symbols-rounded">person</span>
                    </div>

                    <div>
                        <h2>Informasi Identitas</h2>
                        <p>Masukkan informasi identitas pribadi pengguna.</p>
                    </div>
                </div>

                <div class="user-form-card-body">

                    <div class="user-form-group">
                        <label for="full_name">Nama Lengkap <span>*</span></label>
                        <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}"
                            placeholder="Masukkan nama lengkap" required>
                        @error('full_name')
                            <small class="user-form-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="user-form-grid">

                        <div class="user-form-group">
                            <label for="identity_number">NIK</label>
                            <input type="text" id="identity_number" name="identity_number"
                                value="{{ old('identity_number') }}" placeholder="Masukkan NIK" maxlength="16">
                            @error('identity_number')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="user-form-group">
                            <label for="birth_date">Tanggal Lahir</label>
                            <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}">
                            @error('birth_date')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="user-form-group">
                            <label for="gender">Jenis Kelamin</label>
                            <select id="gender" name="gender">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="L" @selected(old('gender') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('gender') === 'P')>Perempuan</option>
                            </select>
                            @error('gender')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Account Information --}}
            <div class="user-form-card">

                <div class="user-form-card-header">
                    <div class="user-form-section-icon">
                        <span class="material-symbols-rounded">account_circle</span>
                    </div>

                    <div>
                        <h2>Informasi Akun</h2>
                        <p>Tentukan email dan kata sandi untuk login pengguna.</p>
                    </div>
                </div>

                <div class="user-form-card-body">

                    <div class="user-form-group">
                        <label for="email">Email <span>*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="contoh@imtiaz.or.id" required>
                        @error('email')
                            <small class="user-form-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="user-form-grid">

                        <div class="user-form-group">
                            <label for="password">Password <span>*</span></label>
                            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                            @error('password')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="user-form-group">
                            <label for="password_confirmation">Konfirmasi Password <span>*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                placeholder="Ulangi password" required>
                        </div>

                    </div>

                    <p class="user-form-hint">
                        Akun baru akan otomatis memiliki status aktif. Gunakan password yang kuat dan berikan informasi
                        login kepada pengguna secara aman.
                    </p>

                </div>
            </div>

            {{-- Application Access --}}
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
                                    class="application-checkbox" data-application="{{ $application->id }}"
                                    @checked(in_array($application->id, old('applications', [])))>

                                <span class="application-option-content">
                                    <span class="application-option-name">{{ $application->name }}</span>
                                    <span class="application-option-code">{{ $application->code }}</span>
                                </span>
                            </label>
                        @empty
                            <p class="user-form-empty">Belum ada aplikasi yang tersedia.</p>
                        @endforelse

                    </div>

                    @foreach ($applications as $application)
                        <div class="user-role-group" data-role-application="{{ $application->id }}" hidden>

                            <div class="user-role-group-header">
                                <h3>Role {{ $application->name }}</h3>
                                <p>Pilih role yang diberikan kepada pengguna.</p>
                            </div>

                            @error('roles')
                                <small class="user-form-error">{{ $message }}</small>
                            @enderror

                            <div class="user-role-list">

                                @forelse ($application->roles as $role)
                                    <label class="user-role-option">
                                        <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                            class="role-checkbox" data-role-application="{{ $application->id }}"
                                            @checked(in_array($role->id, old('roles', [])))>

                                        <span>
                                            <strong>{{ $role->name }}</strong>
                                            @if ($role->description)
                                                <small>{{ $role->description }}</small>
                                            @endif
                                        </span>
                                    </label>
                                @empty
                                    <p class="user-form-empty">Belum ada role untuk aplikasi ini.</p>
                                @endforelse

                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

            {{-- Form Actions --}}
            <div class="user-form-actions">
                <a href="{{ route('users.index') }}" class="btn-cancel-user">Batal</a>

                <button type="submit" class="btn-save-user">
                    <span class="material-symbols-rounded">save</span>
                    Simpan Pengguna
                </button>
            </div>

        </form>
    </div>

    <script src="{{ asset('assets/js/user.js') }}"></script>
    
@endsection
