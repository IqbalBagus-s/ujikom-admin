@extends('layouts.admin')

@section('title', 'Beranda')
@section('page-title', 'Beranda')

@section('breadcrumb')
    <li class="breadcrumb-item active">Beranda</li>
@endsection

@push('styles')
{{--
    CATATAN: Font 'Plus Jakarta Sans' sudah di-load dari layouts/admin.blade.php
    Tidak perlu import ulang di sini. Selector * yang sebelumnya ada di sini
    dihapus karena menyebabkan font sidebar berubah hanya di halaman Beranda.
--}}
<style>
    /* ── Stat Cards ── */
    .stat-card {
        border: none;
        border-radius: 16px;
        padding: 1.25rem 1.4rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 16px rgba(0,0,0,0.04);
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 4px;
        height: 100%;
        border-radius: 16px 0 0 16px;
    }

    .stat-card.blue::before   { background: #3b82f6; }
    .stat-card.green::before  { background: #10b981; }
    .stat-card.red::before    { background: #ef4444; }
    .stat-card.purple::before { background: #8b5cf6; }
    .stat-card.orange::before { background: #f59e0b; }
    .stat-card.teal::before   { background: #06b6d4; }
    .stat-card.yellow::before { background: #eab308; }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.09);
    }

    .stat-icon {
        width: 48px; height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    .stat-value {
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1;
        color: #0f172a;
        letter-spacing: -0.5px;
    }

    .stat-label {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.25rem;
        font-weight: 500;
    }

    /* ── Chart Cards ── */
    .chart-card {
        background: #fff;
        border: none;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05), 0 4px 16px rgba(0,0,0,0.04);
        height: 100%;
    }

    .chart-card .card-body {
        padding: 1.4rem 1.5rem;
    }

    .chart-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 1.25rem;
    }

    .chart-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .chart-subtitle {
        font-size: 0.72rem;
        color: #94a3b8;
        margin-top: 0.15rem;
    }

    .chart-badge {
        font-size: 0.68rem;
        padding: 0.25rem 0.6rem;
        border-radius: 99px;
        font-weight: 600;
    }

    /* ── Pegawai Baru ── */
    .pegawai-baru-item {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.7rem 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .pegawai-baru-item:last-child { border-bottom: none; }

    .emp-avatar {
        width: 38px; height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a5f, #1a8a6e);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 0.82rem;
        flex-shrink: 0;
    }

    /* ── Dept bars ── */
    .dept-bar-wrap { margin-bottom: 0.9rem; }

    .dept-bar-label {
        display: flex;
        justify-content: space-between;
        font-size: 0.79rem;
        margin-bottom: 0.3rem;
        color: #475569;
        font-weight: 500;
    }

    .dept-progress {
        height: 6px;
        border-radius: 99px;
        background: #f1f5f9;
        overflow: hidden;
    }

    .dept-progress-fill {
        height: 100%;
        border-radius: 99px;
        background: linear-gradient(90deg, #10b981, #06b6d4);
        transition: width 1s ease;
    }

    /* ── Donut legend ── */
    .legend-dot {
        width: 10px; height: 10px;
        border-radius: 3px;
        flex-shrink: 0;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.76rem;
        color: #475569;
        font-weight: 500;
    }

    /* ── Section divider ── */
    .section-title {
        font-size: 0.78rem;
        font-weight: 700;
        color: #94a3b8;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin-bottom: 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }

    .usia-badge {
        font-size: 0.67rem;
        padding: 0.18rem 0.45rem;
        border-radius: 99px;
        background: #f0fdf4;
        color: #059669;
        font-weight: 600;
    }

    /* ── Donut center ── */
    .donut-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .donut-center {
        position: absolute;
        text-align: center;
        pointer-events: none;
    }

    .donut-center-val {
        font-size: 1.5rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1;
    }

    .donut-center-lbl {
        font-size: 0.65rem;
        color: #94a3b8;
        font-weight: 500;
    }

    /* ── Usia range bar ── */
    .usia-range-item {
        margin-bottom: 0.85rem;
    }

    .usia-range-label {
        display: flex;
        justify-content: space-between;
        font-size: 0.78rem;
        color: #475569;
        font-weight: 500;
        margin-bottom: 0.3rem;
    }

    .usia-range-bar {
        height: 8px;
        border-radius: 99px;
        background: #f1f5f9;
        overflow: hidden;
    }

    .usia-range-fill {
        height: 100%;
        border-radius: 99px;
        transition: width 1s ease;
    }
</style>
@endpush

@section('content')

{{-- ─── STAT CARDS ─── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card blue">
            <div class="stat-icon" style="background:#dbeafe;">
                <i class="bi bi-people-fill" style="color:#3b82f6;"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['total_pegawai'] }}</div>
                <div class="stat-label">Total Pegawai</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card green">
            <div class="stat-icon" style="background:#d1fae5;">
                <i class="bi bi-person-check-fill" style="color:#10b981;"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['pegawai_aktif'] }}</div>
                <div class="stat-label">Pegawai Aktif</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card red">
            <div class="stat-icon" style="background:#fee2e2;">
                <i class="bi bi-person-x-fill" style="color:#ef4444;"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['pegawai_nonaktif'] }}</div>
                <div class="stat-label">Non-Aktif</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card yellow">
            <div class="stat-icon" style="background:#fef9c3;">
                <i class="bi bi-calendar2-heart-fill" style="color:#ca8a04;"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['rata_rata_usia'] }}<span style="font-size:0.9rem;font-weight:500;color:#94a3b8;"> thn</span></div>
                <div class="stat-label">Rata-rata Usia</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-4">
        <div class="stat-card purple">
            <div class="stat-icon" style="background:#ede9fe;">
                <i class="bi bi-award-fill" style="color:#8b5cf6;"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['pegawai_tetap'] }}</div>
                <div class="stat-label">Pegawai Tetap</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-4">
        <div class="stat-card orange">
            <div class="stat-icon" style="background:#fff7ed;">
                <i class="bi bi-file-earmark-text-fill" style="color:#f59e0b;"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['pegawai_kontrak'] }}</div>
                <div class="stat-label">Kontrak</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-4">
        <div class="stat-card teal">
            <div class="stat-icon" style="background:#ecfeff;">
                <i class="bi bi-mortarboard-fill" style="color:#06b6d4;"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['pegawai_magang'] }}</div>
                <div class="stat-label">Magang</div>
            </div>
        </div>
    </div>
</div>

{{-- ─── BARIS CHART UTAMA ─── --}}
<div class="row g-3 mb-3">

    {{-- Gender Donut --}}
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card chart-card">
            <div class="card-body">
                <div class="chart-header">
                    <div>
                        <div class="chart-title">Jenis Kelamin</div>
                        <div class="chart-subtitle">Distribusi L / P</div>
                    </div>
                    <span class="chart-badge badge bg-primary-subtle text-primary">{{ $stats['total_pegawai'] }} pegawai</span>
                </div>

                <div class="d-flex align-items-center justify-content-center mb-3">
                    <div class="donut-wrap">
                        <canvas id="chartGender" width="170" height="170"></canvas>
                        <div class="donut-center">
                            <div class="donut-center-val">{{ $stats['total_pegawai'] }}</div>
                            <div class="donut-center-lbl">total</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3">
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#3b82f6;"></div>
                        <span>Laki-laki <strong>{{ $gender['L'] ?? 0 }}</strong></span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#f472b6;"></div>
                        <span>Perempuan <strong>{{ $gender['P'] ?? 0 }}</strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Status Kepegawaian Donut --}}
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card chart-card">
            <div class="card-body">
                <div class="chart-header">
                    <div>
                        <div class="chart-title">Status Kepegawaian</div>
                        <div class="chart-subtitle">Tetap · Kontrak · Magang</div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-center mb-3">
                    <div class="donut-wrap">
                        <canvas id="chartStatus" width="170" height="170"></canvas>
                        <div class="donut-center">
                            <div class="donut-center-val">{{ $stats['total_pegawai'] }}</div>
                            <div class="donut-center-lbl">total</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <div class="legend-item"><div class="legend-dot" style="background:#8b5cf6;"></div><span>Tetap <strong>{{ $stats['pegawai_tetap'] }}</strong></span></div>
                    <div class="legend-item"><div class="legend-dot" style="background:#f59e0b;"></div><span>Kontrak <strong>{{ $stats['pegawai_kontrak'] }}</strong></span></div>
                    <div class="legend-item"><div class="legend-dot" style="background:#06b6d4;"></div><span>Magang <strong>{{ $stats['pegawai_magang'] }}</strong></span></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Distribusi Usia per Range --}}
    <div class="col-12 col-lg-4">
        <div class="card chart-card">
            <div class="card-body">
                <div class="chart-header">
                    <div>
                        <div class="chart-title">Distribusi Usia</div>
                        <div class="chart-subtitle">Pengelompokan per rentang umur</div>
                    </div>
                </div>

                @php
                    $usiaColors = ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6'];
                    $usiaMax = collect($distribusi_usia)->max('total') ?: 1;
                    $usiaColorIdx = 0;
                @endphp

                @forelse($distribusi_usia as $rentang)
                    <div class="usia-range-item">
                        <div class="usia-range-label">
                            <span>{{ $rentang->rentang }}</span>
                            <span class="fw-bold">{{ $rentang->total }} <span style="font-weight:400;color:#94a3b8;">pegawai</span></span>
                        </div>
                        <div class="usia-range-bar">
                            <div class="usia-range-fill"
                                 style="width:{{ ($rentang->total / $usiaMax) * 100 }}%; background:{{ $usiaColors[$usiaColorIdx % 5] }};"></div>
                        </div>
                    </div>
                    @php $usiaColorIdx++; @endphp
                @empty
                    <p class="text-muted small text-center py-3">Belum ada data usia.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ─── BARIS CHART PENDIDIKAN + DEPARTEMEN ─── --}}
<div class="row g-3 mb-3">

    {{-- Chart Pendidikan: Bar Horizontal --}}
    <div class="col-12 col-lg-7">
        <div class="card chart-card">
            <div class="card-body">
                <div class="chart-header">
                    <div>
                        <div class="chart-title">Distribusi Pendidikan Terakhir</div>
                        <div class="chart-subtitle">Jumlah pegawai per jenjang pendidikan</div>
                    </div>
                </div>
                <canvas id="chartPendidikan" height="140"></canvas>
            </div>
        </div>
    </div>

    {{-- Distribusi Departemen --}}
    <div class="col-12 col-lg-5">
        <div class="card chart-card">
            <div class="card-body">
                <div class="chart-header">
                    <div>
                        <div class="chart-title">Pegawai per Departemen</div>
                        <div class="chart-subtitle">Top 5 departemen terbesar</div>
                    </div>
                </div>

                @php $maxDept = $by_departemen->max('total') ?: 1; @endphp

                @forelse($by_departemen as $dept)
                    <div class="dept-bar-wrap">
                        <div class="dept-bar-label">
                            <span>{{ $dept->departemen }}</span>
                            <span class="fw-bold">{{ $dept->total }}</span>
                        </div>
                        <div class="dept-progress">
                            <div class="dept-progress-fill"
                                 style="width: {{ ($dept->total / $maxDept) * 100 }}%">
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small text-center py-3">Belum ada data departemen.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ─── BARIS BAWAH: Pegawai Baru + Bar Chart Gender per Dept ─── --}}
<div class="row g-3">

    {{-- Pegawai Baru --}}
    <div class="col-12 col-lg-5">
        <div class="card chart-card">
            <div class="card-body">
                <div class="section-title">
                    <i class="bi bi-clock-history text-primary"></i> Pegawai Terbaru
                </div>

                @forelse($pegawai_baru as $p)
                    <div class="pegawai-baru-item">
                        <div class="emp-avatar">
                            {{ strtoupper(substr($p->nama_lengkap, 0, 1)) }}
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div style="font-size:0.83rem;font-weight:600;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $p->nama_lengkap }}
                            </div>
                            <div style="font-size:0.73rem;color:#64748b;">
                                {{ $p->jabatan }} — {{ $p->departemen ?? '-' }}
                            </div>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-1 flex-shrink-0">
                            <div style="font-size:0.7rem;color:#94a3b8;white-space:nowrap;">
                                {{ $p->tanggal_masuk->format('d M Y') }}
                            </div>
                            @if($p->usia)
                                <span class="usia-badge">{{ $p->usia }} thn</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted small text-center py-3">Belum ada data pegawai.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Chart Tren Masuk per Tahun --}}
    <div class="col-12 col-lg-7">
        <div class="card chart-card">
            <div class="card-body">
                <div class="chart-header">
                    <div>
                        <div class="chart-title">Tren Rekrutmen Pegawai</div>
                        <div class="chart-subtitle">Jumlah pegawai masuk per tahun</div>
                    </div>
                </div>
                <canvas id="chartTren" height="140"></canvas>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
// ── Data dari Laravel (JSON-safe) ──────────────────────────────────
const genderData = {
    L: {{ $gender['L'] ?? 0 }},
    P: {{ $gender['P'] ?? 0 }},
};

const pendidikanLabels = @json($pendidikan->pluck('pendidikan_terakhir'));
const pendidikanValues = @json($pendidikan->pluck('total'));

const trenLabels = @json($tren_rekrutmen->pluck('tahun'));
const trenValues = @json($tren_rekrutmen->pluck('total'));

// ── Global Chart.js defaults ────────────────────────────────────────
Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
Chart.defaults.plugins.legend.display = false;
Chart.defaults.plugins.tooltip.cornerRadius = 8;
Chart.defaults.plugins.tooltip.padding = 10;

// ── 1. Donut Gender ─────────────────────────────────────────────────
new Chart(document.getElementById('chartGender'), {
    type: 'doughnut',
    data: {
        labels: ['Laki-laki', 'Perempuan'],
        datasets: [{
            data: [genderData.L, genderData.P],
            backgroundColor: ['#3b82f6', '#f472b6'],
            hoverBackgroundColor: ['#2563eb', '#ec4899'],
            borderWidth: 0,
            borderRadius: 4,
            spacing: 3,
        }]
    },
    options: {
        cutout: '70%',
        rotation: -180,
        plugins: {
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.label}: ${ctx.raw} pegawai`
                }
            }
        }
    }
});

// ── 2. Donut Status ──────────────────────────────────────────────────
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: ['Tetap', 'Kontrak', 'Magang'],
        datasets: [{
            data: [{{ $stats['pegawai_tetap'] }}, {{ $stats['pegawai_kontrak'] }}, {{ $stats['pegawai_magang'] }}],
            backgroundColor: ['#8b5cf6', '#f59e0b', '#06b6d4'],
            hoverBackgroundColor: ['#7c3aed', '#d97706', '#0891b2'],
            borderWidth: 0,
            borderRadius: 4,
            spacing: 3,
        }]
    },
    options: {
        cutout: '70%',
        plugins: {
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.label}: ${ctx.raw} pegawai`
                }
            }
        }
    }
});

// ── 3. Bar Pendidikan (horizontal) ───────────────────────────────────
new Chart(document.getElementById('chartPendidikan'), {
    type: 'bar',
    data: {
        labels: pendidikanLabels.map(l => l || 'Tidak Diketahui'),
        datasets: [{
            label: 'Jumlah Pegawai',
            data: pendidikanValues,
            backgroundColor: [
                '#3b82f680','#10b98180','#f59e0b80','#ef444480',
                '#8b5cf680','#06b6d480','#f472b680','#64748b80'
            ],
            borderColor: [
                '#3b82f6','#10b981','#f59e0b','#ef4444',
                '#8b5cf6','#06b6d4','#f472b6','#64748b'
            ],
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: {
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.raw} pegawai`
                }
            }
        },
        scales: {
            x: {
                beginAtZero: true,
                grid: { color: '#f1f5f9' },
                ticks: {
                    stepSize: 1,
                    font: { size: 11 },
                    color: '#94a3b8'
                }
            },
            y: {
                grid: { display: false },
                ticks: {
                    font: { size: 12, weight: '600' },
                    color: '#475569'
                }
            }
        }
    }
});

// ── 4. Line/Bar Tren Rekrutmen ────────────────────────────────────────
new Chart(document.getElementById('chartTren'), {
    type: 'bar',
    data: {
        labels: trenLabels,
        datasets: [{
            label: 'Pegawai Masuk',
            data: trenValues,
            backgroundColor: '#3b82f620',
            borderColor: '#3b82f6',
            borderWidth: 2.5,
            borderRadius: 8,
            borderSkipped: false,
            type: 'bar',
        }, {
            label: 'Tren',
            data: trenValues,
            type: 'line',
            borderColor: '#10b981',
            backgroundColor: 'transparent',
            borderWidth: 2,
            pointBackgroundColor: '#10b981',
            pointRadius: 4,
            pointHoverRadius: 6,
            tension: 0.4,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true,
                labels: {
                    font: { size: 11 },
                    color: '#475569',
                    boxWidth: 12,
                    boxHeight: 12,
                    padding: 16,
                }
            },
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.raw} pegawai`
                }
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { font: { size: 11 }, color: '#94a3b8' }
            },
            y: {
                beginAtZero: true,
                grid: { color: '#f1f5f9' },
                ticks: {
                    stepSize: 1,
                    font: { size: 11 },
                    color: '#94a3b8'
                }
            }
        }
    }
});
</script>
@endpush