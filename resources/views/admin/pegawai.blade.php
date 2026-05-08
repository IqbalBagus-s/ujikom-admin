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
    /* ── Tabel & Layout ── */
    .table-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    /*
     * table-layout: auto  → browser ukur lebar tiap kolom dari kontennya.
     * Jauh lebih aman daripada fixed ketika konten bervariasi panjangnya.
     * Tidak perlu <colgroup> lebar eksplisit lagi.
     */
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
        padding: 0.75rem 0.8rem;   /* dikurangi sedikit agar hemat ruang */
        text-align: center;
    }

    .table tbody td {
        font-size: 0.82rem;
        color: #334155;
        vertical-align: middle;
        padding: 0.75rem 0.8rem;   /* selaras dengan thead */
        border-color: #f1f5f9;
        white-space: nowrap;       /* SEMUA sel tidak wrap — tidak ada pengecualian */
    }

    .table tbody tr {
        transition: background 0.15s;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

    /* ── Avatar: huruf (default) ── */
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

    /* ── Avatar: foto profil ── */
    .emp-avatar-img {
        width: 32px; height: 32px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        border: 2px solid #e2e8f0;
    }

    .badge-status {
        font-size: 0.68rem;
        padding: 0.28rem 0.55rem;
        border-radius: 99px;
        font-weight: 600;
        white-space: nowrap;
    }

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

    .action-group {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        justify-content: center;
    }

    .btn-aksi {
        width: 28px; height: 28px;   /* sedikit lebih kecil agar kolom aksi muat */
        border-radius: 7px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        cursor: pointer;
        transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
        text-decoration: none;
        flex-shrink: 0;
    }

    .btn-aksi:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.12);
    }

    .btn-aksi:active { transform: translateY(0); }

    .btn-lihat  { background: #eff6ff; color: #3b82f6; }
    .btn-lihat:hover  { background: #dbeafe; color: #2563eb; }
    .btn-edit   { background: #fffbeb; color: #d97706; }
    .btn-edit:hover   { background: #fef3c7; color: #b45309; }
    .btn-hapus  { background: #fff1f2; color: #ef4444; }
    .btn-hapus:hover  { background: #fee2e2; color: #dc2626; }

    /* ══════════════════════════════════════════════════════
       MODAL KONFIRMASI HAPUS
    ══════════════════════════════════════════════════════ */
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
        background: #ef4444;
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
        transition: background 0.15s, transform 0.1s;
    }

    .btn-hapus-confirm:hover {
        background: #dc2626;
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

{{-- Filter Bar --}}
<div class="filter-bar">
    <i class="bi bi-funnel text-secondary"></i>
    <input type="text" id="searchInput" placeholder="Cari nama / jabatan..."
           class="form-control" style="max-width:220px;">
    <select id="filterStatus" class="form-select" style="max-width:160px;">
        <option value="">Semua Status</option>
        <option value="Tetap">Tetap</option>
        <option value="Kontrak">Kontrak</option>
        <option value="Magang">Magang</option>
        <option value="Honorer">Honorer</option>
    </select>
    <select id="filterAktif" class="form-select" style="max-width:150px;">
        <option value="">Aktif & Non-Aktif</option>
        <option value="1">Aktif</option>
        <option value="0">Non-Aktif</option>
    </select>

    <a href="{{ route('pegawai.create') }}" class="btn-tambah ms-auto">
        <i class="bi bi-plus-lg"></i> Tambah Pegawai
    </a>

    <span class="text-muted small">
        Total: <strong>{{ $pegawai->total() }}</strong> pegawai
    </span>
</div>

{{-- Tabel --}}
<div class="card table-card">
    <div class="table-responsive">
        <table class="table mb-0" id="tabelPegawai">

            {{-- Tidak perlu colgroup eksplisit — table-layout:auto urus sendiri --}}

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

                        {{-- Avatar: foto jika ada, inisial jika tidak --}}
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
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('pegawai.edit', $p->id) }}"
                                   class="btn-aksi btn-edit"
                                   title="Edit Pegawai">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button"
                                        class="btn-aksi btn-hapus"
                                        title="Hapus Pegawai"
                                        onclick="konfirmasiHapus({{ $p->id }}, '{{ addslashes($p->nama_lengkap) }}')">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada data pegawai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-3 d-flex justify-content-end">
    {{ $pegawai->links('pagination::bootstrap-5') }}
</div>

{{-- Overlay Hapus --}}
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
                    <i class="bi bi-trash3"></i> Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const searchInput  = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const filterAktif  = document.getElementById('filterAktif');
    const rows         = document.querySelectorAll('#tabelPegawai tbody tr');

    function filterTable() {
        const search = searchInput.value.toLowerCase();
        const status = filterStatus.value.toLowerCase();
        const aktif  = filterAktif.value;

        rows.forEach(row => {
            const text       = row.innerText.toLowerCase();
            const statusCell = row.cells[5]?.innerText.trim().toLowerCase() ?? '';
            const aktifCell  = row.cells[6]?.innerText.trim().toLowerCase() ?? '';

            const matchSearch = text.includes(search);
            const matchStatus = !status || statusCell.includes(status);
            const matchAktif  = aktif === ''
                || (aktif === '1' && aktifCell === 'aktif')
                || (aktif === '0' && aktifCell === 'non-aktif');

            row.style.display = (matchSearch && matchStatus && matchAktif) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    filterStatus.addEventListener('change', filterTable);
    filterAktif.addEventListener('change', filterTable);

    const overlay = document.getElementById('hapusOverlay');

    function konfirmasiHapus(id, nama) {
        document.getElementById('hapusNamaTarget').textContent = nama;
        document.getElementById('formHapus').action = `{{ url('pegawai') }}/${id}`;
        overlay.classList.add('aktif');
        overlay.addEventListener('click', tutupJikaLuar);
        document.addEventListener('keydown', tutupJikaEscape);
    }

    function tutupHapus() {
        overlay.classList.remove('aktif');
        overlay.removeEventListener('click', tutupJikaLuar);
        document.removeEventListener('keydown', tutupJikaEscape);
    }

    function tutupJikaLuar(e) { if (e.target === overlay) tutupHapus(); }
    function tutupJikaEscape(e) { if (e.key === 'Escape') tutupHapus(); }

    new MutationObserver(() => {
        document.body.style.overflow = overlay.classList.contains('aktif') ? 'hidden' : '';
    }).observe(overlay, { attributes: true, attributeFilter: ['class'] });
</script>
@endpush