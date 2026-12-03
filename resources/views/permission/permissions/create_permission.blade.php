@extends('template')

@section('title', 'Tambah Permission')
@section('page-title', 'Tambah Permission')

@section('breadcrumb')
    <span>Hak Akses</span>
    <span class="material-symbols-rounded">chevron_right</span>
    <a href="{{ route('permissions.items.index') }}">Permission</a>
    <span class="material-symbols-rounded">chevron_right</span>
    <span>Tambah Permission</span>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pusaka/permission.css') }}">
@endpush

@section('content')
    <div class="permission-create-page">

        {{-- Page Header --}}
        <div class="permission-create-header">
            <div>
                <h2>Tambah Permission</h2>
                <p>Tambahkan hak akses baru untuk aplikasi yang tersedia.</p>
            </div>

            <a href="{{ route('permissions.items.index') }}" class="permission-create-back">
                <span class="material-symbols-rounded">arrow_back</span>
                Kembali
            </a>
        </div>

        {{-- Form --}}
        <div class="permission-create-card">
            <form action="{{ route('permissions.items.store') }}" method="POST">
                @csrf

                {{-- Aplikasi --}}
                <div class="permission-form-group">
                    <label for="application_id">Aplikasi</label>
                    <select name="application_id" id="application_id" required>
                        <option value="">Pilih Aplikasi</option>
                        @foreach ($applications as $application)
                            <option value="{{ $application->id }}"
                                {{ old('application_id') == $application->id ? 'selected' : '' }}>
                                {{ $application->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('application_id')
                        <small class="permission-form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Nama Permission --}}
                <div class="permission-form-group">
                    <label for="name">Nama Permission</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        placeholder="Contoh: Melihat Data Pegawai" required>
                    @error('name')
                        <small class="permission-form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Slug --}}
                <div class="permission-form-group">
                    <label for="slug">Slug</label>
                    <input type="text" name="slug" id="slug" value="{{ old('slug') }}"
                        placeholder="Contoh: employees.view" required>
                    <small>Slug digunakan oleh sistem untuk memeriksa hak akses.</small>
                    @error('slug')
                        <small class="permission-form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="permission-form-group">
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" placeholder="Jelaskan fungsi dari permission ini...">{{ old('description') }}</textarea>
                    @error('description')
                        <small class="permission-form-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Form Actions --}}
                <div class="permission-form-actions">
                    <a href="{{ route('permissions.items.index') }}">Batal</a>
                    <button type="submit">
                        <span class="material-symbols-rounded">save</span>
                        Simpan Permission
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
