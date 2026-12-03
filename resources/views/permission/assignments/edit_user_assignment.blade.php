@extends('template')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pusaka/assignment.css') }}">
@endpush

@section('content')
    <div class="assignment-edit-page">

        {{-- Page Header --}}
        <div class="assignment-edit-header">
            <div>
                <a href="{{ route('permissions.assignments.index') }}" class="assignment-back-button">
                    <span class="material-symbols-rounded">arrow_back</span>
                    Kembali ke Penugasan Role
                </a>

                <h2>Penugasan Pengguna</h2>

                <p>
                    Tentukan pengguna yang mendapatkan Role
                    <strong>{{ $role->name }}</strong>.
                </p>
            </div>
        </div>

        {{-- Role Information --}}
        <div class="assignment-role-summary">
            <div class="assignment-role-summary-icon">
                <span class="material-symbols-rounded">admin_panel_settings</span>
            </div>

            <div class="assignment-role-summary-content">
                <span>Role yang dikelola</span>
                <h3>{{ $role->name }}</h3>
                <p>
                    Aplikasi: {{ $role->application->name }}
                    <span>•</span>
                    Slug: {{ $role->slug }}
                </p>
            </div>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="assignment-alert error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- User Assignment Form --}}
        <form action="{{ route('permissions.assignments.users.update', $role->id) }}" method="POST"
            id="assignmentUserForm">

            @csrf
            @method('PUT')

            <div class="assignment-permission-card">

                <div class="assignment-permission-header">
                    <div>
                        <h3>Daftar Pengguna</h3>
                        <p>
                            Pilih pengguna aktif yang akan diberikan Role ini.
                        </p>
                    </div>

                    <span class="assignment-permission-count">
                        {{ $users->count() }} Pengguna tersedia
                    </span>
                </div>

                {{-- Toolbar --}}
                <div class="assignment-permission-toolbar">
                    <label class="assignment-select-all">
                        <input type="checkbox" id="selectAllUsers">
                        <span>Pilih Semua</span>
                    </label>

                    <span id="selectedUserCount">
                        {{ count(old('users', $selectedUsers)) }} dipilih
                    </span>
                </div>

                {{-- User List --}}
                <div class="assignment-permission-list">

                    @forelse ($users as $user)
                        <label class="assignment-permission-item">

                            <input type="checkbox" name="users[]" value="{{ $user->id }}"
                                class="assignment-user-checkbox"
                                {{ in_array($user->id, old('users', $selectedUsers)) ? 'checked' : '' }}>

                            <span class="assignment-permission-information">
                                <strong>{{ $user->name }}</strong>

                                <small>{{ $user->email }}</small>

                                <span>
                                    {{ $user->person?->identity_number ?? 'Nomor identitas belum tersedia' }}
                                </span>
                            </span>

                        </label>
                    @empty
                        <div class="assignment-permission-empty">
                            <span class="material-symbols-rounded">info</span>
                            <p>
                                Belum ada pengguna aktif yang tersedia.
                            </p>
                        </div>
                    @endforelse

                </div>

                {{-- Footer --}}
                <div class="assignment-permission-footer">
                    <a href="{{ route('permissions.assignments.index') }}" class="assignment-cancel-button">
                        Batal
                    </a>

                    <button type="submit" class="assignment-save-button">
                        <span class="material-symbols-rounded">save</span>
                        Simpan Penugasan
                    </button>
                </div>

            </div>
        </form>

    </div>

    {{-- Success Popup --}}
    <div class="assignment-popup-overlay" id="assignmentSuccessPopup" data-message="{{ session('success') }}"
        aria-hidden="true">
        <div class="assignment-popup">

            <div class="assignment-popup-icon">
                <span class="material-symbols-rounded">check</span>
            </div>

            <h3>Berhasil!</h3>

            <p id="assignmentPopupMessage">
                Penugasan Role berhasil diperbarui.
            </p>

            <button type="button" class="assignment-popup-button" id="closeAssignmentPopup">
                Mengerti
            </button>

        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/assignment.js') }}"></script>
@endpush
