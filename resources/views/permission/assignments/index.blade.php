@extends('template')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pusaka/assignment.css') }}">
@endpush

@section('content')
    <div class="permission-assignment-page">

        <div class="permission-assignment-header">
            <div>
                <h2>Penugasan Role</h2>
                <p>
                    Kelola hak akses Role dan penugasan Role kepada pengguna
                    berdasarkan aplikasi.
                </p>
            </div>
        </div>

        @forelse ($applications as $application)
            <section class="assignment-application-card">

                <div class="assignment-application-header">
                    <div>
                        <h3>{{ $application->name }}</h3>
                        <p>
                            {{ $application->description ?? 'Pengelolaan akses aplikasi ' . $application->name }}
                        </p>
                    </div>

                    <span class="assignment-application-code">
                        {{ $application->code }}
                    </span>
                </div>

                <div class="assignment-role-list">
                    @forelse ($application->roles as $role)
                        <div class="assignment-role-item">

                            <div class="assignment-role-information">
                                <h4>{{ $role->name }}</h4>

                                <span>{{ $role->slug }}</span>

                                <p>
                                    {{ $role->permissions_count }} Permission
                                </p>
                            </div>

                            <div class="assignment-role-actions">

                                <a href="{{ route('permissions.assignments.permissions.edit', $role->id) }}"
                                    class="assignment-action-button permission">
                                    <span class="material-symbols-rounded">verified_user</span>
                                    Atur Permission
                                </a>

                                <a href="{{ route('permissions.assignments.users.edit', $role->id) }}"
                                    class="assignment-action-button user">
                                    <span class="material-symbols-rounded">group</span>
                                    Lihat Penugasan
                                </a>

                            </div>

                        </div>
                    @empty
                        <div class="assignment-empty">
                            Belum ada Role pada aplikasi ini.
                        </div>
                    @endforelse
                </div>

            </section>
        @empty
            <div class="assignment-empty">
                Belum ada aplikasi yang tersedia.
            </div>
        @endforelse

    </div>
@endsection
