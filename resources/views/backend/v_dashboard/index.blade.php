@extends('backend.v_layouts.app')

@section('content')
{{-- ═══════════════════════════════════════════════════════════
     DASHBOARD — Sales Pipeline
     Variables yang diharapkan dari DashboardController:
       $judul, $users, $selectedUserId, $selectedBulan,
       $globalStats, $perUserStats,
       $filteredStats (nullable), $filteredUser (nullable),
       $chartPerUser (collection), $chartGlobalDonut (array)
════════════════════════════════════════════════════════════════ --}}

<div class="row">
    <div class="col-12">

        {{-- ── Header ───────────────────────────────────────────── --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-graph-up-arrow me-2 text-primary"></i>Sales Pipeline
                </h5>
                <small class="text-muted">
                    Selamat datang, <strong>{{ Auth::user()->nama }}</strong>
                </small>
            </div>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                {{ now()->isoFormat('dddd, D MMMM Y') }}
            </span>
        </div>

        {{-- ── Flash Messages ───────────────────────────────────── --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════
             SECTION 1 — Form Filter
        ════════════════════════════════════════════════════════════ --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-funnel me-2 text-secondary"></i>Filter Data
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('backend.dashboard') }}" method="GET">
                    <div class="row g-3 align-items-end">

                        {{-- Filter: Pilih Admin/User --}}
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-muted">Admin</label>
                            <select name="user_id" class="form-select form-select-sm">
                                <option value="">— Semua Admin —</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ $selectedUserId == $user->id ? 'selected' : '' }}>
                                        {{ $user->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter: Bulan --}}
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold text-muted">Bulan</label>
                            <input type="month" name="bulan" class="form-control form-control-sm"
                                value="{{ $selectedBulan }}">
                        </div>

                        {{-- Tombol --}}
                        <div class="col-md-auto d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm px-3">
                                <i class="bi bi-search me-1"></i>Tampilkan
                            </button>
                            <a href="{{ route('backend.dashboard') }}" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════
             SECTION 2 — Statistik Global (atau filtered user)
        ════════════════════════════════════════════════════════════ --}}

        {{-- Judul bagian --}}
        <div class="d-flex align-items-center mb-2">
            <span class="badge bg-secondary me-2">&nbsp;</span>
            <h6 class="mb-0 fw-semibold text-secondary">
                @if ($filteredUser)
                    Statistik: <span class="text-dark">{{ $filteredUser->nama }}</span>
                    @if ($selectedBulan)
                        — {{ \Carbon\Carbon::parse($selectedBulan)->isoFormat('MMMM Y') }}
                    @endif
                @else
                    Statistik Global — Semua Admin
                    @if ($selectedBulan)
                        — {{ \Carbon\Carbon::parse($selectedBulan)->isoFormat('MMMM Y') }}
                    @endif
                @endif
            </h6>
        </div>

        {{-- Pilih sumber data yang ditampilkan di kartu ringkasan --}}
        @php
            $stats = $filteredStats ?? $globalStats;
        @endphp

        <div class="row g-3 mb-4">

            {{-- Total Leads --}}
            <div class="col-6 col-sm-3">
                <div class="card h-100 border-0 shadow-sm text-center py-3">
                    <div class="card-body p-2">
                        <div class="fs-2 fw-bold text-primary">{{ number_format($stats['total']) }}</div>
                        <div class="small text-muted mt-1">
                            <i class="bi bi-people me-1"></i>Total Leads
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sudah --}}
            <div class="col-6 col-sm-3">
                <div class="card h-100 border-0 shadow-sm text-center py-3" style="border-left: 4px solid #198754 !important;">
                    <div class="card-body p-2">
                        <div class="fs-2 fw-bold text-success">{{ number_format($stats['sudah']) }}</div>
                        <div class="small text-muted mt-1">
                            <i class="bi bi-check-circle me-1 text-success"></i>Sudah
                        </div>
                        <div class="badge bg-success bg-opacity-10 text-success mt-1">
                            {{ $stats['pct_sudah'] }}%
                        </div>
                    </div>
                </div>
            </div>

            {{-- Follow Up --}}
            <div class="col-6 col-sm-3">
                <div class="card h-100 border-0 shadow-sm text-center py-3" style="border-left: 4px solid #fd7e14 !important;">
                    <div class="card-body p-2">
                        <div class="fs-2 fw-bold text-warning">{{ number_format($stats['follow_up']) }}</div>
                        <div class="small text-muted mt-1">
                            <i class="bi bi-arrow-repeat me-1 text-warning"></i>Follow Up
                        </div>
                        <div class="badge bg-warning bg-opacity-10 text-warning mt-1">
                            {{ $stats['pct_follow_up'] }}%
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tidak --}}
            <div class="col-6 col-sm-3">
                <div class="card h-100 border-0 shadow-sm text-center py-3" style="border-left: 4px solid #dc3545 !important;">
                    <div class="card-body p-2">
                        <div class="fs-2 fw-bold text-danger">{{ number_format($stats['tidak']) }}</div>
                        <div class="small text-muted mt-1">
                            <i class="bi bi-x-circle me-1 text-danger"></i>Tidak
                        </div>
                        <div class="badge bg-danger bg-opacity-10 text-danger mt-1">
                            {{ $stats['pct_tidak'] }}%
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ═══════════════════════════════════════════════════════
             SECTION 3 — Grafik
        ════════════════════════════════════════════════════════════ --}}
        <div class="row g-4 mb-4">

            {{-- Grafik: Donut distribusi status global --}}
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-semibold">
                            <i class="bi bi-pie-chart me-2 text-primary"></i>Distribusi Status
                            @if($selectedBulan)
                                <small class="text-muted">({{ \Carbon\Carbon::parse($selectedBulan)->isoFormat('MMM Y') }})</small>
                            @endif
                        </h6>
                    </div>
                    <div class="card-body d-flex flex-column align-items-center justify-content-center">
                        {{-- Legend manual di atas --}}
                        <div class="d-flex gap-3 mb-3 flex-wrap justify-content-center">
                            <span class="d-flex align-items-center gap-1 small">
                                <span style="width:12px;height:12px;border-radius:2px;background:#198754;display:inline-block;"></span>
                                Sudah {{ $chartGlobalDonut['data'][0] }}
                            </span>
                            <span class="d-flex align-items-center gap-1 small">
                                <span style="width:12px;height:12px;border-radius:2px;background:#fd7e14;display:inline-block;"></span>
                                Follow Up {{ $chartGlobalDonut['data'][1] }}
                            </span>
                            <span class="d-flex align-items-center gap-1 small">
                                <span style="width:12px;height:12px;border-radius:2px;background:#dc3545;display:inline-block;"></span>
                                Tidak {{ $chartGlobalDonut['data'][2] }}
                            </span>
                        </div>
                        <div style="position:relative;width:100%;max-width:260px;height:220px;">
                            <canvas id="chartDonut"
                                role="img"
                                aria-label="Donut chart distribusi status leads: Sudah {{ $chartGlobalDonut['data'][0] }}, Follow Up {{ $chartGlobalDonut['data'][1] }}, Tidak {{ $chartGlobalDonut['data'][2] }}">
                                Sudah: {{ $chartGlobalDonut['data'][0] }}, Follow Up: {{ $chartGlobalDonut['data'][1] }}, Tidak: {{ $chartGlobalDonut['data'][2] }}
                            </canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Grafik: Grouped Bar per user --}}
            <div class="col-md-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-semibold">
                            <i class="bi bi-bar-chart-grouped me-2 text-primary"></i>Leads per Admin
                            @if($selectedBulan)
                                <small class="text-muted">({{ \Carbon\Carbon::parse($selectedBulan)->isoFormat('MMM Y') }})</small>
                            @endif
                        </h6>
                    </div>
                    <div class="card-body">
                        {{-- Legend grouped bar --}}
                        <div class="d-flex gap-3 mb-3 flex-wrap">
                            <span class="d-flex align-items-center gap-1 small">
                                <span style="width:12px;height:12px;border-radius:2px;background:#198754;display:inline-block;"></span>
                                Sudah
                            </span>
                            <span class="d-flex align-items-center gap-1 small">
                                <span style="width:12px;height:12px;border-radius:2px;background:#fd7e14;display:inline-block;"></span>
                                Follow Up
                            </span>
                            <span class="d-flex align-items-center gap-1 small">
                                <span style="width:12px;height:12px;border-radius:2px;background:#dc3545;display:inline-block;"></span>
                                Tidak
                            </span>
                        </div>
                        <div style="position:relative;width:100%;height:220px;">
                            <canvas id="chartGroupedBar"
                                role="img"
                                aria-label="Grouped bar chart jumlah leads per status per admin">
                                Lihat tabel ringkasan di bawah untuk data lengkap.
                            </canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ═══════════════════════════════════════════════════════
             SECTION 4 — Tabel Ringkasan Per Admin
        ════════════════════════════════════════════════════════════ --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-table me-2 text-primary"></i>Ringkasan per Admin
                </h6>
                <small class="text-muted">{{ $perUserStats->count() }} admin</small>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-sm mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Admin</th>
                                <th class="text-center">Total</th>
                                <th class="text-center text-success">Sudah</th>
                                <th class="text-center text-warning">Follow Up</th>
                                <th class="text-center text-danger">Tidak</th>
                                <th class="text-center">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($perUserStats as $i => $row)
                                <tr class="{{ $selectedUserId == $row->user_id ? 'table-primary' : '' }}">
                                    <td class="ps-3 text-muted small">{{ $i + 1 }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $row->user?->nama ?? '—' }}</span>
                                        @if ($selectedUserId == $row->user_id)
                                            <span class="badge bg-primary ms-1">dipilih</span>
                                        @endif
                                    </td>
                                    <td class="text-center fw-bold">{{ $row->total }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-success bg-opacity-10 text-success">
                                            {{ $row->sudah }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning bg-opacity-10 text-warning">
                                            {{ $row->follow_up }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-danger bg-opacity-10 text-danger">
                                            {{ $row->tidak }}
                                        </span>
                                    </td>
                                    <td style="min-width:120px;">
                                        @php
                                            $pctSudah = $row->total > 0 ? round($row->sudah / $row->total * 100) : 0;
                                        @endphp
                                        <div class="progress" style="height:6px;" title="Sudah {{ $pctSudah }}%">
                                            <div class="progress-bar bg-success" style="width:{{ $pctSudah }}%"></div>
                                        </div>
                                        <div class="text-muted small mt-1">{{ $pctSudah }}% sudah</div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                        Tidak ada data.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        {{-- Baris Total Keseluruhan --}}
                        @if ($perUserStats->count() > 0)
                            <tfoot class="table-secondary fw-bold">
                                <tr>
                                    <td colspan="2" class="ps-3">TOTAL</td>
                                    <td class="text-center">{{ $globalStats['total'] }}</td>
                                    <td class="text-center text-success">{{ $globalStats['sudah'] }}</td>
                                    <td class="text-center text-warning">{{ $globalStats['follow_up'] }}</td>
                                    <td class="text-center text-danger">{{ $globalStats['tidak'] }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

    </div>{{-- /col-12 --}}
</div>{{-- /row --}}
@endsection

@push('scripts')
{{-- ── Chart.js ─────────────────────────────────────────────────── --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
(function () {
    'use strict';

    // ── Data dari Blade (PHP → JS) ──────────────────────────────────
    const donutData = @json($chartGlobalDonut);
    const perUser   = @json($chartPerUser);

    const labels    = perUser.map(r => r.nama);
    const dataSudah     = perUser.map(r => r.sudah);
    const dataFollowUp  = perUser.map(r => r.follow_up);
    const dataTidak     = perUser.map(r => r.tidak);

    // ── Warna tetap (tidak bergantung CSS var) ──────────────────────
    const COLOR = {
        sudah   : '#198754',
        followUp: '#fd7e14',
        tidak   : '#dc3545',
    };

    // ── 1. Donut chart — distribusi status global ───────────────────
    const ctxDonut = document.getElementById('chartDonut');
    if (ctxDonut) {
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels  : donutData.labels,
                datasets: [{
                    data           : donutData.data,
                    backgroundColor: [COLOR.sudah, COLOR.followUp, COLOR.tidak],
                    borderWidth    : 2,
                    borderColor    : '#fff',
                }],
            },
            options: {
                responsive         : true,
                maintainAspectRatio: false,
                cutout             : '65%',
                plugins: {
                    legend: { display: false },   // legend manual di blade
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.label}: ${ctx.parsed} leads`,
                        },
                    },
                },
            },
        });
    }

    // ── 2. Grouped Bar chart — per user per status ──────────────────
    const ctxBar = document.getElementById('chartGroupedBar');
    if (ctxBar) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels  : labels,
                datasets: [
                    {
                        label          : 'Sudah',
                        data           : dataSudah,
                        backgroundColor: COLOR.sudah,
                        borderRadius   : 4,
                    },
                    {
                        label          : 'Follow Up',
                        data           : dataFollowUp,
                        backgroundColor: COLOR.followUp,
                        borderRadius   : 4,
                    },
                    {
                        label          : 'Tidak',
                        data           : dataTidak,
                        backgroundColor: COLOR.tidak,
                        borderRadius   : 4,
                    },
                ],
            },
            options: {
                responsive         : true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },   // legend manual di blade
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.dataset.label}: ${ctx.parsed.y}`,
                        },
                    },
                },
                scales: {
                    x: {
                        ticks: {
                            autoSkip   : false,
                            maxRotation: 30,
                            font       : { size: 11 },
                        },
                        grid: { display: false },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0,
                        },
                    },
                },
            },
        });
    }

})();
</script>
@endpush