@extends('template')

@section('title', 'Hak Akses')
@section('page-title', 'Hak Akses')
@section('breadcrumb', 'Hak Akses')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pusaka/permission.css') }}">
@endpush

@section('content')

    <div class="permission-page">

        {{-- Page Introduction --}}
        <div class="permission-intro">
            <div class="permission-intro-content">
                <h2>Pengelolaan Hak Akses</h2>
                <p>
                    Kelola peran, izin, dan penugasan akses pengguna
                    pada seluruh aplikasi PUSAKA IMTIAZ.
                </p>
            </div>
        </div>

        {{-- Access Management Menu --}}
        <div class="permission-section">

            <div class="permission-section-header">
                <div>
                    <h3>Manajemen Akses</h3>
                    <p>Pilih pengelolaan yang ingin kamu lakukan.</p>
                </div>
            </div>

            <div class="permission-grid">

                {{-- Role Management --}}
                <a href="{{ route('permissions.roles.index') }}" class="permission-card">
                    <div class="permission-card-icon role-icon">
                        <span class="material-symbols-rounded">admin_panel_settings</span>
                    </div>

                    <div class="permission-card-content">
                        <h4>Role</h4>
                        <p>
                            Kelola peran pengguna pada setiap aplikasi,
                            seperti Administrator, IT, Ustadz, dan Musyrif.
                        </p>
                    </div>

                    <div class="permission-card-footer">
                        <span>Kelola Role</span>
                        <span class="material-symbols-rounded">arrow_forward</span>
                    </div>
                </a>

                {{-- Permission Management --}}
                <a href="{{ route('permissions.items.index') }}" class="permission-card">
                    <div class="permission-card-icon permission-icon">
                        <span class="material-symbols-rounded">verified_user</span>
                    </div>

                    <div class="permission-card-content">
                        <h4>Permission</h4>
                        <p>
                            Kelola daftar izin yang menentukan kemampuan
                            pengguna dalam mengakses fitur aplikasi.
                        </p>
                    </div>

                    <div class="permission-card-footer">
                        <span>Kelola Permission</span>
                        <span class="material-symbols-rounded">arrow_forward</span>
                    </div>
                </a>

                {{-- Role Assignment --}}
                <a href="{{ route('permissions.assignments.index') }}" class="permission-card">
                    <div class="permission-card-icon assignment-icon">
                        <span class="material-symbols-rounded">assignment_ind</span>
                    </div>

                    <div class="permission-card-content">
                        <h4>Penugasan Role</h4>
                        <p>
                            Atur dan kelola role yang diberikan kepada
                            setiap pengguna sesuai kebutuhan aplikasi.
                        </p>
                    </div>

                    <div class="permission-card-footer">
                        <span>Kelola Penugasan</span>
                        <span class="material-symbols-rounded">arrow_forward</span>
                    </div>
                </a>

            </div>
        </div>

        {{-- Information --}}
        <div class="permission-information">
            <div class="permission-information-icon">
                <span class="material-symbols-rounded">info</span>
            </div>

            <div class="permission-information-content">
                <h4>Informasi Pengelolaan Akses</h4>
                <p>
                    Setiap aplikasi memiliki role dan permission masing-masing.
                    Pengaturan hak akses dilakukan secara terpusat melalui
                    PUSAKA IMTIAZ untuk menjaga konsistensi pengelolaan pengguna.
                </p>
            </div>
        </div>

    </div>

@endsection
