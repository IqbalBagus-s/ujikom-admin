@extends('layouts.admin')

@section('title', 'Detail Pegawai — ' . $pegawai->nama_lengkap)
@section('page-title', 'Detail Pegawai')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">Beranda</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('pegawai.index') }}" class="text-decoration-none">Data Pegawai</a>
    </li>
    <li class="breadcrumb-item active">{{ $pegawai->nama_lengkap }}</li>
@endsection

@push('styles')
<style>
    /* ── Layout ── */
    .show-grid {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 1.25rem;
        align-items: start;
    }

    @media (max-width: 900px) {
        .show-grid {
            grid-template-columns: 1fr;
        }
    }

    /* ── Card base ── */
    .show-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        border: none;
        overflow: hidden;
    }

    /* ── Profil card (kiri) ── */
    .profile-card {
        text-align: center;
    }

    .profile-header {
        /* gradient navy-teal sesuai brand sidebar */
        background: linear-gradient(135deg, #1e3a5f 0%, #1a8a6e 100%);
        padding: 2rem 1.5rem 3.5rem;
        position: relative;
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
        letter-spacing: -1px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.18);
    }

    .profile-body {
        padding: 0 1.5rem 1.5rem;
        margin-top: -1.75rem;
        position: relative;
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

    .status-pill.aktif {
        background: #dcfce7;
        color: #16a34a;
    }

    .status-pill.nonaktif {
        background: #fee2e2;
        color: #dc2626;
    }

    .profile-name {
        font-size: 1.05rem;
        font-weight: 800;
        color: #1e293b;
        margin: 0.1rem 0 0.15rem;
        line-height: 1.3;
    }

    .profile-jabatan {
        font-size: 0.8rem;
        color: #64748b;
        margin: 0;
    }

    .profile-nip {
        font-size: 0.72rem;
        color: #94a3b8;
        font-family: 'Courier New', monospace;
        letter-spacing: 0.5px;
        margin-top: 0.15rem;
    }

    .profile-divider {
        border: none;
        border-top: 1px solid #f1f5f9;
        margin: 1rem 0;
    }

    /* Info baris di profil card */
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

    .profile-info-row span {
        word-break: break-word;
    }

    /* Badge kepegawaian kecil */
    .badge-kepeg {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.25rem 0.55rem;
        border-radius: 99px;
    }

    /* ── Tombol aksi ── */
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

    .btn-edit-full:hover {
        background: #15755d;
        color: #fff;
    }

    .btn-back-full {
        width: 100%;
        background: #f1f5f9;
        color: #475569;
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
    }

    .btn-back-full:hover {
        background: #e2e8f0;
        color: #334155;
    }

    /* ── Panel kanan ── */
    .section-card {
        margin-bottom: 1.25rem;
    }

    .section-card:last-child {
        margin-bottom: 0;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .section-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .section-icon.navy  { background: #eff6ff; color: #1e3a5f; }
    .section-icon.teal  { background: #f0fdf4; color: #1a8a6e; }
    .section-icon.amber { background: #fffbeb; color: #d97706; }
    .section-icon.rose  { background: #fff1f2; color: #e11d48; }

    .section-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .section-body {
        padding: 1.1rem 1.25rem;
    }

    /* Grid field 2 kolom */
    .field-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.9rem 1.5rem;
    }

    @media (max-width: 600px) {
        .field-grid { grid-template-columns: 1fr; }
    }

    .field-item {}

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

    /* Masa kerja highlight */
    .masa-kerja-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: linear-gradient(135deg, #eff6ff, #f0fdf4);
        border: 1px solid #bfdbfe;
        color: #1e3a5f;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 0.35rem 0.8rem;
        border-radius: 99px;
    }

    /* Gaji block */
    .gaji-block {
        background: linear-gradient(135deg, #f0fdf4, #eff6ff);
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        padding: 0.9rem 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .gaji-icon {
        width: 40px;
        height: 40px;
        background: #1a8a6e;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .gaji-label {
        font-size: 0.7rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 0.1rem;
    }

    .gaji-value {
        font-size: 1.15rem;
        font-weight: 800;
        color: #1e3a5f;
        letter-spacing: -0.3px;
    }

    /* Alert nonaktif */
    .alert-nonaktif {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        margin-bottom: 1.25rem;
        font-size: 0.82rem;
        color: #be123c;
    }

    .alert-nonaktif i {
        font-size: 1rem;
        margin-top: 1px;
        flex-shrink: 0;
    }

    /* Alamat block */
    .alamat-block {
        background: #f8fafc;
        border-radius: 8px;
        padding: 0.7rem 0.9rem;
        font-size: 0.83rem;
        color: #334155;
        line-height: 1.6;
    }
</style>
@endpush

@section('content')


<div class="show-grid">

    {{-- ════ KOLOM KIRI: Profil Card ════ --}}
    <div>
        <div class="show-card profile-card">

            {{-- Header gradien --}}
            <div class="profile-header"></div>

            {{-- Body profil --}}
            <div class="profile-body">

                {{-- Foto atau inisial --}}
                @if($pegawai->foto)
                    <img src="{{ Storage::url($pegawai->foto) }}"
                        alt="{{ $pegawai->nama_lengkap }}"
                        class="profile-avatar"
                        style="margin-top: -3rem;">
                @else
                    <div class="profile-avatar-initials" style="margin-top: -3rem;">
                        {{ strtoupper(substr($pegawai->nama_lengkap ?? 'A', 0, 1)) }}
                    </div>
                @endif

                {{-- Status aktif --}}
                <div class="mt-2">
                    @if($pegawai->is_aktif)
                        <span class="status-pill aktif">
                            <i class="bi bi-circle-fill" style="font-size:0.5rem;"></i> Aktif
                        </span>
                    @else
                        <span class="status-pill nonaktif">
                            <i class="bi bi-circle-fill" style="font-size:0.5rem;"></i> Non-Aktif
                        </span>
                    @endif
                </div>

                <div class="profile-name">{{ $pegawai->nama_lengkap }}</div>
                <div class="profile-jabatan">{{ $pegawai->jabatan }}</div>
                @if($pegawai->nip)
                    <div class="profile-nip">NIP: {{ $pegawai->nip }}</div>
                @endif

                <hr class="profile-divider">

                {{-- Info ringkas --}}
                @if($pegawai->departemen)
                    <div class="profile-info-row">
                        <i class="bi bi-building"></i>
                        <span>{{ $pegawai->departemen }}
                            @if($pegawai->divisi)
                                <span style="color:#94a3b8;"> / {{ $pegawai->divisi }}</span>
                            @endif
                        </span>
                    </div>
                @endif

                @if($pegawai->email)
                    <div class="profile-info-row">
                        <i class="bi bi-envelope"></i>
                        <span>{{ $pegawai->email }}</span>
                    </div>
                @endif

                @if($pegawai->no_telpon)
                    <div class="profile-info-row">
                        <i class="bi bi-telephone"></i>
                        <span>{{ $pegawai->no_telpon }}</span>
                    </div>
                @endif

                <div class="profile-info-row">
                    <i class="bi bi-person"></i>
                    <span>{{ $pegawai->jenis_kelamin_lengkap }}</span>
                </div>

                @if($pegawai->usia)
                    <div class="profile-info-row">
                        <i class="bi bi-calendar3"></i>
                        <span>{{ $pegawai->usia }} tahun</span>
                    </div>
                @endif

                <hr class="profile-divider">

                {{-- Badge status kepegawaian --}}
                @php
                    $badgeColor = match($pegawai->status_kepegawaian) {
                        'Tetap'   => 'bg-primary-subtle text-primary',
                        'Kontrak' => 'bg-warning-subtle text-warning',
                        'Magang'  => 'bg-info-subtle text-info',
                        'Honorer' => 'bg-secondary-subtle text-secondary',
                        default   => 'bg-light text-dark',
                    };
                @endphp
                <div class="mb-1" style="font-size:0.7rem;color:#94a3b8;font-weight:700;text-transform:uppercase;letter-spacing:.5px;">
                    Status Kepegawaian
                </div>
                <span class="badge badge-kepeg {{ $badgeColor }}">
                    {{ $pegawai->status_kepegawaian }}
                </span>

                <hr class="profile-divider">

                {{-- Tombol aksi --}}
                <a href="{{ route('pegawai.index') }}" class="btn-back-full mb-2">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>

    {{-- ════ KOLOM KANAN ════ --}}
    <div>

        {{-- ── 1. Informasi Kepegawaian ── --}}
        <div class="show-card section-card">
            <div class="section-header">
                <div class="section-icon navy">
                    <i class="bi bi-briefcase-fill"></i>
                </div>
                <h6 class="section-title">Informasi Kepegawaian</h6>
            </div>
            <div class="section-body">

                {{-- Masa kerja chip --}}
                <div class="mb-3">
                    <span class="masa-kerja-chip">
                        <i class="bi bi-clock-history"></i>
                        Masa Kerja: {{ $pegawai->masa_kerja }}
                    </span>
                </div>

                <div class="field-grid">
                    <div class="field-item">
                        <div class="field-label">Jabatan</div>
                        <div class="field-value">{{ $pegawai->jabatan }}</div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Departemen</div>
                        <div class="field-value {{ !$pegawai->departemen ? 'muted' : '' }}">
                            {{ $pegawai->departemen ?? 'Tidak diisi' }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Divisi</div>
                        <div class="field-value {{ !$pegawai->divisi ? 'muted' : '' }}">
                            {{ $pegawai->divisi ?? 'Tidak diisi' }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Tanggal Masuk</div>
                        <div class="field-value">{{ $pegawai->tanggal_masuk->format('d M Y') }}</div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Status Kepegawaian</div>
                        <div class="field-value">{{ $pegawai->status_kepegawaian }}</div>
                    </div>
                    @if(in_array($pegawai->status_kepegawaian, ['Kontrak', 'Magang']) && $pegawai->tanggal_berakhir_kontrak)
                        <div class="field-item">
                            <div class="field-label">Berakhir Kontrak</div>
                            <div class="field-value {{ $pegawai->tanggal_berakhir_kontrak->isPast() ? 'text-danger' : '' }}">
                                {{ $pegawai->tanggal_berakhir_kontrak->format('d M Y') }}
                                @if($pegawai->tanggal_berakhir_kontrak->isPast())
                                    <span style="font-size:0.7rem;">(Sudah lewat)</span>
                                @elseif($pegawai->tanggal_berakhir_kontrak->diffInDays(now()) <= 30)
                                    <span style="font-size:0.7rem;color:#d97706;">({{ $pegawai->tanggal_berakhir_kontrak->diffForHumans() }})</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                @if($pegawai->gaji_pokok)
                    <div class="mt-3">
                        <div class="gaji-block">
                            <div class="gaji-icon">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                            <div>
                                <div class="gaji-label">Gaji Pokok</div>
                                <div class="gaji-value">
                                    Rp {{ number_format($pegawai->gaji_pokok, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>

        {{-- ── 2. Data Pribadi ── --}}
        <div class="show-card section-card">
            <div class="section-header">
                <div class="section-icon teal">
                    <i class="bi bi-person-vcard-fill"></i>
                </div>
                <h6 class="section-title">Data Pribadi</h6>
            </div>
            <div class="section-body">
                <div class="field-grid">
                    <div class="field-item">
                        <div class="field-label">Nama Lengkap</div>
                        <div class="field-value">{{ $pegawai->nama_lengkap }}</div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">NIP</div>
                        <div class="field-value {{ !$pegawai->nip ? 'muted' : '' }}"
                             style="font-family: 'Courier New', monospace; font-size:0.82rem;">
                            {{ $pegawai->nip ?? 'Tidak ada' }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Jenis Kelamin</div>
                        <div class="field-value">{{ $pegawai->jenis_kelamin_lengkap }}</div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Tempat, Tgl Lahir</div>
                        <div class="field-value">
                            {{ $pegawai->tempat_lahir }},
                            {{ $pegawai->tanggal_lahir->format('d M Y') }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Usia</div>
                        <div class="field-value">{{ $pegawai->usia ? $pegawai->usia . ' tahun' : '-' }}</div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Agama</div>
                        <div class="field-value {{ !$pegawai->agama ? 'muted' : '' }}">
                            {{ $pegawai->agama ?? 'Tidak diisi' }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Status Pernikahan</div>
                        <div class="field-value {{ !$pegawai->status_pernikahan ? 'muted' : '' }}">
                            {{ $pegawai->status_pernikahan ?? 'Tidak diisi' }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">No. KTP</div>
                        <div class="field-value {{ !$pegawai->no_ktp ? 'muted' : '' }}"
                             style="font-family: 'Courier New', monospace; font-size:0.82rem;">
                            {{ $pegawai->no_ktp ?? 'Tidak diisi' }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">No. Telepon</div>
                        <div class="field-value {{ !$pegawai->no_telpon ? 'muted' : '' }}">
                            {{ $pegawai->no_telpon ?? 'Tidak diisi' }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Email</div>
                        <div class="field-value {{ !$pegawai->email ? 'muted' : '' }}">
                            {{ $pegawai->email ?? 'Tidak diisi' }}
                        </div>
                    </div>
                </div>

                @if($pegawai->alamat)
                    <div class="mt-3">
                        <div class="field-label mb-1">Alamat</div>
                        <div class="alamat-block">{{ $pegawai->alamat }}</div>
                    </div>
                @endif
            </div>
        </div>

        {{-- ── 3. Pendidikan ── --}}
        <div class="show-card section-card">
            <div class="section-header">
                <div class="section-icon amber">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <h6 class="section-title">Riwayat Pendidikan</h6>
            </div>
            <div class="section-body">
                <div class="field-grid">
                    <div class="field-item">
                        <div class="field-label">Pendidikan Terakhir</div>
                        <div class="field-value {{ !$pegawai->pendidikan_terakhir ? 'muted' : '' }}">
                            {{ $pegawai->pendidikan_terakhir ?? 'Tidak diisi' }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Jurusan / Prodi</div>
                        <div class="field-value {{ !$pegawai->jurusan ? 'muted' : '' }}">
                            {{ $pegawai->jurusan ?? 'Tidak diisi' }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Institusi</div>
                        <div class="field-value {{ !$pegawai->nama_institusi ? 'muted' : '' }}">
                            {{ $pegawai->nama_institusi ?? 'Tidak diisi' }}
                        </div>
                    </div>
                    <div class="field-item">
                        <div class="field-label">Tahun Lulus</div>
                        <div class="field-value {{ !$pegawai->tahun_lulus ? 'muted' : '' }}">
                            {{ $pegawai->tahun_lulus ?? 'Tidak diisi' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>{{-- end kolom kanan --}}
</div>{{-- end show-grid --}}

@endsection