<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d6a9f 50%, #1a8a6e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            padding: 2rem 0;
        }

        .card-auth {
            width: 100%;
            max-width: 480px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.35);
        }

        .card-header-auth {
            background: linear-gradient(135deg, #1a8a6e, #2d6a9f);
            border-radius: 16px 16px 0 0;
            padding: 2rem;
            text-align: center;
        }

        .brand-icon {
            width: 64px;
            height: 64px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .form-control:focus {
            border-color: #2d6a9f;
            box-shadow: 0 0 0 0.2rem rgba(45, 106, 159, 0.2);
        }

        .btn-register {
            background: linear-gradient(135deg, #1a8a6e, #2d6a9f);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: opacity 0.2s;
        }

        .btn-register:hover { opacity: 0.9; }

        .input-group-text {
            background: #f8f9fa;
            border-right: none;
        }

        .form-control.icon-input { border-left: none; }

        .toggle-password {
            cursor: pointer;
            background: #f8f9fa;
            border-left: none;
        }

        /* ── Password Strength Bar ── */
        .password-strength {
            height: 3px;
            border-radius: 99px;
            background: #e2e8f0;
            margin-top: 0.5rem;
            overflow: hidden;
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

        /* ── Password Requirements Checklist ── */
        .pw-requirements {
            margin-top: 0.75rem;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 0.875rem 1rem;
        }

        .pw-requirements-title {
            font-size: 0.72rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.65rem;
        }

        .pw-req-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.45rem 1rem;
        }

        .pw-req-item {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.77rem;
            color: #94a3b8;
            transition: color 0.2s;
        }

        .pw-req-item.met {
            color: #16a34a;
        }

        .pw-req-icon {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            border: 1.5px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.58rem;
            flex-shrink: 0;
            transition: border-color 0.2s, background 0.2s;
        }

        .pw-req-item.met .pw-req-icon {
            background: #22c55e;
            border-color: #22c55e;
            color: #fff;
        }

        /* ── Match Hint ── */
        .match-hint {
            font-size: 0.74rem;
            margin-top: 0.3rem;
            min-height: 1rem;
        }
    </style>
</head>
<body>

<div class="card card-auth">
    <div class="card-header-auth">
        <div class="brand-icon">
            <i class="bi bi-person-plus-fill text-white fs-3"></i>
        </div>
        <h4 class="text-white mb-1 fw-bold">Buat Akun Admin</h4>
        <p class="text-white-50 mb-0 small">Sistem Manajemen Pegawai</p>
    </div>

    <div class="card-body p-4">

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person text-secondary"></i></span>
                    <input
                        type="text"
                        name="nama_lengkap"
                        class="form-control icon-input @error('nama_lengkap') is-invalid @enderror"
                        placeholder="Nama lengkap Anda"
                        value="{{ old('nama_lengkap') }}"
                        autofocus
                    >
                    @error('nama_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope text-secondary"></i></span>
                    <input
                        type="email"
                        name="email"
                        class="form-control icon-input @error('email') is-invalid @enderror"
                        placeholder="admin@example.com"
                        value="{{ old('email') }}"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- ══ PASSWORD ══ --}}
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock text-secondary"></i></span>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control icon-input @error('password') is-invalid @enderror"
                        placeholder="Minimal 8 karakter"
                    >
                    <span class="input-group-text toggle-password" onclick="togglePassword('password', 'eye-1')">
                        <i class="bi bi-eye" id="eye-1"></i>
                    </span>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Strength Bar --}}
                <div class="password-strength">
                    <div class="password-strength-bar" id="strengthBar"></div>
                </div>
                <span class="strength-label" id="strengthLabel"></span>

                {{-- Requirements Checklist --}}
                <div class="pw-requirements" id="pwRequirements" style="display:none;">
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

            {{-- ══ KONFIRMASI PASSWORD ══ --}}
            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary small">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill text-secondary"></i></span>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control icon-input"
                        placeholder="Ulangi password"
                    >
                    <span class="input-group-text toggle-password" onclick="togglePassword('password_confirmation', 'eye-2')">
                        <i class="bi bi-eye" id="eye-2"></i>
                    </span>
                </div>
                {{-- Match Hint --}}
                <div class="match-hint" id="matchHint"></div>
            </div>

            <button type="submit" class="btn btn-register btn-success w-100 text-white" id="btnDaftar">
                <i class="bi bi-person-check-fill me-2"></i>Buat Akun
            </button>
        </form>

        <hr class="my-4">

        <p class="text-center mb-0 small text-secondary">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Login di sini</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    'use strict';

    /* ── 1. Toggle Tampil / Sembunyikan Password ── */
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
    /* Expose ke inline onclick */
    window.togglePassword = togglePassword;

    /* ── 2. Password Strength & Requirements ── */
    const pwInput        = document.getElementById('password');
    const pwConfirm      = document.getElementById('password_confirmation');
    const strengthBar    = document.getElementById('strengthBar');
    const strengthLabel  = document.getElementById('strengthLabel');
    const matchHint      = document.getElementById('matchHint');
    const pwRequirements = document.getElementById('pwRequirements');

    const levels = [
        { pct: '0%',   bg: '',        label: '' },
        { pct: '25%',  bg: '#ef4444', label: 'Sangat Lemah' },
        { pct: '50%',  bg: '#f97316', label: 'Lemah' },
        { pct: '75%',  bg: '#eab308', label: 'Cukup' },
        { pct: '100%', bg: '#22c55e', label: 'Kuat' },
    ];

    const reqRules = {
        'req-length':  val => val.length >= 8,
        'req-upper':   val => /[A-Z]/.test(val),
        'req-number':  val => /[0-9]/.test(val),
        'req-special': val => /[^A-Za-z0-9]/.test(val),
    };

    function updateRequirements(val) {
        Object.entries(reqRules).forEach(([id, test]) => {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.toggle('met', test(val));
        });
    }

    function checkMatch() {
        if (!pwConfirm.value) {
            matchHint.innerHTML = '';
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

    pwInput.addEventListener('input', function () {
        const val = this.value;

        /* Tampilkan / sembunyikan checklist */
        pwRequirements.style.display = val.length > 0 ? 'block' : 'none';

        /* Hitung skor */
        let score = 0;
        if (val.length >= 8)          score++;
        if (/[A-Z]/.test(val))        score++;
        if (/[0-9]/.test(val))        score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const lvl = val.length === 0 ? levels[0] : levels[score];
        strengthBar.style.width      = lvl.pct;
        strengthBar.style.background = lvl.bg;
        strengthLabel.textContent    = lvl.label;
        strengthLabel.style.color    = lvl.bg || '#94a3b8';

        updateRequirements(val);
        checkMatch();
    });

    pwConfirm.addEventListener('input', checkMatch);

    /* ── 3. Guard Submit ── */
    document.querySelector('form').addEventListener('submit', function (e) {
        if (pwInput.value && pwInput.value !== pwConfirm.value) {
            e.preventDefault();
            matchHint.innerHTML = '<i class="bi bi-x-circle-fill me-1" style="color:#ef4444;"></i><span style="color:#dc2626;font-weight:600;">Password tidak cocok</span>';
            pwConfirm.focus();
        }
    });

})();
</script>
</body>
</html>