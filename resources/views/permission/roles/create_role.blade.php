@extends('template')

@section('title', 'Tambah Role')

@section('page-title', 'Tambah Role')

@section('breadcrumb')
    <span>Hak Akses</span>
    <span class="material-symbols-rounded">chevron_right</span>
    <a href="{{ route('permissions.roles.index') }}">Role</a>
    <span class="material-symbols-rounded">chevron_right</span>
    <span>Tambah Role</span>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pusaka/role.css') }}">
@endpush

@section('content')

    <div class="role-create-page">

        <div class="role-create-header">
            <div>
                <h2>Tambah Role</h2>
                <p>Buat role baru untuk mengatur hak akses pengguna pada setiap aplikasi.</p>
            </div>

            <a href="{{ route('permissions.roles.index') }}" class="btn-back">
                <span class="material-symbols-rounded">arrow_back</span>
                Kembali
            </a>
        </div>

        <div class="role-form-card">

            <div class="role-form-heading">
                <h3>Informasi Role</h3>
                <p>Lengkapi informasi berikut untuk membuat role baru.</p>
            </div>

            <form action="{{ route('permissions.roles.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="application_id">Aplikasi <span>*</span></label>

                    <select name="application_id" id="application_id" class="@error('application_id') is-invalid @enderror"
                        required>
                        <option value="">Pilih Aplikasi</option>

                        @foreach ($applications as $application)
                            <option value="{{ $application->id }}"
                                {{ old('application_id') == $application->id ? 'selected' : '' }}>
                                {{ $application->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('application_id')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="name">Nama Role <span>*</span></label>

                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        class="@error('name') is-invalid @enderror" placeholder="Contoh: Administrator HRM" required>

                    @error('name')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="slug">Slug <span>*</span></label>

                    <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                        class="@error('slug') is-invalid @enderror" placeholder="Contoh: administrator-hrm" required>

                    <small class="form-hint">
                        Gunakan huruf kecil, angka, dan tanda hubung (-).
                    </small>

                    @error('slug')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>

                    <textarea name="description" id="description" rows="4" class="@error('description') is-invalid @enderror"
                        placeholder="Jelaskan fungsi dan tanggung jawab role ini...">{{ old('description') }}</textarea>

                    @error('description')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="role-form-actions">
                    <a href="{{ route('permissions.roles.index') }}" class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-save">
                        <span class="material-symbols-rounded">save</span>
                        Simpan Role
                    </button>
                </div>

            </form>
        </div>

    </div>

@endsection
