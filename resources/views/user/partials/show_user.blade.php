<div class="user-modal-header">
    <div>
        <span class="user-modal-eyebrow">DETAIL PENGGUNA</span>
        <h2>{{ $user->person?->full_name ?? $user->name }}</h2>
        <p>Informasi identitas dan hak akses pengguna PUSAKA IMTIAZ.</p>
    </div>

    <button type="button" class="user-modal-close" onclick="closeUserModal()" aria-label="Tutup">
        <span class="material-symbols-rounded">close</span>
    </button>
</div>

<div class="user-modal-body">

    {{-- Identitas --}}
    <section class="user-detail-section">
        <h3>
            <span class="material-symbols-rounded">badge</span>
            Identitas Pengguna
        </h3>

        <div class="user-detail-grid">
            <div class="user-detail-item">
                <span>Nama Lengkap</span>
                <strong>{{ $user->person?->full_name ?? $user->name }}</strong>
            </div>

            <div class="user-detail-item">
                <span>NIK</span>
                <strong>{{ $user->person?->identity_number ?? '-' }}</strong>
            </div>

            <div class="user-detail-item">
                <span>Tanggal Lahir</span>
                <strong>
                    {{ $user->person?->birth_date?->format('d M Y') ?? '-' }}
                </strong>
            </div>

            <div class="user-detail-item">
                <span>Jenis Kelamin</span>
                <strong>
                    @switch($user->person?->gender)
                        @case('L')
                            Laki-laki
                        @break

                        @case('P')
                            Perempuan
                        @break

                        @default
                            -
                    @endswitch
                </strong>
            </div>
        </div>
    </section>

    {{-- Akun --}}
    <section class="user-detail-section">
        <h3>
            <span class="material-symbols-rounded">account_circle</span>
            Informasi Akun
        </h3>

        <div class="user-detail-grid">
            <div class="user-detail-item">
                <span>ID Pengguna</span>
                <strong>#{{ $user->id }}</strong>
            </div>

            <div class="user-detail-item">
                <span>Email</span>
                <strong>{{ $user->email }}</strong>
            </div>

            <div class="user-detail-item">
                <span>Status Akun</span>

                @if ($user->status === 'active')
                    <strong class="status-active">Aktif</strong>
                @else
                    <strong class="status-inactive">Nonaktif</strong>
                @endif
            </div>

            <div class="user-detail-item">
                <span>Tanggal Dibuat</span>
                <strong>{{ $user->created_at?->format('d M Y H:i') ?? '-' }}</strong>
            </div>

            <div class="user-detail-item">
                <span>Terakhir Diperbarui</span>
                <strong>{{ $user->updated_at?->format('d M Y H:i') ?? '-' }}</strong>
            </div>
        </div>
    </section>

    {{-- Aplikasi --}}
    <section class="user-detail-section">
        <h3>
            <span class="material-symbols-rounded">apps</span>
            Akses Aplikasi dan Role
        </h3>

        @forelse ($user->applications as $application)
            <div class="user-detail-application">
                <div class="user-detail-application-heading">
                    <strong>{{ $application->name }}</strong>
                    <span>{{ $application->code }}</span>
                </div>

                <div class="user-detail-roles">
                    @php
                        $applicationRoles = $user->roles->where('application_id', $application->id);
                    @endphp

                    @forelse ($applicationRoles as $role)
                        <span class="user-badge role-badge">
                            {{ $role->name }}
                        </span>
                    @empty
                        <span class="user-empty">Belum ada role</span>
                    @endforelse
                </div>
            </div>
        @empty
            <p class="user-empty">Pengguna belum memiliki akses aplikasi.</p>
        @endforelse
    </section>

</div>

<div class="user-modal-footer">
    <button type="button" class="btn-close-user-modal" onclick="closeUserModal()">
        Tutup
    </button>
</div>
