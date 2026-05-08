@extends('layouts.admin')

@section('title', 'Data Pegawai')
@section('page-title', 'Data Pegawai')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">Beranda</a>
    </li>
    <li class="breadcrumb-item active">Data Pegawai</li>
@endsection

@push('styles')
<style>
    /* ══════════════════════════════════════════════
       TABEL & LAYOUT
    ══════════════════════════════════════════════ */
    .table-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    #tabelPegawai {
        table-layout: auto;
        width: 100%;
    }

    #tabelPegawai tbody td:nth-child(1),
    #tabelPegawai tbody td:nth-child(3),
    #tabelPegawai tbody td:nth-child(4),
    #tabelPegawai tbody td:nth-child(5),
    #tabelPegawai tbody td:nth-child(6),
    #tabelPegawai tbody td:nth-child(7),
    #tabelPegawai tbody td:nth-child(8) {
        text-align: center;
    }

    .table thead th {
        background: #f8fafc;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
        white-space: nowrap;
        padding: 0.75rem 0.8rem;
        text-align: center;
    }

    .table tbody td {
        font-size: 0.82rem;
        color: #334155;
        vertical-align: middle;
        padding: 0.75rem 0.8rem;
        border-color: #f1f5f9;
        white-space: nowrap;
    }

    .table tbody tr {
        transition: background 0.15s;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

    /* ══════════════════════════════════════════════
       AVATAR
    ══════════════════════════════════════════════ */
    .emp-avatar-sm {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a5f, #1a8a6e);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 0.75rem;
        flex-shrink: 0;
    }

    .emp-avatar-img {
        width: 32px; height: 32px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        border: 2px solid #e2e8f0;
    }

    /* ══════════════════════════════════════════════
       BADGE STATUS
    ══════════════════════════════════════════════ */
    .badge-status {
        font-size: 0.68rem;
        padding: 0.28rem 0.55rem;
        border-radius: 99px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* ══════════════════════════════════════════════
       FILTER BAR
    ══════════════════════════════════════════════ */
    .filter-bar {
        background: #fff;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.25rem;
        box-shadow: 0 1px 6px rgba(0,0,0,0.05);
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
    }

    .filter-bar input,
    .filter-bar select {
        font-size: 0.83rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 0.45rem 0.75rem;
    }

    .btn-tambah {
        background: #1a8a6e;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 0.45rem 0.9rem;
        font-size: 0.83rem;
        font-weight: 600;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
        transition: background 0.2s;
    }

    .btn-tambah:hover {
        background: #15755d;
        color: #fff;
    }

    .btn-reset-filter {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.45rem 0.75rem;
        font-size: 0.83rem;
        font-weight: 600;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }

    .btn-reset-filter:hover {
        background: #e2e8f0;
        color: #334155;
    }

    /* ══════════════════════════════════════════════
       TOMBOL AKSI
    ══════════════════════════════════════════════ */
    .action-group {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        justify-content: center;
    }

    .btn-aksi {
        position: relative;
        width: 30px; height: 30px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        cursor: pointer;
        text-decoration: none;
        flex-shrink: 0;
        overflow: hidden;
        transition: transform 0.18s cubic-bezier(0.34,1.56,0.64,1),
                    box-shadow 0.18s ease,
                    filter 0.18s ease;
    }

    .btn-aksi::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(255,255,255,0);
        transition: background 0.2s;
        border-radius: inherit;
    }

    .btn-aksi:hover::after {
        background: rgba(255,255,255,0.18);
    }

    .btn-aksi:hover {
        transform: translateY(-2px) scale(1.08);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .btn-aksi:active {
        transform: translateY(0) scale(0.96);
        box-shadow: none;
    }

    .btn-lihat {
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: #fff;
        box-shadow: 0 2px 6px rgba(59,130,246,0.35);
    }

    .btn-edit {
        background: linear-gradient(135deg, #f59e0b, #f97316);
        color: #fff;
        box-shadow: 0 2px 6px rgba(245,158,11,0.35);
    }

    .btn-hapus {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #fff;
        box-shadow: 0 2px 6px rgba(239,68,68,0.35);
    }

    .action-sep {
        width: 1px;
        height: 16px;
        background: #e2e8f0;
        flex-shrink: 0;
    }

    /* ══════════════════════════════════════════════
       PAGINATION CUSTOM
    ══════════════════════════════════════════════ */
    .pagination-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1rem;
        padding: 0.75rem 1rem;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 1px 6px rgba(0,0,0,0.05);
    }

    .pagination-info {
        font-size: 0.8rem;
        color: #64748b;
        white-space: nowrap;
    }

    .pagination-info strong {
        color: #1e293b;
    }

    .pg-nav {
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .pg-btn {
        min-width: 32px;
        height: 32px;
        padding: 0 0.5rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background 0.15s, color 0.15s, border-color 0.15s,
                    transform 0.15s, box-shadow 0.15s;
        line-height: 1;
        white-space: nowrap;
    }

    .pg-btn:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
        color: #1e293b;
        transform: translateY(-1px);
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }

    .pg-btn.active {
        background: linear-gradient(135deg, #1e3a5f, #1a8a6e);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 2px 8px rgba(26,138,110,0.4);
        cursor: default;
        transform: none;
    }

    .pg-btn.disabled,
    .pg-btn[aria-disabled="true"] {
        opacity: 0.38;
        cursor: not-allowed;
        pointer-events: none;
    }

    .pg-ellipsis {
        min-width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        color: #94a3b8;
        letter-spacing: 2px;
        user-select: none;
    }

    /* ══════════════════════════════════════════════
       MODAL KONFIRMASI HAPUS
    ══════════════════════════════════════════════ */
    #hapusOverlay {
        position: fixed;
        inset: 0;
        z-index: 1060;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.22s ease, visibility 0.22s ease;
    }

    #hapusOverlay.aktif {
        opacity: 1;
        visibility: visible;
    }

    .hapus-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 24px 60px rgba(0,0,0,0.18), 0 4px 16px rgba(0,0,0,0.08);
        width: 100%;
        max-width: 400px;
        margin: 1rem;
        padding: 2rem 2rem 1.75rem;
        text-align: center;
        transform: translateY(24px) scale(0.97);
        transition: transform 0.26s cubic-bezier(0.34,1.3,0.64,1), opacity 0.22s ease;
        opacity: 0;
    }

    #hapusOverlay.aktif .hapus-card {
        transform: translateY(0) scale(1);
        opacity: 1;
    }

    .hapus-icon-ring {
        width: 64px; height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fff1f2, #fee2e2);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.1rem;
        box-shadow: 0 0 0 8px rgba(239,68,68,0.08);
        font-size: 1.75rem;
        color: #ef4444;
    }

    #hapusOverlay.aktif .hapus-icon-ring {
        animation: iconPulse 0.5s ease 0.15s both;
    }

    @keyframes iconPulse {
        0%   { box-shadow: 0 0 0 0 rgba(239,68,68,0.35); }
        70%  { box-shadow: 0 0 0 14px rgba(239,68,68,0); }
        100% { box-shadow: 0 0 0 8px rgba(239,68,68,0.08); }
    }

    .hapus-judul {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.4rem;
    }

    .hapus-deskripsi {
        font-size: 0.84rem;
        color: #64748b;
        line-height: 1.55;
        margin-bottom: 1.5rem;
    }

    .hapus-nama-target {
        font-weight: 700;
        color: #ef4444;
    }

    .hapus-actions {
        display: flex;
        gap: 0.6rem;
        justify-content: center;
    }

    .btn-batal-modal {
        flex: 1;
        background: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 10px;
        padding: 0.6rem 1.2rem;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s, color 0.15s;
    }

    .btn-batal-modal:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .btn-hapus-confirm {
        flex: 1;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 0.6rem 1.2rem;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        transition: filter 0.15s, transform 0.1s;
        box-shadow: 0 2px 8px rgba(239,68,68,0.35);
    }

    .btn-hapus-confirm:hover {
        filter: brightness(1.08);
        transform: translateY(-1px);
    }

    .btn-hapus-confirm:active { transform: translateY(0); }

    .hapus-divider {
        height: 1px;
        background: #f1f5f9;
        margin: 0 -2rem 1.5rem;
    }
</style>
@endpush

@section('content')

{{-- Flash Success --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- Filter Bar --}}
<form method="GET" action="{{ route('pegawai.index') }}" class="filter-bar" id="filterForm">

    <i class="bi bi-funnel text-secondary"></i>

    <input type="text"
           name="search"
           id="searchInput"
           placeholder="Cari nama / jabatan / NIP..."
           class="form-control"
           style="max-width:220px;"
           value="{{ request('search') }}"
           autocomplete="off">

    <select name="status" id="filterStatus" class="form-select" style="max-width:160px;">
        <option value="">Semua Status</option>
        <option value="Tetap"   {{ request('status') === 'Tetap'   ? 'selected' : '' }}>Tetap</option>
        <option value="Kontrak" {{ request('status') === 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
        <option value="Magang"  {{ request('status') === 'Magang'  ? 'selected' : '' }}>Magang</option>
        <option value="Honorer" {{ request('status') === 'Honorer' ? 'selected' : '' }}>Honorer</option>
    </select>

    <select name="aktif" id="filterAktif" class="form-select" style="max-width:150px;">
        <option value="">Aktif & Non-Aktif</option>
        <option value="1" {{ request('aktif') === '1' ? 'selected' : '' }}>Aktif</option>
        <option value="0" {{ request('aktif') === '0' ? 'selected' : '' }}>Non-Aktif</option>
    </select>

    @if (request()->hasAny(['search', 'status', 'aktif']))
        <a href="{{ route('pegawai.index') }}" class="btn-reset-filter">
            <i class="bi bi-x-lg"></i> Reset
        </a>
    @endif

    <a href="{{ route('pegawai.create') }}" class="btn-tambah ms-auto">
        <i class="bi bi-plus-lg"></i> Tambah Pegawai
    </a>

    <span class="text-muted small">
        Total: <strong>{{ $pegawai->total() }}</strong> pegawai
    </span>

</form>

{{-- Tabel --}}
<div class="card table-card">
    <div class="table-responsive">
        <table class="table mb-0" id="tabelPegawai">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Pegawai</th>
                    <th>Departemen</th>
                    <th>Jabatan</th>
                    <th>Usia</th>
                    <th>Status</th>
                    <th>Aktif</th>
                    <th>Tgl Masuk</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pegawai as $index => $p)
                    <tr>
                        <td class="text-muted">{{ $pegawai->firstItem() + $index }}</td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if (!empty($p->foto) && Storage::disk('public')->exists($p->foto))
                                    <img src="{{ Storage::url($p->foto) }}"
                                         alt="Foto {{ $p->nama_lengkap }}"
                                         class="emp-avatar-img">
                                @else
                                    <div class="emp-avatar-sm" aria-hidden="true">
                                        {{ strtoupper(substr($p->nama_lengkap, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-semibold" style="color:#1e293b;">
                                        {{ $p->nama_lengkap }}
                                    </div>
                                    <div style="font-size:0.7rem;color:#94a3b8;">
                                        {{ $p->nip ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>{{ $p->departemen ?? '-' }}</td>
                        <td>{{ $p->jabatan }}</td>

                        <td class="text-muted text-center">
                            {{ $p->usia ? $p->usia . ' thn' : '-' }}
                        </td>

                        <td class="text-center">
                            @php
                                $statusColor = match($p->status_kepegawaian) {
                                    'Tetap'   => 'bg-primary-subtle text-primary',
                                    'Kontrak' => 'bg-warning-subtle text-warning',
                                    'Magang'  => 'bg-info-subtle text-info',
                                    'Honorer' => 'bg-secondary-subtle text-secondary',
                                    default   => 'bg-light text-dark',
                                };
                            @endphp
                            <span class="badge badge-status {{ $statusColor }}">
                                {{ $p->status_kepegawaian }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if($p->is_aktif)
                                <span class="badge badge-status bg-success-subtle text-success">Aktif</span>
                            @else
                                <span class="badge badge-status bg-danger-subtle text-danger">Non-Aktif</span>
                            @endif
                        </td>

                        <td class="text-muted text-center">
                            {{ $p->tanggal_masuk->format('d M Y') }}
                        </td>

                        <td>
                            <div class="action-group">
                                <a href="{{ route('pegawai.show', $p->id) }}"
                                   class="btn-aksi btn-lihat"
                                   title="Lihat Detail">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <span class="action-sep"></span>
                                <a href="{{ route('pegawai.edit', $p->id) }}"
                                   class="btn-aksi btn-edit"
                                   title="Edit Pegawai">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <span class="action-sep"></span>
                                <button type="button"
                                        class="btn-aksi btn-hapus"
                                        title="Hapus Pegawai"
                                        onclick="konfirmasiHapus({{ $p->id }}, '{{ addslashes($p->nama_lengkap) }}')">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            @if(request()->hasAny(['search', 'status', 'aktif']))
                                Tidak ada pegawai yang sesuai filter.
                            @else
                                Belum ada data pegawai.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     PAGINATION CUSTOM — SMART WINDOWED
════════════════════════════════════════════════ --}}
@if($pegawai->lastPage() > 1)
<div class="pagination-wrapper">

    <div class="pagination-info">
        Menampilkan
        <strong>{{ $pegawai->firstItem() }}</strong>–<strong>{{ $pegawai->lastItem() }}</strong>
        dari <strong>{{ $pegawai->total() }}</strong> pegawai
        &nbsp;·&nbsp; Halaman <strong>{{ $pegawai->currentPage() }}</strong> / {{ $pegawai->lastPage() }}
    </div>

    <nav class="pg-nav" aria-label="Navigasi halaman pegawai">

        {{-- Prev --}}
        @if($pegawai->onFirstPage())
            <span class="pg-btn disabled" aria-disabled="true">
                <i class="bi bi-chevron-left"></i>
            </span>
        @else
            <a class="pg-btn"
               href="{{ $pegawai->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
               aria-label="Halaman sebelumnya">
                <i class="bi bi-chevron-left"></i>
            </a>
        @endif

        @php
            $current  = $pegawai->currentPage();
            $last     = $pegawai->lastPage();
            $window   = 1;

            $pages = collect();
            $pages->push(1);
            if ($last >= 2) $pages->push(2);

            for ($i = max(3, $current - $window); $i <= min($last - 2, $current + $window); $i++) {
                $pages->push($i);
            }

            if ($last >= 4) $pages->push($last - 1);
            if ($last >= 3) $pages->push($last);

            $pages = $pages->unique()->sort()->values();
        @endphp

        @php $prev = null; @endphp

        @foreach($pages as $page)
            @if($prev !== null && $page - $prev > 1)
                <span class="pg-ellipsis">···</span>
            @endif

            @if($page === $current)
                <span class="pg-btn active" aria-current="page">{{ $page }}</span>
            @else
                <a class="pg-btn"
                   href="{{ $pegawai->url($page) }}&{{ http_build_query(request()->except('page')) }}"
                   aria-label="Halaman {{ $page }}">{{ $page }}</a>
            @endif

            @php $prev = $page; @endphp
        @endforeach

        {{-- Next --}}
        @if($pegawai->hasMorePages())
            <a class="pg-btn"
               href="{{ $pegawai->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
               aria-label="Halaman berikutnya">
                <i class="bi bi-chevron-right"></i>
            </a>
        @else
            <span class="pg-btn disabled" aria-disabled="true">
                <i class="bi bi-chevron-right"></i>
            </span>
        @endif

    </nav>

</div>
@endif

{{-- ══════════════════════════════════════════════
     OVERLAY KONFIRMASI HAPUS
════════════════════════════════════════════════ --}}
<div id="hapusOverlay" role="dialog" aria-modal="true" aria-labelledby="hapusJudul">
    <div class="hapus-card">
        <div class="hapus-icon-ring" aria-hidden="true">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <p class="hapus-judul" id="hapusJudul">Hapus Pegawai?</p>
        <p class="hapus-deskripsi">
            Anda akan menghapus data
            <span class="hapus-nama-target" id="hapusNamaTarget"></span>.
            <br>Data yang sudah dihapus <strong>tidak dapat dipulihkan</strong>.
        </p>
        <div class="hapus-divider"></div>
        <div class="hapus-actions">
            <button type="button" class="btn-batal-modal" onclick="tutupHapus()">Batal</button>
            <form id="formHapus" method="POST" action="#">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-hapus-confirm">
                    <i class="bi bi-trash3-fill"></i> Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ── Auto-submit saat select berubah ──
    ['filterStatus', 'filterAktif'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', function () {
                document.getElementById('filterForm').submit();
            });
        }
    });

    // ── Debounce search input (400ms) ──
    var debounceTimer;
    var searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                document.getElementById('filterForm').submit();
            }, 400);
        });
    }

    // ── Helper: selalu ambil elemen overlay segar dari DOM ──
    function getOverlay() {
        return document.getElementById('hapusOverlay');
    }

    // ── Handler penutup (didefinisikan di scope global agar bisa di-removeEventListener) ──
    function tutupJikaLuar(e) {
        if (e.target === getOverlay()) tutupHapus();
    }

    function tutupJikaEscape(e) {
        if (e.key === 'Escape') tutupHapus();
    }

    // ── Buka modal hapus ──
    function konfirmasiHapus(id, nama) {
        var overlay = getOverlay();
        document.getElementById('hapusNamaTarget').textContent = nama;
        document.getElementById('formHapus').action = '{{ url("pegawai") }}/' + id;
        overlay.classList.add('aktif');
        overlay.addEventListener('click', tutupJikaLuar);
        document.addEventListener('keydown', tutupJikaEscape);
    }

    // ── Tutup modal hapus ──
    function tutupHapus() {
        var overlay = getOverlay();
        overlay.classList.remove('aktif');
        overlay.removeEventListener('click', tutupJikaLuar);
        document.removeEventListener('keydown', tutupJikaEscape);
    }

    // ── Kunci scroll body saat overlay terbuka ──
    new MutationObserver(function () {
        document.body.style.overflow = getOverlay().classList.contains('aktif') ? 'hidden' : '';
    }).observe(document.getElementById('hapusOverlay'), {
        attributes: true,
        attributeFilter: ['class']
    });
</script>
@endpush