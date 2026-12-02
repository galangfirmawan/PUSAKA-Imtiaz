@extends('template')

@section('content')

    <link rel="stylesheet" href="{{ asset('assets/css/pusaka/user.css') }}">

    <div class="user-page">

        {{-- Page Header --}}
        <div class="user-page-header">
            <div>
                <h1>Data Pengguna</h1>
                <p>Kelola akun pengguna dan hak akses aplikasi PUSAKA IMTIAZ.</p>
            </div>

            <a href="{{ route('users.create') }}" class="btn-add-user">
                <span class="material-symbols-rounded">add</span>
                Tambah Pengguna
            </a>
        </div>

        {{-- User Statistics --}}
        <div class="user-summary">

            <div class="user-summary-card">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">group</span>
                </div>

                <div>
                    <span class="summary-label">Total Pengguna</span>
                    <h3>{{ $users->total() }}</h3>
                </div>
            </div>

            <div class="user-summary-card">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">person_check</span>
                </div>

                <div>
                    <span class="summary-label">Pengguna Aktif</span>
                    <h3>{{ $totalActive }}</h3>
                </div>
            </div>

            <div class="user-summary-card">
                <div class="summary-icon">
                    <span class="material-symbols-rounded">person_off</span>
                </div>

                <div>
                    <span class="summary-label">Pengguna Nonaktif</span>
                    <h3>{{ $totalInactive }}</h3>
                </div>
            </div>

        </div>

        {{-- User Table --}}
        <div class="user-card">

            <div class="user-card-header">
                <div>
                    <h2>Daftar Pengguna</h2>
                    <p>Informasi akun yang terdaftar di PUSAKA IMTIAZ.</p>
                </div>
            </div>

            <div class="user-table-wrapper">

                <table class="user-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Pengguna</th>
                            <th>Email</th>
                            <th>Status Akun</th>
                            <th>Aplikasi</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    {{ $users->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="user-identity">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>

                                        <div class="user-identity-info">
                                            <span class="user-name">
                                                {{ $user->person?->full_name ?? $user->name }}
                                            </span>

                                            <span class="user-id">
                                                ID: {{ $user->id }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    @if ($user->status === 'active')
                                        <span class="user-badge status-active">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="user-badge status-inactive">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @forelse ($user->applications as $application)
                                        <span class="user-badge application-badge">
                                            {{ $application->name }}
                                        </span>
                                    @empty
                                        <span class="user-empty">Belum ada aplikasi</span>
                                    @endforelse
                                </td>

                                <td>
                                    {{ $user->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    <div class="user-action-group">

                                        {{-- Show --}}
                                        <button type="button" class="user-action-btn show-action" title="Detail Pengguna"
                                            data-url="{{ route('users.show', $user->id) }}"
                                            onclick="openUserModal(this.dataset.url)">
                                            <span class="material-symbols-rounded">
                                                visibility
                                            </span>
                                        </button>

                                        {{-- Edit --}}
                                        <a href="{{ route('users.edit', $user->id) }}" class="user-action-btn edit-action"
                                            title="Edit Pengguna">
                                            <span class="material-symbols-rounded">
                                                edit
                                            </span>
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            class="user-delete-form">
                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                class="user-action-btn delete-action {{ !$isAdministrator ? 'disabled' : '' }}"
                                                title="{{ $isAdministrator ? 'Hapus Pengguna' : 'Khusus Administrator' }}"
                                                @disabled(!$isAdministrator)
                                                @if ($isAdministrator) onclick="openDeleteWarning(this.form)" @endif>
                                                <span class="material-symbols-rounded">
                                                    delete
                                                </span>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="user-empty-state">
                                        <span class="material-symbols-rounded">
                                            person_off
                                        </span>

                                        <h3>Belum Ada Pengguna</h3>
                                        <p>Belum ada akun pengguna yang terdaftar.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

            {{-- Pagination --}}
            @if ($users->hasPages())
                <div class="user-pagination">

                    {{-- Previous --}}
                    @if ($users->onFirstPage())
                        <span class="pagination-btn disabled">
                            <span class="material-symbols-rounded">chevron_left</span>
                        </span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" class="pagination-btn">
                            <span class="material-symbols-rounded">chevron_left</span>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                        @if ($page == $users->currentPage())
                            <span class="pagination-btn active">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="pagination-btn">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" class="pagination-btn">
                            <span class="material-symbols-rounded">chevron_right</span>
                        </a>
                    @else
                        <span class="pagination-btn disabled">
                            <span class="material-symbols-rounded">chevron_right</span>
                        </span>
                    @endif

                </div>
            @endif

        </div>

    </div>

    {{-- User Detail Modal --}}
    <div class="user-modal-overlay" id="userModal">
        <div class="user-modal-container" id="userModalContent">

            <div class="user-modal-loading">
                <span class="material-symbols-rounded">progress_activity</span>
                <p>Memuat detail pengguna...</p>
            </div>

        </div>
    </div>

    {{-- Success Alert --}}
    @if (session('success'))
        <div class="custom-alert-overlay" id="customAlert">
            <div class="custom-alert">

                <div class="custom-alert-icon success">
                    <span class="material-symbols-rounded">check</span>
                </div>

                <h3>Berhasil!</h3>

                <p>{{ session('success') }}</p>

                <button type="button" onclick="closeCustomAlert()">
                    Mengerti
                </button>

            </div>
        </div>
    @endif

    {{-- Error Alert --}}
    @if (session('error'))
        <div class="custom-alert-overlay" id="customAlert">
            <div class="custom-alert">

                <div class="custom-alert-icon error">
                    <span class="material-symbols-rounded">close</span>
                </div>

                <h3>Gagal!</h3>

                <p>{{ session('error') }}</p>

                <button type="button" onclick="closeCustomAlert()">
                    Mengerti
                </button>

            </div>
        </div>
    @endif

    {{-- Delete Warning Modal --}}
    @if ($isAdministrator)
        <div class="delete-warning-overlay" id="deleteWarningModal">
            <div class="delete-warning-modal">

                <div class="delete-warning-icon">
                    <span class="material-symbols-rounded">warning</span>
                </div>

                <span class="delete-warning-eyebrow">PERINGATAN KERAS</span>

                <h2>Hapus Akun Pengguna?</h2>

                <p class="delete-warning-message">
                    Tindakan ini akan menghapus akun pengguna secara permanen.
                    Pengguna tidak akan bisa login kembali menggunakan akun tersebut.
                    Hak akses aplikasi dan role yang terhubung dengan akun ini juga akan dihapus.
                    Data identitas, kepegawaian, santri, dan riwayat lainnya tetap dipertahankan.
                </p>

                <div class="delete-warning-notice">
                    <span class="material-symbols-rounded">error</span>

                    <p>
                        Penghapusan akun tidak dapat dibatalkan. Pastikan kamu
                        benar-benar memahami konsekuensinya sebelum melanjutkan.
                    </p>
                </div>

                <p class="delete-warning-countdown" id="deleteCountdown">
                    Silakan baca peringatan ini. Tombol konfirmasi tersedia dalam
                    <strong>
                        <span id="deleteCountdownNumber">10</span> detik
                    </strong>.
                </p>

                <div class="delete-warning-actions">

                    <button type="button" class="delete-warning-cancel" onclick="closeDeleteWarning()">
                        Batalkan
                    </button>

                    <button type="button" class="delete-warning-confirm" id="confirmDeleteButton" disabled
                        onclick="confirmDeleteUser()">
                        Saya Mengerti, Hapus Permanen
                    </button>

                </div>

            </div>
        </div>
    @endif

    {{-- User JavaScript --}}
    <script src="{{ asset('assets/js/user.js') }}"></script>

@endsection
