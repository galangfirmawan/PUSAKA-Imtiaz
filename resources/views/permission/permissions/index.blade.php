@extends('template')

@section('title', 'Daftar Permission')
@section('page-title', 'Pengelolaan Permission')
@section('breadcrumb', 'Hak Akses / Permission')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pusaka/permission.css') }}">
@endpush

@section('content')

    <div class="permission-list-page">

        {{-- Page Header --}}
        <div class="permission-list-header">
            <div class="permission-list-heading">
                <div>
                    <h2>Pengelolaan Permission</h2>
                    <p>
                        Kelola hak akses yang tersedia berdasarkan aplikasi
                        di PUSAKA IMTIAZ.
                    </p>
                </div>
            </div>

            {{-- Breadcrumb Navigation --}}
            <div class="permission-list-back">
                <a href="{{ route('permissions.index') }}">Hak Akses</a>
                <span class="material-symbols-rounded">chevron_right</span>
                <span>Permission</span>
            </div>
        </div>

        {{-- Permission Summary --}}
        <div class="permission-list-summary">

            <div class="permission-list-summary-card">
                <div class="permission-list-summary-icon">
                    <span class="material-symbols-rounded">key</span>
                </div>

                <div>
                    <span>Total Permission</span>
                    <strong>{{ $permissions->total() }}</strong>
                </div>
            </div>

            <div class="permission-list-summary-card">
                <div class="permission-list-summary-icon">
                    <span class="material-symbols-rounded">apps</span>
                </div>

                <div>
                    <span>Halaman Saat Ini</span>
                    <strong>{{ $permissions->currentPage() }} / {{ $permissions->lastPage() }}</strong>
                </div>
            </div>

        </div>

        {{-- Permission Table --}}
        <div class="permission-list-table-container">

            {{-- Table Header --}}
            <div class="permission-list-table-header">
                <div>
                    <h3>Daftar Permission</h3>
                    <p>Seluruh permission yang terdaftar pada aplikasi.</p>
                </div>

                <a href="{{ route('permissions.items.create') }}" class="permission-list-add-button">
                    <span class="material-symbols-rounded">add</span>
                    Tambah Permission
                </a>
            </div>

            {{-- Table --}}
            <div class="permission-list-table-responsive">
                <table class="permission-list-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Permission</th>
                            <th>Slug</th>
                            <th>Aplikasi</th>
                            <th>Digunakan Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($permissions as $permission)
                            <tr>
                                <td>
                                    {{ $permissions->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>{{ $permission->name }}</strong>
                                </td>

                                <td>
                                    <span class="permission-list-slug">
                                        {{ $permission->slug }}
                                    </span>
                                </td>

                                <td>
                                    <span class="permission-list-application">
                                        {{ $permission->application->name }}
                                    </span>
                                </td>

                                <td>
                                    <span class="permission-list-role-count">
                                        {{ $permission->roles_count }} Role
                                    </span>
                                </td>

                                {{-- Action Buttons --}}
                                <td>
                                    <div class="permission-list-actions">

                                        {{-- Detail --}}
                                        <button type="button" class="permission-action-button detail" title="Detail"
                                            onclick="openPermissionDetail('permissionDetail{{ $permission->id }}')">
                                            <span class="material-symbols-rounded">visibility</span>
                                        </button>

                                        {{-- Edit --}}
                                        <a href="{{ route('permissions.items.edit', $permission->id) }}"
                                            class="permission-action-button edit" title="Edit">
                                            <span class="material-symbols-rounded">edit</span>
                                        </a>

                                        {{-- Delete --}}
                                        <button type="button"
                                            class="permission-action-button delete {{ $permission->roles_count > 0 ? 'disabled' : '' }}"
                                            title="{{ $permission->roles_count > 0 ? 'Permission masih digunakan oleh Role' : 'Hapus' }}"
                                            {{ $permission->roles_count > 0 ? 'disabled' : '' }}
                                            onclick="{{ $permission->roles_count > 0 ? '' : "openPermissionDelete('permissionDelete{$permission->id}')" }}">
                                            <span class="material-symbols-rounded">delete</span>
                                        </button>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="permission-list-empty">
                                    Belum ada data Permission yang tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Custom Pagination --}}
            @if ($permissions->hasPages())
                <div class="permission-list-pagination">

                    <a href="{{ $permissions->previousPageUrl() ?? '#' }}"
                        class="permission-list-pagination-button {{ $permissions->onFirstPage() ? 'disabled' : '' }}"
                        aria-label="Halaman sebelumnya">
                        <span class="material-symbols-rounded">chevron_left</span>
                    </a>

                    @foreach ($permissions->getUrlRange(1, $permissions->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="permission-list-pagination-button {{ $permissions->currentPage() == $page ? 'active' : '' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $permissions->nextPageUrl() ?? '#' }}"
                        class="permission-list-pagination-button {{ !$permissions->hasMorePages() ? 'disabled' : '' }}"
                        aria-label="Halaman selanjutnya">
                        <span class="material-symbols-rounded">chevron_right</span>
                    </a>

                </div>
            @endif

        </div>

    </div>

    {{-- Permission Detail Modals --}}
    @foreach ($permissions as $permission)
        <div class="permission-modal-overlay" id="permissionDetail{{ $permission->id }}">

            <div class="permission-modal permission-detail-modal">

                <div class="permission-modal-header">
                    <div class="permission-modal-heading">
                        <div class="permission-modal-icon detail">
                            <span class="material-symbols-rounded">verified_user</span>
                        </div>

                        <div>
                            <h3>Detail Permission</h3>
                            <p>Informasi lengkap hak akses.</p>
                        </div>
                    </div>

                    <button type="button" class="permission-modal-close" title="Tutup"
                        onclick="closePermissionDetail('permissionDetail{{ $permission->id }}')">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>

                <div class="permission-modal-body">

                    <div class="permission-detail-information">

                        <div class="permission-detail-item">
                            <span>ID Permission</span>
                            <strong>#{{ $permission->id }}</strong>
                        </div>

                        <div class="permission-detail-item">
                            <span>Nama Permission</span>
                            <strong>{{ $permission->name }}</strong>
                        </div>

                        <div class="permission-detail-item">
                            <span>Slug</span>
                            <strong class="permission-detail-slug">
                                {{ $permission->slug }}
                            </strong>
                        </div>

                        <div class="permission-detail-item">
                            <span>Aplikasi</span>
                            <strong>{{ $permission->application->name }}</strong>
                        </div>

                        <div class="permission-detail-item">
                            <span>Digunakan Oleh</span>
                            <strong>{{ $permission->roles_count }} Role</strong>
                        </div>

                        <div class="permission-detail-item full">
                            <span>Deskripsi</span>
                            <p>
                                {{ $permission->description ?: 'Tidak ada deskripsi.' }}
                            </p>
                        </div>

                        <div class="permission-detail-item">
                            <span>Dibuat Pada</span>
                            <strong>{{ $permission->created_at->format('d M Y, H:i') }}</strong>
                        </div>

                        <div class="permission-detail-item">
                            <span>Terakhir Diperbarui</span>
                            <strong>{{ $permission->updated_at->format('d M Y, H:i') }}</strong>
                        </div>

                    </div>

                </div>

                <div class="permission-modal-footer">
                    <button type="button" class="permission-modal-button secondary"
                        onclick="closePermissionDetail('permissionDetail{{ $permission->id }}')">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    @endforeach

    {{-- Permission Delete Modals --}}
    @foreach ($permissions as $permission)
        <div class="permission-modal-overlay" id="permissionDelete{{ $permission->id }}">

            <div class="permission-modal permission-delete-modal">

                <div class="permission-delete-header">
                    <button type="button" class="permission-modal-close" title="Tutup"
                        onclick="closePermissionDelete('permissionDelete{{ $permission->id }}')">
                        <span class="material-symbols-rounded">close</span>
                    </button>
                </div>

                <div class="permission-delete-body">

                    <div class="permission-delete-icon">
                        <span class="material-symbols-rounded">delete_forever</span>
                    </div>

                    <h3>Hapus Permission?</h3>

                    <p>
                        Apakah kamu yakin ingin menghapus Permission berikut?
                    </p>

                    <div class="permission-delete-information">

                        <div class="permission-delete-information-item">
                            <span>Nama Permission</span>
                            <strong>{{ $permission->name }}</strong>
                        </div>

                        <div class="permission-delete-information-item">
                            <span>Slug</span>
                            <strong>{{ $permission->slug }}</strong>
                        </div>

                        <div class="permission-delete-information-item">
                            <span>Aplikasi</span>
                            <strong>{{ $permission->application->name }}</strong>
                        </div>

                        <div class="permission-delete-information-item">
                            <span>Digunakan Oleh</span>
                            <strong>{{ $permission->roles_count }} Role</strong>
                        </div>

                    </div>

                    <p class="permission-delete-warning">
                        Permission yang dihapus tidak dapat dikembalikan.
                    </p>

                </div>

                <div class="permission-modal-footer">

                    <button type="button" class="permission-modal-button secondary"
                        onclick="closePermissionDelete('permissionDelete{{ $permission->id }}')">
                        Batal
                    </button>

                    <form action="{{ route('permissions.items.destroy', $permission->id) }}" method="POST"
                        id="permissionDeleteForm{{ $permission->id }}">
                        @csrf
                        @method('DELETE')

                        <button type="button" class="permission-modal-button danger"
                            onclick="submitPermissionDelete('permissionDelete{{ $permission->id }}')">
                            Ya, Hapus
                        </button>
                    </form>

                </div>

            </div>
        </div>
    @endforeach

    {{-- Success Message --}}
    @if (session('success'))
        <div class="permission-alert-overlay" id="permissionSuccessModal">
            <div class="permission-alert-modal">

                <button type="button" class="permission-alert-close"
                    onclick="closePermissionAlert('permissionSuccessModal')">
                    <span class="material-symbols-rounded">close</span>
                </button>

                <div class="permission-alert-icon success">
                    <span class="material-symbols-rounded">check</span>
                </div>

                <h3>Berhasil!</h3>
                <p>{{ session('success') }}</p>

                <button type="button" class="permission-alert-button success"
                    onclick="closePermissionAlert('permissionSuccessModal')">
                    Mengerti
                </button>

            </div>
        </div>
    @endif

    {{-- Error Message --}}
    @if (session('error'))
        <div class="permission-alert-overlay" id="permissionErrorModal">
            <div class="permission-alert-modal">

                <button type="button" class="permission-alert-close"
                    onclick="closePermissionAlert('permissionErrorModal')">
                    <span class="material-symbols-rounded">close</span>
                </button>

                <div class="permission-alert-icon error">
                    <span class="material-symbols-rounded">close</span>
                </div>

                <h3>Gagal!</h3>
                <p>{{ session('error') }}</p>

                <button type="button" class="permission-alert-button error"
                    onclick="closePermissionAlert('permissionErrorModal')">
                    Mengerti
                </button>

            </div>
        </div>
    @endif

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/permission.js') }}"></script>
@endpush
