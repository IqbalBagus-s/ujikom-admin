@extends('layouts.admin')

@section('title', 'Edit Pegawai')
@section('page-title', 'Edit Pegawai')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">Beranda</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('pegawai.index') }}" class="text-decoration-none">Data Pegawai</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('pegawai.show', $pegawai->id) }}" class="text-decoration-none">
            {{ $pegawai->nama_lengkap }}
        </a>
    </li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@push('styles')
<style>
    .form-card {
        background: #fff;
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        padding: 1.75rem;
        margin-bottom: 1.25rem;
    }

    .section-title {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #64748b;
        padding-bottom: 0.6rem;
        border-bottom: 2px solid #f1f5f9;
        margin-bottom: 1.25rem;
    }

    .form-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.35rem;
    }

    .form-control,
    .form-select {
        font-size: 0.83rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 0.5rem 0.75rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #1a8a6e;
        box-shadow: 0 0 0 3px rgba(26,138,110,0.1);
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #ef4444;
    }

    .form-control[readonly] {
        background: #f8fafc;
        color: #64748b;
        cursor: not-allowed;
        border-style: dashed;
    }

    .invalid-feedback {
        font-size: 0.75rem;
    }

    .required-mark {
        color: #ef4444;
    }

    .usia-hint {
        font-size: 0.72rem;
        color: #94a3b8;
        margin-top: 0.25rem;
    }

    .btn-simpan {
        background: #1a8a6e;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 0.55rem 1.5rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: background 0.2s;
        cursor: pointer;
    }

    .btn-simpan:hover {
        background: #15755d;
        color: #fff;
    }

    .btn-batal {
        background: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 8px;
        padding: 0.55rem 1.25rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
        transition: background 0.2s;
    }

    .btn-batal:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    /* Banner info pegawai di bagian atas form */
    .edit-banner {
        background: linear-gradient(135deg, #1e3a5f 0%, #1a8a6e 100%);
        border-radius: 14px;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #fff;
    }

    .edit-banner .emp-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        font-weight: 700;
        flex-shrink: 0;
        border: 2px solid rgba(255,255,255,0.35);
        overflow: hidden;
    }

    .edit-banner .emp-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .edit-banner .emp-name {
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: 0.15rem;
    }

    .edit-banner .emp-meta {
        font-size: 0.78rem;
        opacity: 0.8;
    }

    .foto-preview-wrap {
        position: relative;
        display: inline-block;
    }

    .foto-preview-wrap img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #e2e8f0;
    }

    .foto-preview-wrap .badge-foto-ada {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #1a8a6e;
        border: 2px solid #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.6rem;
        color: #fff;
    }
</style>
@endpush

@section('content')

{{-- Banner Info Pegawai --}}
<div class="edit-banner">
    <div class="emp-avatar">
        @if($pegawai->foto)
            <img src="{{ asset('storage/' . $pegawai->foto) }}" alt="{{ $pegawai->nama_lengkap }}">
        @else
            {{ strtoupper(substr($pegawai->nama_lengkap, 0, 1)) }}
        @endif
    </div>
    <div>
        <div class="emp-name">{{ $pegawai->nama_lengkap }}</div>
        <div class="emp-meta">
            {{ $pegawai->jabatan }}
            @if($pegawai->departemen)
                &bull; {{ $pegawai->departemen }}
            @endif
            &bull; NIP: {{ $pegawai->nip ?? '-' }}
        </div>
    </div>
    <div class="ms-auto text-end">
        <div style="font-size:0.7rem;opacity:0.7;">Masa Kerja</div>
        <div style="font-size:0.88rem;font-weight:600;">{{ $pegawai->masa_kerja }}</div>
    </div>
</div>

<form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @method('PUT')

    {{-- ══════════════════════════════
         IDENTITAS DIRI
    ══════════════════════════════ --}}
    <div class="form-card">
        <div class="section-title">
            <i class="bi bi-person-vcard me-1"></i> Identitas Diri
        </div>

        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">
                    NIP <span class="required-mark">*</span>
                </label>
                <input type="text" name="nip"
                       value="{{ old('nip', $pegawai->nip) }}"
                       class="form-control @error('nip') is-invalid @enderror"
                       placeholder="Nomor Induk Pegawai">
                @error('nip')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label">
                    Nama Lengkap <span class="required-mark">*</span>
                </label>
                <input type="text" name="nama_lengkap"
                       value="{{ old('nama_lengkap', $pegawai->nama_lengkap) }}"
                       class="form-control @error('nama_lengkap') is-invalid @enderror"
                       placeholder="Nama lengkap sesuai KTP" required>
                @error('nama_lengkap')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">
                    Tempat Lahir <span class="required-mark">*</span>
                </label>
                <input type="text" name="tempat_lahir"
                       value="{{ old('tempat_lahir', $pegawai->tempat_lahir) }}"
                       class="form-control @error('tempat_lahir') is-invalid @enderror"
                       placeholder="Kota kelahiran" required>
                @error('tempat_lahir')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">
                    Tanggal Lahir <span class="required-mark">*</span>
                </label>
                <input type="date" name="tanggal_lahir"
                       id="tanggalLahir"
                       value="{{ old('tanggal_lahir', $pegawai->tanggal_lahir->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_lahir') is-invalid @enderror"
                       required>
                @error('tanggal_lahir')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Usia</label>
                <input type="text" id="usiaDisplay"
                       class="form-control"
                       placeholder="Otomatis terisi"
                       readonly>
                <div class="usia-hint">
                    <i class="bi bi-info-circle"></i>
                    Dihitung otomatis dari tanggal lahir
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">
                    Jenis Kelamin <span class="required-mark">*</span>
                </label>
                <select name="jenis_kelamin"
                        class="form-select @error('jenis_kelamin') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih --</option>
                    <option value="L" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Agama</label>
                <select name="agama"
                        class="form-select @error('agama') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                        <option value="{{ $agama }}"
                            {{ old('agama', $pegawai->agama) === $agama ? 'selected' : '' }}>
                            {{ $agama }}
                        </option>
                    @endforeach
                </select>
                @error('agama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Status Pernikahan</label>
                <select name="status_pernikahan"
                        class="form-select @error('status_pernikahan') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach(['Belum Menikah', 'Menikah', 'Cerai Hidup', 'Cerai Mati'] as $sp)
                        <option value="{{ $sp }}"
                            {{ old('status_pernikahan', $pegawai->status_pernikahan) === $sp ? 'selected' : '' }}>
                            {{ $sp }}
                        </option>
                    @endforeach
                </select>
                @error('status_pernikahan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">No. KTP</label>
                <input type="text" name="no_ktp"
                       value="{{ old('no_ktp', $pegawai->no_ktp) }}"
                       class="form-control @error('no_ktp') is-invalid @enderror"
                       placeholder="16 digit NIK" maxlength="16">
                @error('no_ktp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telpon"
                       value="{{ old('no_telpon', $pegawai->no_telpon) }}"
                       class="form-control @error('no_telpon') is-invalid @enderror"
                       placeholder="08xxxxxxxxxx">
                @error('no_telpon')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                       value="{{ old('email', $pegawai->email) }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="email@domain.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="2"
                          class="form-control @error('alamat') is-invalid @enderror"
                          placeholder="Alamat lengkap sesuai KTP">{{ old('alamat', $pegawai->alamat) }}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    {{-- ══════════════════════════════
         RIWAYAT PENDIDIKAN
    ══════════════════════════════ --}}
    <div class="form-card">
        <div class="section-title">
            <i class="bi bi-mortarboard me-1"></i> Riwayat Pendidikan
        </div>

        <div class="row g-3">

            <div class="col-md-3">
                <label class="form-label">Pendidikan Terakhir</label>
                <select name="pendidikan_terakhir"
                        class="form-select @error('pendidikan_terakhir') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach(['SD', 'SMP', 'SMA/SMK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'] as $pend)
                        <option value="{{ $pend }}"
                            {{ old('pendidikan_terakhir', $pegawai->pendidikan_terakhir) === $pend ? 'selected' : '' }}>
                            {{ $pend }}
                        </option>
                    @endforeach
                </select>
                @error('pendidikan_terakhir')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Jurusan / Prodi</label>
                <input type="text" name="jurusan"
                       value="{{ old('jurusan', $pegawai->jurusan) }}"
                       class="form-control @error('jurusan') is-invalid @enderror"
                       placeholder="Nama jurusan">
                @error('jurusan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Nama Institusi</label>
                <input type="text" name="nama_institusi"
                       value="{{ old('nama_institusi', $pegawai->nama_institusi) }}"
                       class="form-control @error('nama_institusi') is-invalid @enderror"
                       placeholder="Universitas / Sekolah">
                @error('nama_institusi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-2">
                <label class="form-label">Tahun Lulus</label>
                <input type="number" name="tahun_lulus"
                       value="{{ old('tahun_lulus', $pegawai->tahun_lulus) }}"
                       class="form-control @error('tahun_lulus') is-invalid @enderror"
                       placeholder="{{ date('Y') }}"
                       min="1970" max="{{ date('Y') }}">
                @error('tahun_lulus')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    {{-- ══════════════════════════════
         DATA PEKERJAAN
    ══════════════════════════════ --}}
    <div class="form-card">
        <div class="section-title">
            <i class="bi bi-briefcase me-1"></i> Data Pekerjaan
        </div>

        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">
                    Jabatan <span class="required-mark">*</span>
                </label>
                <input type="text" name="jabatan"
                       value="{{ old('jabatan', $pegawai->jabatan) }}"
                       class="form-control @error('jabatan') is-invalid @enderror"
                       placeholder="Jabatan / posisi" required>
                @error('jabatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Departemen</label>
                <input type="text" name="departemen"
                       value="{{ old('departemen', $pegawai->departemen) }}"
                       class="form-control @error('departemen') is-invalid @enderror"
                       placeholder="Nama departemen">
                @error('departemen')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Divisi</label>
                <input type="text" name="divisi"
                       value="{{ old('divisi', $pegawai->divisi) }}"
                       class="form-control @error('divisi') is-invalid @enderror"
                       placeholder="Nama divisi">
                @error('divisi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">
                    Tanggal Masuk <span class="required-mark">*</span>
                </label>
                <input type="date" name="tanggal_masuk"
                       value="{{ old('tanggal_masuk', $pegawai->tanggal_masuk->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_masuk') is-invalid @enderror"
                       required>
                @error('tanggal_masuk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">
                    Status Kepegawaian <span class="required-mark">*</span>
                </label>
                <select name="status_kepegawaian" id="statusKepegawaian"
                        class="form-select @error('status_kepegawaian') is-invalid @enderror"
                        required>
                    <option value="">-- Pilih --</option>
                    @foreach(['Tetap', 'Kontrak', 'Magang', 'Honorer'] as $sk)
                        <option value="{{ $sk }}"
                            {{ old('status_kepegawaian', $pegawai->status_kepegawaian) === $sk ? 'selected' : '' }}>
                            {{ $sk }}
                        </option>
                    @endforeach
                </select>
                @error('status_kepegawaian')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @php
                $showKontrak = in_array(
                    old('status_kepegawaian', $pegawai->status_kepegawaian),
                    ['Kontrak', 'Magang']
                );
            @endphp
            <div class="col-md-4" id="wrapperTglKontrak"
                 style="display:{{ $showKontrak ? 'block' : 'none' }};">
                <label class="form-label">Tanggal Berakhir Kontrak</label>
                <input type="date" name="tanggal_berakhir_kontrak"
                       value="{{ old('tanggal_berakhir_kontrak', $pegawai->tanggal_berakhir_kontrak?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_berakhir_kontrak') is-invalid @enderror">
                @error('tanggal_berakhir_kontrak')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Gaji Pokok (Rp)</label>
                <input type="number" name="gaji_pokok"
                       value="{{ old('gaji_pokok', $pegawai->gaji_pokok) }}"
                       class="form-control @error('gaji_pokok') is-invalid @enderror"
                       placeholder="0" min="0" step="1000">
                @error('gaji_pokok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    {{-- ══════════════════════════════
         DATA TAMBAHAN
    ══════════════════════════════ --}}
    <div class="form-card">
        <div class="section-title">
            <i class="bi bi-sliders me-1"></i> Data Tambahan
        </div>

        <div class="row g-3">

            <div class="col-md-5">
                <label class="form-label">Foto Pegawai</label>
                <input type="file" name="foto" accept="image/jpeg,image/png"
                       class="form-control @error('foto') is-invalid @enderror"
                       id="inputFoto">
                <div class="form-text" style="font-size:0.72rem;color:#94a3b8;">
                    Format JPG / PNG, maksimal 2 MB.
                    Kosongkan jika tidak ingin mengganti foto.
                </div>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3 d-flex flex-column">
                <label class="form-label">Foto Saat Ini</label>
                <div class="foto-preview-wrap">
                    <img id="previewFoto"
                         src="{{ $pegawai->foto
                                    ? asset('storage/' . $pegawai->foto)
                                    : asset('img/avatar-default.png') }}"
                         alt="Preview foto">
                    @if($pegawai->foto)
                        <div class="badge-foto-ada">
                            <i class="bi bi-check"></i>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-4 d-flex flex-column justify-content-center">
                <label class="form-label">Status Aktif</label>
                <div class="form-check form-switch mt-1">
                    <input class="form-check-input" type="checkbox"
                           name="is_aktif" value="1" id="isAktif"
                           {{ old('is_aktif', $pegawai->is_aktif ? '1' : '0') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label" for="isAktif"
                           style="font-size:0.83rem;color:#475569;">
                        Pegawai Aktif
                    </label>
                </div>
                <div class="form-text" style="font-size:0.72rem;color:#94a3b8;">
                    Nonaktifkan jika pegawai sudah tidak bekerja
                </div>
            </div>

        </div>
    </div>

    {{-- ══ ACTION BUTTONS ══ --}}
    <div class="d-flex gap-2 justify-content-end pb-3">
        <a href="{{ route('pegawai.index') }}" class="btn-batal">
            <i class="bi bi-arrow-left"></i> Batal
        </a>
        <button type="submit" class="btn-simpan">
            <i class="bi bi-floppy"></i> Simpan Perubahan
        </button>
    </div>

</form>
@endsection

@push('scripts')
<script>
    // ── Hitung usia dari tanggal lahir ──
    const tanggalLahirInput = document.getElementById('tanggalLahir');
    const usiaDisplay       = document.getElementById('usiaDisplay');

    function hitungUsia(tanggalLahir) {
        if (!tanggalLahir) { usiaDisplay.value = ''; return; }
        const lahir = new Date(tanggalLahir);
        const hari  = new Date();
        let usia = hari.getFullYear() - lahir.getFullYear();
        const belumUltah =
            hari.getMonth() < lahir.getMonth() ||
            (hari.getMonth() === lahir.getMonth() && hari.getDate() < lahir.getDate());
        if (belumUltah) usia--;
        usiaDisplay.value = usia >= 0 ? usia + ' tahun' : '';
    }

    tanggalLahirInput.addEventListener('change', function () {
        hitungUsia(this.value);
    });

    // Isi langsung saat halaman dimuat (data sudah ada)
    if (tanggalLahirInput.value) {
        hitungUsia(tanggalLahirInput.value);
    }

    // ── Tampilkan / sembunyikan field tanggal berakhir kontrak ──
    const statusSelect   = document.getElementById('statusKepegawaian');
    const wrapperKontrak = document.getElementById('wrapperTglKontrak');

    statusSelect.addEventListener('change', function () {
        wrapperKontrak.style.display =
            ['Kontrak', 'Magang'].includes(this.value) ? 'block' : 'none';
    });

    // ── Preview foto baru sebelum upload ──
    document.getElementById('inputFoto').addEventListener('change', function () {
        const file    = this.files[0];
        const preview = document.getElementById('previewFoto');
        if (file) {
            const reader = new FileReader();
            reader.onload = e => { preview.src = e.target.result; };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush