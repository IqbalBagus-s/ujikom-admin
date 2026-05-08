<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — SiPegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    {{-- Font Plus Jakarta Sans dimuat di sini agar konsisten di semua halaman --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 260px;
            --navy:      #1e3a5f;
            --navy-dark: #152a47;
            --teal:      #1a8a6e;
            --sidebar-text: rgba(255,255,255,0.75);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            margin: 0;
        }

        /* ── Sidebar ── */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--navy);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-brand .brand-icon {
            width: 40px; height: 40px;
            background: var(--teal);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-brand h6 {
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            margin: 0;
        }

        .sidebar-brand small {
            color: var(--sidebar-text);
            font-size: 0.72rem;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0;
            overflow-y: auto;
        }

        .nav-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.35);
            padding: 0.75rem 1.25rem 0.35rem;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1.25rem;
            color: var(--sidebar-text);
            font-size: 0.88rem;
            border-radius: 0;
            transition: background 0.15s, color 0.15s;
            border-left: 3px solid transparent;
            text-decoration: none;
        }

        .sidebar-nav .nav-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(255,255,255,0.07);
            color: #fff;
        }

        .sidebar-nav .nav-link.active {
            background: rgba(26,138,110,0.18);
            color: #fff;
            border-left-color: var(--teal);
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .admin-card {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 0.75rem;
        }

        /* admin-card sebagai link */
        a.admin-card {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 0.75rem;
            padding: 0.4rem 0.5rem;
            border-radius: 8px;
            transition: background 0.15s;
        }

        a.admin-card:hover {
            background: rgba(255,255,255,0.08);
        }

        .admin-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--teal);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 0.85rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .admin-info p {
            margin: 0;
            color: #fff;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 155px;
        }

        .admin-info span {
            font-size: 0.7rem;
            color: var(--sidebar-text);
        }

        .btn-logout {
            width: 100%;
            background: rgba(220,53,69,0.15);
            border: 1px solid rgba(220,53,69,0.25);
            color: #f87171;
            font-size: 0.82rem;
            padding: 0.45rem 0.75rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: background 0.2s;
        }

        .btn-logout:hover {
            background: rgba(220,53,69,0.3);
            color: #fff;
        }

        /* ── Main Content ── */
        #main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 500;
        }

        .topbar h5 {
            margin: 0;
            font-weight: 700;
            color: #1e293b;
            font-size: 1rem;
        }

        .topbar .breadcrumb {
            margin: 0;
            font-size: 0.78rem;
        }

        .page-body {
            flex: 1;
            padding: 1.75rem;
        }

        /* ── Mobile Toggle ── */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.4rem;
            color: #1e293b;
            cursor: pointer;
            padding: 0;
            margin-right: 0.75rem;
        }

        @media (max-width: 991px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.open {
                transform: translateX(0);
                box-shadow: 4px 0 20px rgba(0,0,0,0.25);
            }

            #main-content {
                margin-left: 0;
            }

            .sidebar-toggle { display: block; }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.45);
                z-index: 999;
            }

            .sidebar-overlay.show { display: block; }
        }

        /* ══════════════════════════════════════════════════════
           TOAST NOTIFIKASI — TENGAH ATAS
           Sistem notifikasi terpusat untuk seluruh halaman.
           Menggantikan Bootstrap alert yang sebelumnya ada
           di page-body. Dipanggil via tampilkanToast().
        ══════════════════════════════════════════════════════ */
        #toastContainer {
            position: fixed;
            top: 1.5rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2000;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            align-items: center;
            pointer-events: none;
        }

        .toast-item {
            background: #fff;
            border-radius: 12px;
            box-shadow:
                0 4px 24px rgba(0,0,0,0.12),
                0 1px 6px rgba(0,0,0,0.06);
            padding: 0.85rem 1.25rem 0.85rem 1rem;
            font-size: 0.84rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            min-width: 280px;
            max-width: 440px;
            border-left: 4px solid transparent;
            /* Masuk dari atas */
            transform: translateY(-120%);
            opacity: 0;
            transition:
                transform 0.38s cubic-bezier(0.34, 1.3, 0.64, 1),
                opacity   0.25s ease;
            pointer-events: auto;
            white-space: nowrap;
        }

        .toast-item.tampil {
            transform: translateY(0);
            opacity: 1;
        }

        .toast-item.sukses {
            border-color: #22c55e;
            color: #15803d;
        }

        .toast-item.sukses .toast-icon {
            color: #22c55e;
            font-size: 1rem;
        }

        .toast-item.error {
            border-color: #ef4444;
            color: #b91c1c;
        }

        .toast-item.error .toast-icon {
            color: #ef4444;
            font-size: 1rem;
        }

        .toast-close {
            margin-left: auto;
            background: none;
            border: none;
            cursor: pointer;
            color: inherit;
            opacity: 0.45;
            font-size: 0.9rem;
            line-height: 1;
            padding: 0 0 0 0.5rem;
            transition: opacity 0.15s;
            flex-shrink: 0;
        }

        .toast-close:hover { opacity: 0.85; }
    </style>
    @stack('styles')
</head>
<body>

{{--
    ─────────────────────────────────────────────────────────────
    DATA SESSION FLASH — dibaca JS, tidak dirender sebagai
    elemen visual. Dua tipe didukung: success dan error.
    ─────────────────────────────────────────────────────────────
--}}
@if(session('success'))
    <span id="sessionToast" data-pesan="{{ session('success') }}" data-tipe="sukses" hidden></span>
@elseif(session('error'))
    <span id="sessionToast" data-pesan="{{ session('error') }}" data-tipe="error" hidden></span>
@endif

{{-- Container Toast — tersedia di seluruh halaman --}}
<div id="toastContainer"></div>

{{-- Overlay Mobile --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

{{-- ═══ SIDEBAR ═══ --}}
<nav id="sidebar">
    <div class="sidebar-brand d-flex align-items-center gap-2">
        <div class="brand-icon">
            <i class="bi bi-people-fill text-white"></i>
        </div>
        <div>
            <h6>SiPegawai</h6>
            <small>Sistem Informasi Kepegawaian</small>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Beranda</span>
        </a>

        <a href="{{ route('pegawai.index') }}"
           class="nav-link {{ request()->routeIs('pegawai.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i>
            <span>Data Pegawai</span>
        </a>
    </div>

    <div class="sidebar-footer">
        {{-- Avatar + nama diklik → profile --}}
        <a href="{{ route('admin.profile') }}" class="admin-card text-decoration-none">
            @if($admin->foto ?? null)
                <img src="{{ Storage::url($admin->foto) }}"
                    alt="{{ $admin->nama_lengkap }}"
                    class="admin-avatar"
                    style="object-fit:cover;">
            @else
                <div class="admin-avatar">
                    {{ strtoupper(substr($admin->nama_lengkap ?? 'A', 0, 1)) }}
                </div>
            @endif
            <div class="admin-info">
                <p>{{ $admin->nama_lengkap ?? 'Administrator' }}</p>
                <span>{{ $admin->email ?? '' }}</span>
            </div>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>
</nav>

{{-- ═══ MAIN CONTENT ═══ --}}
<div id="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center">
            <button class="sidebar-toggle" onclick="openSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div>
                <h5>@yield('page-title', 'Dashboard')</h5>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="page-body">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    /* ── Sidebar Mobile ── */
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('show');
    }

    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }

    /* ══════════════════════════════════════════════════════
       TOAST — fungsi global, bisa dipanggil dari halaman
       manapun yang extends layout ini.

       Penggunaan:
         tampilkanToast('Pesan sukses');
         tampilkanToast('Terjadi kesalahan', 'error');
         tampilkanToast('Pesan singkat', 'sukses', 2000);
    ══════════════════════════════════════════════════════ */
    function tampilkanToast(pesan, tipe = 'sukses', durasi = 3500) {
        const container = document.getElementById('toastContainer');

        const ikon = tipe === 'sukses'
            ? '<i class="bi bi-check-circle-fill toast-icon"></i>'
            : '<i class="bi bi-x-circle-fill toast-icon"></i>';

        const toast = document.createElement('div');
        toast.className = `toast-item ${tipe}`;
        toast.innerHTML = `
            ${ikon}
            <span>${pesan}</span>
            <button class="toast-close" aria-label="Tutup"
                    onclick="this.closest('.toast-item').remove()">
                <i class="bi bi-x"></i>
            </button>
        `;

        container.appendChild(toast);

        /* Dua rAF: pastikan elemen sudah di-mount sebelum
           class .tampil ditambahkan agar CSS transition terpicu */
        requestAnimationFrame(() => {
            requestAnimationFrame(() => toast.classList.add('tampil'));
        });

        /* Auto-hilang setelah durasi */
        setTimeout(() => {
            toast.classList.remove('tampil');
            toast.addEventListener('transitionend', () => toast.remove(), { once: true });
        }, durasi);
    }

    /* Baca session flash yang dirender server, lalu tampilkan toast */
    const sessionToastEl = document.getElementById('sessionToast');
    if (sessionToastEl) {
        tampilkanToast(
            sessionToastEl.dataset.pesan,
            sessionToastEl.dataset.tipe ?? 'sukses'
        );
    }
</script>
@stack('scripts')
</body>
</html>