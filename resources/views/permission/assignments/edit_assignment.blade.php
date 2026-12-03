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

                <h2>Pengaturan Permission</h2>

                <p>
                    Atur hak akses yang dimiliki oleh Role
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

        {{-- Permission Form --}}
        <form action="{{ route('permissions.assignments.permissions.update', $role->id) }}" method="POST"
            id="assignmentPermissionForm">

            @csrf
            @method('PUT')

            <div class="assignment-permission-card">

                <div class="assignment-permission-header">
                    <div>
                        <h3>Daftar Permission</h3>
                        <p>
                            Pilih hak akses yang akan diberikan kepada Role ini.
                        </p>
                    </div>

                    <span class="assignment-permission-count">
                        {{ $permissions->count() }} Permission tersedia
                    </span>
                </div>

                <div class="assignment-permission-toolbar">
                    <label class="assignment-select-all">
                        <input type="checkbox" id="selectAllPermissions">
                        <span>Pilih Semua</span>
                    </label>

                    <span id="selectedPermissionCount">
                        {{ count(old('permissions', $selectedPermissions)) }} dipilih
                    </span>
                </div>

                <div class="assignment-permission-list">

                    @forelse ($permissions as $permission)
                        <label class="assignment-permission-item">

                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                class="assignment-permission-checkbox"
                                {{ in_array($permission->id, old('permissions', $selectedPermissions)) ? 'checked' : '' }}>

                            <span class="assignment-permission-information">
                                <strong>{{ $permission->name }}</strong>
                                <small>{{ $permission->slug }}</small>

                                @if ($permission->description)
                                    <span>{{ $permission->description }}</span>
                                @endif
                            </span>

                        </label>
                    @empty
                        <div class="assignment-permission-empty">
                            <span class="material-symbols-rounded">info</span>
                            <p>
                                Belum ada Permission untuk aplikasi
                                {{ $role->application->name }}.
                            </p>
                        </div>
                    @endforelse

                </div>

                <div class="assignment-permission-footer">
                    <a href="{{ route('permissions.assignments.index') }}" class="assignment-cancel-button">
                        Batal
                    </a>

                    <button type="submit" class="assignment-save-button">
                        <span class="material-symbols-rounded">save</span>
                        Simpan Pengaturan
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
                Pengaturan Permission berhasil diperbarui.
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
