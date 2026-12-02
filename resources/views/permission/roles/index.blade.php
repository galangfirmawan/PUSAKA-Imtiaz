@extends('template')

@section('title', 'Daftar Role')
@section('page-title', 'Pengelolaan Role')
@section('breadcrumb', 'Hak Akses / Role')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pusaka/role.css') }}">
@endpush

@section('content')

    <div class="role-page">

        {{-- Page Header --}}
        <div class="role-page-header">
            <div class="role-page-heading">
                <div>
                    <h2>Pengelolaan Role</h2>
                    <p>
                        Kelola peran pengguna berdasarkan aplikasi
                        yang tersedia di PUSAKA IMTIAZ.
                    </p>
                </div>

                <a href="{{ route('permissions.roles.create') }}" class="role-add-button">
                    <span class="material-symbols-rounded">add</span>
                    Tambah Role
                </a>
            </div>

            {{-- Breadcrumb Navigation --}}
            <div class="role-back-navigation">
                <a href="{{ route('permissions.index') }}">
                    Hak Akses
                </a>

                <span class="material-symbols-rounded">chevron_right</span>

                <span>Role</span>
            </div>
        </div>

        {{-- Role Summary --}}
        <div class="role-summary">
            <div class="role-summary-card">
                <div class="role-summary-icon">
                    <span class="material-symbols-rounded">admin_panel_settings</span>
                </div>

                <div>
                    <span>Total Role</span>
                    <strong>{{ $roles->total() }}</strong>
                </div>
            </div>

            <div class="role-summary-card">
                <div class="role-summary-icon">
                    <span class="material-symbols-rounded">apps</span>
                </div>

                <div>
                    <span>Halaman Saat Ini</span>
                    <strong>{{ $roles->currentPage() }} / {{ $roles->lastPage() }}</strong>
                </div>
            </div>
        </div>

        {{-- Role Table --}}
        <div class="role-table-container">

            <div class="role-table-header">
                <div>
                    <h3>Daftar Role</h3>
                    <p>Seluruh role yang terdaftar pada aplikasi.</p>
                </div>
            </div>

            <div class="role-table-responsive">
                <table class="role-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Role</th>
                            <th>Slug</th>
                            <th>Aplikasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($roles as $role)
                            <tr>
                                <td>
                                    {{ $roles->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>{{ $role->name }}</strong>
                                </td>

                                <td>
                                    <span class="role-slug">
                                        {{ $role->slug }}
                                    </span>
                                </td>

                                <td>
                                    <span class="role-application">
                                        {{ $role->application->name }}
                                    </span>
                                </td>

                                <td>
                                    <div class="role-action-group">

                                        {{-- Tombol Detail --}}
                                        <button type="button" class="role-action-button" title="Detail"
                                            onclick="openRoleDetail('roleDetail{{ $role->id }}')">
                                            <span class="material-symbols-rounded">visibility</span>
                                        </button>

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('permissions.roles.edit', $role->id) }}"
                                            class="role-action-button" title="Edit">
                                            <span class="material-symbols-rounded">edit</span>
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <button type="button" class="role-action-button delete" title="Hapus"
                                            onclick="openRoleDelete('roleDelete{{ $role->id }}')">
                                            <span class="material-symbols-rounded">delete</span>
                                        </button>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="role-empty">
                                    Belum ada data role yang tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Custom Pagination --}}
            @if ($roles->hasPages())
                <div class="role-pagination">

                    <a href="{{ $roles->previousPageUrl() ?? '#' }}"
                        class="role-pagination-button {{ $roles->onFirstPage() ? 'disabled' : '' }}"
                        aria-label="Halaman sebelumnya">

                        <span class="material-symbols-rounded">chevron_left</span>
                    </a>

                    @foreach ($roles->getUrlRange(1, $roles->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="role-pagination-button {{ $roles->currentPage() == $page ? 'active' : '' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $roles->nextPageUrl() ?? '#' }}"
                        class="role-pagination-button {{ !$roles->hasMorePages() ? 'disabled' : '' }}"
                        aria-label="Halaman selanjutnya">

                        <span class="material-symbols-rounded">chevron_right</span>
                    </a>

                </div>
            @endif

        </div>

    </div>

    {{-- Role Detail Modals --}}
    @foreach ($roles as $role)
        <div class="role-detail-overlay" id="roleDetail{{ $role->id }}">

            <div class="role-detail-modal">

                {{-- Modal Header --}}
                <div class="role-detail-header">
                    <div>
                        <h3>Detail Role</h3>
                        <p>Informasi lengkap role yang terdaftar di PUSAKA.</p>
                    </div>

                    <button type="button" class="role-detail-close" title="Tutup"
                        onclick="closeRoleDetail('roleDetail{{ $role->id }}')">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="role-detail-body">

                    <div class="role-detail-item">
                        <span>ID Role</span>
                        <strong>#{{ $role->id }}</strong>
                    </div>

                    <div class="role-detail-item">
                        <span>Nama Role</span>
                        <strong>{{ $role->name }}</strong>
                    </div>

                    <div class="role-detail-item">
                        <span>Slug</span>
                        <strong>
                            <span class="role-slug">{{ $role->slug }}</span>
                        </strong>
                    </div>

                    <div class="role-detail-item">
                        <span>Aplikasi</span>
                        <strong>{{ $role->application->name }}</strong>
                    </div>

                    <div class="role-detail-item full">
                        <span>Deskripsi</span>
                        <p>{{ $role->description ?: 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <div class="role-detail-item">
                        <span>Tanggal Dibuat</span>
                        <strong>
                            {{ $role->created_at?->format('d M Y, H:i') ?? '-' }}
                        </strong>
                    </div>

                    <div class="role-detail-item">
                        <span>Terakhir Diperbarui</span>
                        <strong>
                            {{ $role->updated_at?->format('d M Y, H:i') ?? '-' }}
                        </strong>
                    </div>

                </div>

                {{-- Modal Footer --}}
                <div class="role-detail-footer">
                    <button type="button" class="role-detail-button"
                        onclick="closeRoleDetail('roleDetail{{ $role->id }}')">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    @endforeach

    {{-- Role Delete Forms --}}
    @foreach ($roles as $role)
        <form action="{{ route('permissions.roles.destroy', $role->id) }}" method="POST"
            id="roleDeleteForm{{ $role->id }}" class="role-delete-form">

            @csrf
            @method('DELETE')

        </form>
    @endforeach


    {{-- Role Delete Modals --}}
    @foreach ($roles as $role)
        <div class="role-delete-overlay" id="roleDelete{{ $role->id }}">

            <div class="role-delete-modal">

                {{-- Modal Header --}}
                <div class="role-delete-header">
                    <div class="role-delete-icon">
                        <span class="material-symbols-rounded">delete</span>
                    </div>

                    <button type="button" class="role-delete-close" title="Tutup"
                        onclick="closeRoleDelete('roleDelete{{ $role->id }}')">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="role-delete-body">

                    <h3>Hapus Role?</h3>

                    <p>
                        Apakah kamu yakin ingin menghapus Role berikut?
                    </p>

                    <div class="role-delete-information">

                        <div class="role-delete-information-item">
                            <span>Nama Role</span>
                            <strong>{{ $role->name }}</strong>
                        </div>

                        <div class="role-delete-information-item">
                            <span>Aplikasi</span>
                            <strong>{{ $role->application->name }}</strong>
                        </div>

                        <div class="role-delete-information-item">
                            <span>Pengguna</span>
                            <strong>{{ $role->users_count }} Pengguna</strong>
                        </div>

                        <div class="role-delete-information-item">
                            <span>Permission</span>
                            <strong>{{ $role->permissions_count }} Permission</strong>
                        </div>

                    </div>

                    <p class="role-delete-warning">
                        Role yang dihapus tidak dapat dikembalikan.
                        Relasi permission pada Role ini juga akan dihapus.
                    </p>

                </div>

                {{-- Modal Footer --}}
                <div class="role-delete-footer">

                    <button type="button" class="role-delete-cancel"
                        onclick="closeRoleDelete('roleDelete{{ $role->id }}')">
                        Batal
                    </button>

                    <button type="button" class="role-delete-confirm {{ $role->users_count > 0 ? 'disabled' : '' }}"
                        onclick="{{ $role->users_count > 0 ? '' : "submitRoleDelete('roleDelete{$role->id}')" }}"
                        {{ $role->users_count > 0 ? 'disabled' : '' }}>
                        Ya, Hapus
                    </button>

                </div>

            </div>
        </div>
    @endforeach


    {{-- Success Notification Modal --}}
    @if (session('success'))
        <div class="alert-modal-overlay" id="successModal">
            <div class="alert-modal">

                <div class="alert-modal-icon success">
                    <span class="material-symbols-rounded">check</span>
                </div>

                <h3>Berhasil!</h3>

                <p>{{ session('success') }}</p>

                <button type="button" class="alert-modal-button" onclick="closeSuccessModal()">
                    OK
                </button>

            </div>
        </div>
    @endif

    {{-- Error Notification Modal --}}
    @if (session('error'))
        <div class="alert-modal-overlay" id="errorModal">
            <div class="alert-modal">

                <div class="alert-modal-icon error">
                    <span class="material-symbols-rounded">close</span>
                </div>

                <h3>Penghapusan Ditolak</h3>

                <p>{{ session('error') }}</p>

                <button type="button" class="alert-modal-button" onclick="closeErrorModal()">
                    Mengerti
                </button>

            </div>
        </div>
    @endif

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/role.js') }}"></script>
@endpush
