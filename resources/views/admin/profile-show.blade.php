@extends('layouts.admin')

@section('title', 'Profil Saya — ' . $admin->nama_lengkap)
@section('page-title', 'Profil Saya')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">Beranda</a>
    </li>
    <li class="breadcrumb-item active">Profil Saya</li>
@endsection

@push('styles')
<style>
    /* ── Layout ── */
    .profile-grid {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 1.25rem;
        align-items: start;
    }

    @media (max-width: 900px) {
        .profile-grid { grid-template-columns: 1fr; }
    }

    /* ── Card base ── */
    .show-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        border: none;
        overflow: hidden;
    }

    /* ── Profil card kiri ── */
    .profile-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #1a8a6e 100%);
        padding: 2rem 1.5rem 3.5rem;
    }

    .profile-avatar-wrap {
        text-align: center;
    }

    .profile-avatar {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.9);
        object-fit: cover;
        display: block;
        margin: 0 auto;
        box-shadow: 0 4px 16px rgba(0,0,0,0.18);
    }

    .profile-avatar-initials {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.9);
        background: #1e3a5f;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        font-size: 2.2rem;
        font-weight: 800;
        color: #fff;
        box-shadow: 0 4px 16px rgba(0,0,0,0.18);
    }

    .profile-body {
        padding: 0 1.5rem 1.5rem;
        margin-top: -1.75rem;
        position: relative;
        text-align: center;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.3rem 0.8rem;
        border-radius: 99px;
        margin-bottom: 1rem;
    }

    .status-pill.aktif    { background: #dcfce7; color: #16a34a; }
    .status-pill.nonaktif { background: #fee2e2; color: #dc2626; }

    .profile-name    { font-size: 1.05rem; font-weight: 800; color: #1e293b; margin: 0.1rem 0 0.15rem; }
    .profile-role    { font-size: 0.8rem; color: #64748b; margin: 0; }
    .profile-divider { border: none; border-top: 1px solid #f1f5f9; margin: 1rem 0; }

    .profile-info-row {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        font-size: 0.8rem;
        color: #475569;
        margin-bottom: 0.6rem;
        text-align: left;
    }

    .profile-info-row i {
        color: #1a8a6e;
        font-size: 0.9rem;
        margin-top: 1px;
        flex-shrink: 0;
        width: 16px;
        text-align: center;
    }

    .btn-edit-full {
        width: 100%;
        background: #1a8a6e;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 0.55rem;
        font-size: 0.83rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        text-decoration: none;
        transition: background 0.15s;
        margin-bottom: 0.5rem;
    }

    .btn-edit-full:hover { background: #15755d; color: #fff; }

    /* ── Panel kanan ── */
    .section-card    { margin-bottom: 1.25rem; }
    .section-card:last-child { margin-bottom: 0; }

    .section-header {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .section-icon {
        width: 32px; height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .section-icon.navy  { background: #eff6ff; color: #1e3a5f; }
    .section-icon.teal  { background: #f0fdf4; color: #1a8a6e; }

    .section-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .section-body { padding: 1.1rem 1.25rem; }

    .field-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.9rem 1.5rem;
    }

    @media (max-width: 600px) { .field-grid { grid-template-columns: 1fr; } }

    .field-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.2rem;
    }

    .field-value {
        font-size: 0.85rem;
        color: #1e293b;
        font-weight: 500;
    }

    .field-value.muted {
        color: #94a3b8;
        font-style: italic;
        font-weight: 400;
    }

    /* Info box akun */
    .info-box {
        background: linear-gradient(135deg, #eff6ff, #f0fdf4);
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        padding: 0.9rem 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .info-box-icon {
        width: 40px; height: 40px;
        background: #1e3a5f;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .info-box-label {
        font-size: 0.7rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 0.1rem;
    }

    .info-box-value {
        font-size: 0.92rem;
        font-weight: 700;
        color: #1e3a5f;
    }
</style>
@endpush

@section('content')

<div class="profile-grid">

    {{-- ════ KOLOM KIRI ════ --}}
    <div>
        <div class="show-card">

            <div class="profile-header"></div>

            <div class="profile-body">

                {{-- Foto atau inisial --}}
                @if($admin->foto)
                    <img src="{{ Storage::url($admin->foto) }}"
                        alt="{{ $admin->nama_lengkap }}"
                        class="profile-avatar"
                        style="margin-top: -3rem;">
                @else
                    <div class="profile-avatar-initials" style="margin-top: -3rem;">
                        {{ strtoupper(substr($admin->nama_lengkap ?? 'A', 0, 1)) }}
                    </div>
                @endif

                {{-- Status --}}
                <div class="mt-2">
                    @if($admin->is_aktif)
                        <span class="status-pill aktif">
                            <i class="bi bi-circle-fill" style="font-size:0.5rem;"></i> Aktif
                        </span>
                    @else
                        <span class="status-pill nonaktif">
                            <i class="bi bi-circle-fill" style="font-size:0.5rem;"></i> Non-Aktif
                        </span>
                    @endif
                </div>

                <div class="profile-name">{{ $admin->nama_lengkap }}</div>
                <div class="profile-role">Administrator</div>

                <hr class="profile-divider">

                @if($admin->email)
                    <div class="profile-info-row">
                        <i class="bi bi-envelope"></i>
                        <span>{{ $admin->email }}</span>
                    </div>
                @endif

                <div class="profile-info-row">
                    <i class="bi bi-shield-check"></i>
                    <span>Administrator Sistem</span>
                </div>

                <div class="profile-info-row">
                    <i class="bi bi-calendar-check"></i>
                    <span>Bergabung {{ $admin->created_at->format('d M Y') }}</span>
                </div>

                <hr class="profile-divider">

                <a href="{{ route('admin.profile.edit') }}" class="btn-edit-full">
                    <i class="bi bi-pencil-square"></i> Edit Profil
                </a>
            </div>
        </div>
    </div>

    {{-- ════ KOLOM KANAN ════ --}}
    <div>

        {{-- ── Informasi Akun ── --}}
        <div class="show-card section-card">
            <div class="section-header">
                <div class="section-icon navy">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h6 class="section-title">Informasi Akun</h6>
            </div>
            <div class="section-body">
                <div class="field-grid mb-3">
                    <div class="field-item">
                        <div class="field-label">Nama Lengkap</div>
                        <div class="field-value">{{ $admin->nama_lengkap }}</div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Email</div>
                        <div class="field-value">{{ $admin->email }}</div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Status Akun</div>
                        <div class="field-value">
                            @if($admin->is_aktif)
                                <span class="badge bg-success-subtle text-success fw-semibold" style="font-size:0.75rem;">
                                    Aktif
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger fw-semibold" style="font-size:0.75rem;">
                                    Non-Aktif
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Role</div>
                        <div class="field-value">Administrator</div>
                    </div>
                </div>

                <div class="info-box">
                    <div class="info-box-icon">
                        <i class="bi bi-calendar3"></i>
                    </div>
                    <div>
                        <div class="info-box-label">Akun Dibuat</div>
                        <div class="info-box-value">
                            {{ $admin->created_at->format('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Keamanan ── --}}
        <div class="show-card section-card">
            <div class="section-header">
                <div class="section-icon teal">
                    <i class="bi bi-key-fill"></i>
                </div>
                <h6 class="section-title">Keamanan</h6>
            </div>
            <div class="section-body">
                <div class="field-grid">
                    <div class="field-item">
                        <div class="field-label">Password</div>
                        <div class="field-value">
                            <span style="letter-spacing:3px;color:#94a3b8;">••••••••</span>
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Terakhir Diperbarui</div>
                        <div class="field-value">
                            {{ $admin->updated_at->format('d M Y') }}
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('admin.profile.edit') }}"
                       class="btn btn-sm"
                       style="background:#f1f5f9;color:#475569;font-size:0.8rem;border-radius:8px;font-weight:600;">
                        <i class="bi bi-lock"></i> Ganti Password
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection