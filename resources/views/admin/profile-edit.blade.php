@extends('layouts.admin')

@section('title', 'Edit Profil — ' . $admin->nama_lengkap)
@section('page-title', 'Edit Profil')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">Beranda</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.profile') }}" class="text-decoration-none">Profil Saya</a>
    </li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@push('styles')
<style>
    /* ── Wrapper ── */
    .edit-wrapper {
        width: 100%;
        max-width: 100%;
    }

    /* ── Two-column layout ── */
    .edit-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
        align-items: start;
    }

    .edit-col {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }



    /* ── Card ── */
    .edit-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        overflow: hidden;
        margin-bottom: 1.25rem;
    }

    .edit-card:last-child {
        margin-bottom: 0;
    }

    /* ── Card Header ── */
    .card-section-header {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .card-section-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .card-section-icon.navy  { background: #eff6ff; color: #1e3a5f; }
    .card-section-icon.teal  { background: #f0fdf4; color: #1a8a6e; }
    .card-section-icon.amber { background: #fffbeb; color: #d97706; }

    .card-section-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
    }

    /* ── Card Body ── */
    .card-section-body {
        padding: 1.4rem 1.5rem;
    }

    /* ── Form Elements ── */
    .form-label-custom {
        font-size: 0.75rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.4rem;
        display: block;
    }

    .form-label-custom .required-star {
        color: #ef4444;
        margin-left: 2px;
    }

    .form-control-custom {
        width: 100%;
        border-radius: 9px;
        border: 1.5px solid #e2e8f0;
        font-size: 0.875rem;
        color: #1e293b;
        padding: 0.6rem 0.9rem;
        transition: border-color 0.15s, box-shadow 0.15s;
        background: #fff;
        outline: none;
        /* FIX: pastikan box-sizing agar width 100% tidak overflow */
        box-sizing: border-box;
    }

    .form-control-custom:focus {
        border-color: #1a8a6e;
        box-shadow: 0 0 0 3px rgba(26,138,110,0.1);
    }

    .form-control-custom.is-invalid {
        border-color: #ef4444;
    }

    .form-control-custom.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(239,68,68,0.1);
    }

    .invalid-msg {
        font-size: 0.74rem;
        color: #dc2626;
        margin-top: 0.3rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .field-hint {
        font-size: 0.72rem;
        color: #94a3b8;
        margin-top: 0.3rem;
    }

    /* ── Foto Preview ── */
    .foto-area {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .foto-circle {
        flex-shrink: 0;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 3px solid #e2e8f0;
        overflow: hidden;
        background: #1e3a5f;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .foto-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .foto-initials {
        font-size: 1.8rem;
        font-weight: 800;
        color: #fff;
        line-height: 1;
        user-select: none;
    }

    .foto-right {
        flex: 1;
        min-width: 0; /* FIX: cegah overflow flex child */
    }

    .foto-right .form-label-custom {
        margin-bottom: 0.5rem;
    }

    /* ── Toggle Switch is_aktif ── */
    .toggle-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.85rem 1rem;
    }

    .toggle-info p {
        margin: 0;
        font-size: 0.85rem;
        font-weight: 600;
        color: #1e293b;
    }

    .toggle-info span {
        font-size: 0.75rem;
        color: #94a3b8;
    }

    /* Custom switch */
    .custom-switch {
        position: relative;
        width: 46px;
        height: 26px;
        flex-shrink: 0;
    }

    .custom-switch input {
        opacity: 0;
        width: 0;
        height: 0;
        position: absolute;
    }

    .switch-slider {
        position: absolute;
        inset: 0;
        background: #cbd5e1;
        border-radius: 99px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .switch-slider::before {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        left: 3px;
        top: 3px;
        background: #fff;
        border-radius: 50%;
        transition: transform 0.2s;
        box-shadow: 0 1px 4px rgba(0,0,0,0.15);
    }

    .custom-switch input:checked + .switch-slider {
        background: #1a8a6e;
    }

    .custom-switch input:checked + .switch-slider::before {
        transform: translateX(20px);
    }

    /* ── Password strength indicator ── */
    .password-strength {
        height: 3px;
        border-radius: 99px;
        background: #e2e8f0;
        margin-top: 0.5rem;
        overflow: hidden;
        /* FIX: pastikan bar ini tidak collapse */
        width: 100%;
        display: block;
    }

    .password-strength-bar {
        height: 100%;
        border-radius: 99px;
        width: 0%;
        transition: width 0.3s, background 0.3s;
        display: block;
    }

    .strength-label {
        font-size: 0.71rem;
        margin-top: 0.25rem;
        color: #94a3b8;
        min-height: 1rem;
        display: block;
    }

    /* ── Input dengan ikon toggle password ── */
    .input-password-wrap {
        position: relative;
        /* FIX: tambahkan width 100% dan display block */
        width: 100%;
        display: block;
    }

    .input-password-wrap .form-control-custom {
        padding-right: 2.75rem; /* FIX: sedikit lebih besar agar teks tidak tertutup ikon */
    }

    .btn-toggle-pw {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 0;
        font-size: 0.95rem;
        line-height: 1;
        transition: color 0.15s;
    }

    .btn-toggle-pw:hover { color: #475569; }

    /* ── Tombol aksi ── */
    .action-bar {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .btn-simpan {
        background: #1a8a6e;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 0.65rem 1.6rem;
        font-size: 0.85rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: background 0.15s, transform 0.1s;
        cursor: pointer;
    }

    .btn-simpan:hover  { background: #15755d; }
    .btn-simpan:active { transform: scale(0.98); }

    .btn-batal {
        background: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 9px;
        padding: 0.65rem 1.25rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
        transition: background 0.15s;
    }

    .btn-batal:hover { background: #e2e8f0; color: #334155; }

    /* ══════════════════════════════════════════════════════
       FIX UTAMA — Grid password
       Problem: .row-gap.col-2 di dalam .card-section-body
       tidak memiliki width eksplisit, menyebabkan kolom
       terkompres karena konten overflow.
    ══════════════════════════════════════════════════════ */
    .row-gap {
        display: grid;
        gap: 1rem;
        width: 100%; /* FIX: pastikan grid mengisi lebar penuh */
        box-sizing: border-box;
    }

    .col-2 {
        grid-template-columns: 1fr 1fr;
    }

    /* FIX: Pastikan setiap cell grid tidak overflow */
    .row-gap > * {
        min-width: 0;
        width: 100%;
    }

    /* ── Password section wrapper — tambahkan ini ── */
    .password-field-wrapper {
        width: 100%;
        min-width: 0;
    }

    /* ── Password Requirements Checklist ── */
    .pw-requirements {
        margin-top: 1.25rem;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 1rem 1.25rem;
    }

    .pw-requirements-title {
        font-size: 0.72rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.75rem;
    }

    .pw-req-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem 1.5rem;
    }

    .pw-req-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.78rem;
        color: #94a3b8;
        transition: color 0.2s;
    }

    .pw-req-item.met {
        color: #16a34a;
    }

    .pw-req-icon {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 1.5px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.6rem;
        flex-shrink: 0;
        transition: border-color 0.2s, background 0.2s;
    }

    .pw-req-item.met .pw-req-icon {
        background: #22c55e;
        border-color: #22c55e;
        color: #fff;
    }

    @media (max-width: 768px) {
        .edit-grid { grid-template-columns: 1fr; }
        .col-2 { grid-template-columns: 1fr; }
        .foto-area { flex-direction: column; align-items: flex-start; }
        .pw-req-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

<div class="edit-wrapper">
<form method="POST"
      action="{{ route('admin.profile.update') }}"
      enctype="multipart/form-data"
      id="formEditProfile">
    @csrf
    @method('PUT')

    {{-- ══ GRID DUA KOLOM ══ --}}
    <div class="edit-grid">

        {{-- Kolom Kiri: Foto Profil + Informasi Akun --}}
        <div class="edit-col">
    {{-- ══════════════════════════════════════════════
         KARTU 1 — FOTO PROFIL
    ══════════════════════════════════════════════ --}}
    <div class="edit-card">
        <div class="card-section-header">
            <div class="card-section-icon teal">
                <i class="bi bi-image-fill"></i>
            </div>
            <h6 class="card-section-title">Foto Profil</h6>
        </div>
        <div class="card-section-body">
            <div class="foto-area">
                {{-- Preview lingkaran --}}
                <div class="foto-circle" id="fotoCircle">
                    @if($admin->foto)
                        <img src="{{ Storage::url($admin->foto) }}"
                             alt="Foto Profil"
                             id="fotoPreviewImg">
                        <span class="foto-initials d-none" id="fotoInitials">
                            {{ strtoupper(substr($admin->nama_lengkap, 0, 1)) }}
                        </span>
                    @else
                        <img src="" alt="" id="fotoPreviewImg" style="display:none;">
                        <span class="foto-initials" id="fotoInitials">
                            {{ strtoupper(substr($admin->nama_lengkap, 0, 1)) }}
                        </span>
                    @endif
                </div>

                {{-- Input file --}}
                <div class="foto-right">
                    <label class="form-label-custom" for="foto">Unggah Foto Baru</label>
                    <input type="file"
                           name="foto"
                           id="foto"
                           class="form-control-custom @error('foto') is-invalid @enderror"
                           accept=".jpg,.jpeg,.png"
                           style="padding: 0.45rem 0.9rem;">
                    <div class="field-hint">
                        <i class="bi bi-info-circle me-1"></i>
                        Format JPG / PNG · Maks. 2 MB · Biarkan kosong jika tidak ingin mengubah foto.
                    </div>
                    @error('foto')
                        <div class="invalid-msg">
                            <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                        </div>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         KARTU 2 — INFORMASI AKUN
    ══════════════════════════════════════════════ --}}
    <div class="edit-card">
        <div class="card-section-header">
            <div class="card-section-icon navy">
                <i class="bi bi-person-fill"></i>
            </div>
            <h6 class="card-section-title">Informasi Akun</h6>
        </div>
        <div class="card-section-body">
            <div class="row-gap">

                {{-- Nama Lengkap --}}
                <div>
                    <label class="form-label-custom" for="nama_lengkap">
                        Nama Lengkap <span class="required-star">*</span>
                    </label>
                    <input type="text"
                           name="nama_lengkap"
                           id="nama_lengkap"
                           class="form-control-custom @error('nama_lengkap') is-invalid @enderror"
                           value="{{ old('nama_lengkap', $admin->nama_lengkap) }}"
                           maxlength="100"
                           required
                           placeholder="Masukkan nama lengkap">
                    @error('nama_lengkap')
                        <div class="invalid-msg">
                            <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="form-label-custom" for="email">
                        Email <span class="required-star">*</span>
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control-custom @error('email') is-invalid @enderror"
                           value="{{ old('email', $admin->email) }}"
                           maxlength="100"
                           required
                           placeholder="contoh@email.com">
                    @error('email')
                        <div class="invalid-msg">
                            <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

            </div>
        </div>
    </div>
        </div>

        {{-- Kolom Kanan: Status Akun + Ganti Password --}}
        <div class="edit-col">
    {{-- ══════════════════════════════════════════════
         KARTU 3 — STATUS AKUN
    ══════════════════════════════════════════════ --}}
    {{-- <div class="edit-card">
        <div class="card-section-header">
            <div class="card-section-icon amber">
                <i class="bi bi-shield-check-fill"></i>
            </div>
            <h6 class="card-section-title">Status Akun</h6>
        </div>
        <div class="card-section-body">
            <div class="toggle-wrap">
                <div class="toggle-info">
                    <p>Akun Aktif</p>
                    <span>Nonaktifkan jika admin ini tidak boleh login ke sistem.</span>
                </div>
                <label class="custom-switch" aria-label="Toggle status aktif">
                    <input type="checkbox"
                           name="is_aktif"
                           id="isAktif"
                           value="1"
                           {{ old('is_aktif', $admin->is_aktif) ? 'checked' : '' }}>
                    <span class="switch-slider"></span>
                </label>
            </div>
        </div>
    </div> --}}

    {{-- ══════════════════════════════════════════════
         KARTU 4 — GANTI PASSWORD
         FIX: Struktur diubah — dua kolom password
         kini menggunakan div wrapper eksplisit dengan
         class password-field-wrapper agar grid berfungsi
         benar dan input tidak terpotong.
    ══════════════════════════════════════════════ --}}
    <div class="edit-card">
        <div class="card-section-header">
            <div class="card-section-icon navy">
                <i class="bi bi-key-fill"></i>
            </div>
            <h6 class="card-section-title">Ganti Password</h6>
        </div>
        <div class="card-section-body">

            <div class="field-hint mb-3" style="font-size:0.78rem;color:#64748b;">
                <i class="bi bi-info-circle me-1" style="color:#1a8a6e;"></i>
                Biarkan kedua kolom di bawah <strong>kosong</strong> jika tidak ingin mengubah password.
            </div>

            {{-- FIX: grid wrapper dengan min-width: 0 pada setiap cell --}}
            <div class="row-gap col-2">

                {{-- Password Baru --}}
                <div class="password-field-wrapper">
                    <label class="form-label-custom" for="password">Password Baru</label>
                    <div class="input-password-wrap">
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control-custom @error('password') is-invalid @enderror"
                               placeholder="Min. 8 karakter"
                               autocomplete="new-password">
                        <button type="button"
                                class="btn-toggle-pw"
                                aria-label="Tampilkan password"
                                data-target="password">
                            <i class="bi bi-eye" id="iconPw"></i>
                        </button>
                    </div>
                    {{-- Strength bar --}}
                    <div class="password-strength">
                        <div class="password-strength-bar" id="strengthBar"></div>
                    </div>
                    <div class="strength-label" id="strengthLabel"></div>
                    @error('password')
                        <div class="invalid-msg">
                            <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="password-field-wrapper">
                    <label class="form-label-custom" for="password_confirmation">
                        Konfirmasi Password
                    </label>
                    <div class="input-password-wrap">
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="form-control-custom"
                               placeholder="Ulangi password baru"
                               autocomplete="new-password">
                        <button type="button"
                                class="btn-toggle-pw"
                                aria-label="Tampilkan konfirmasi"
                                data-target="password_confirmation">
                            <i class="bi bi-eye" id="iconPwConfirm"></i>
                        </button>
                    </div>
                    <div class="field-hint" id="matchHint"></div>
                </div>

            </div>

            {{-- ── Password Requirements Checklist ── --}}
            <div class="pw-requirements" id="pwRequirements">
                <div class="pw-requirements-title">
                    <i class="bi bi-shield-lock-fill me-1" style="color:#1a8a6e;"></i>
                    Syarat Password
                </div>
                <div class="pw-req-grid">
                    <div class="pw-req-item" id="req-length">
                        <span class="pw-req-icon"><i class="bi bi-check"></i></span>
                        <span>Minimal 8 karakter</span>
                    </div>
                    <div class="pw-req-item" id="req-upper">
                        <span class="pw-req-icon"><i class="bi bi-check"></i></span>
                        <span>Mengandung huruf besar</span>
                    </div>
                    <div class="pw-req-item" id="req-number">
                        <span class="pw-req-icon"><i class="bi bi-check"></i></span>
                        <span>Mengandung angka</span>
                    </div>
                    <div class="pw-req-item" id="req-special">
                        <span class="pw-req-icon"><i class="bi bi-check"></i></span>
                        <span>Mengandung karakter spesial</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
        </div>{{-- /edit-col kanan --}}

    </div>{{-- /edit-grid --}}

    {{-- ══════════════════════════════════════════════
         TOMBOL AKSI
    ══════════════════════════════════════════════ --}}
    <div class="action-bar mt-4">
        <button type="submit" class="btn-simpan" id="btnSimpan">
            <i class="bi bi-floppy2-fill"></i>
            <span>Simpan Perubahan</span>
        </button>
        <a href="{{ route('admin.profile') }}" class="btn-batal">
            <i class="bi bi-arrow-left"></i>
            Batal
        </a>
    </div>

</form>
</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    /* ── 1. Preview Foto ── */
    const fotoInput      = document.getElementById('foto');
    const fotoPreviewImg = document.getElementById('fotoPreviewImg');
    const fotoInitials   = document.getElementById('fotoInitials');

    fotoInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        /* Validasi sisi klien: ukuran maks 2 MB */
        if (file.size > 2 * 1024 * 1024) {
            tampilkanToast('Ukuran file melebihi 2 MB.', 'error');
            this.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = e => {
            fotoPreviewImg.src = e.target.result;
            fotoPreviewImg.style.display = 'block';
            if (fotoInitials) fotoInitials.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    });

    /* ── 2. Toggle Tampil / Sembunyikan Password ── */
    document.querySelectorAll('.btn-toggle-pw').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetId = this.dataset.target;
            const input    = document.getElementById(targetId);
            const icon     = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    });

    /* ── 3. Password Strength Indicator ── */
    const pwInput       = document.getElementById('password');
    const strengthBar   = document.getElementById('strengthBar');
    const strengthLabel = document.getElementById('strengthLabel');

    const levels = [
        { max: 0,  pct: '0%',   bg: '',        label: '' },
        { max: 1,  pct: '25%',  bg: '#ef4444', label: 'Sangat Lemah' },
        { max: 2,  pct: '50%',  bg: '#f97316', label: 'Lemah' },
        { max: 3,  pct: '75%',  bg: '#eab308', label: 'Cukup' },
        { max: 4,  pct: '100%', bg: '#22c55e', label: 'Kuat' },
    ];

    /* ── 3b. Password Requirements Checklist ── */
    const reqItems = {
        'req-length':  val => val.length >= 8,
        'req-upper':   val => /[A-Z]/.test(val),
        'req-number':  val => /[0-9]/.test(val),
        'req-special': val => /[^A-Za-z0-9]/.test(val),
    };

    function updateRequirements(val) {
        Object.entries(reqItems).forEach(([id, test]) => {
            const el = document.getElementById(id);
            if (!el) return;
            if (test(val)) {
                el.classList.add('met');
            } else {
                el.classList.remove('met');
            }
        });
    }

        pwInput.addEventListener('input', function () {
        const val = this.value;
        let score = 0;
        if (val.length >= 8)           score++;
        if (/[A-Z]/.test(val))         score++;
        if (/[0-9]/.test(val))         score++;
        if (/[^A-Za-z0-9]/.test(val))  score++;

        const lvl = val.length === 0 ? levels[0] : (levels[score] ?? levels[4]);
        strengthBar.style.width      = lvl.pct;
        strengthBar.style.background = lvl.bg;
        strengthLabel.textContent    = lvl.label;
        strengthLabel.style.color    = lvl.bg || '#94a3b8';

        updateRequirements(val);
        checkMatch();
    });

    /* ── 4. Konfirmasi Password Match ── */
    const pwConfirm = document.getElementById('password_confirmation');
    const matchHint = document.getElementById('matchHint');

    function checkMatch() {
        if (!pwConfirm.value) {
            matchHint.textContent = '';
            pwConfirm.classList.remove('is-invalid');
            return;
        }
        if (pwInput.value === pwConfirm.value) {
            matchHint.innerHTML = '<i class="bi bi-check-circle-fill me-1" style="color:#22c55e;"></i><span style="color:#16a34a;font-weight:600;">Password cocok</span>';
            pwConfirm.classList.remove('is-invalid');
        } else {
            matchHint.innerHTML = '<i class="bi bi-x-circle-fill me-1" style="color:#ef4444;"></i><span style="color:#dc2626;font-weight:600;">Password tidak cocok</span>';
            pwConfirm.classList.add('is-invalid');
        }
    }

    pwConfirm.addEventListener('input', checkMatch);

    /* ── 5. Guard submit: blok jika password tidak cocok ── */
    document.getElementById('formEditProfile').addEventListener('submit', function (e) {
        if (pwInput.value && pwInput.value !== pwConfirm.value) {
            e.preventDefault();
            tampilkanToast('Password dan konfirmasi password tidak cocok.', 'error');
            pwConfirm.focus();
        }
    });

    /* ── 6. Label toggle switch ── */
    const isAktifToggle = document.getElementById('isAktif');
    const toggleInfo    = document.querySelector('.toggle-info span');

    function updateToggleLabel() {
        toggleInfo.textContent = isAktifToggle.checked
            ? 'Admin ini dapat login ke sistem.'
            : 'Admin ini tidak dapat login ke sistem.';
    }

    isAktifToggle.addEventListener('change', updateToggleLabel);
    updateToggleLabel();
})();
</script>
@endpush