@extends('backend.v_layouts.app')

@section('content')
{{--
    resources/views/backend/v_beranda/index.blade.php
    Data dari BerandaController::berandaBackend()
--}}

<style>
    :root {
        --g600 : #2d7a52;
        --g500 : #3a9467;
        --g400 : #4daa7d;
        --g300 : #6dbf96;
        --g200 : #9dd4b5;
        --g100 : #c8e9d6;
        --amber    : #d4770a;
        --amber-bg : rgba(212,119,10,.12);
        --red      : #c0392b;
        --red-bg   : rgba(192,57,43,.12);
        --card     : #1e2d25;
        --page     : #17251d;
        --border   : rgba(45,122,82,.25);
    }

    .dp-wrap { background:var(--page); min-height:100vh; padding:24px; }

    /* ── Header ── */
    .dp-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:10px; }
    .dp-header-left h5 { font-size:17px; font-weight:500; color:#fff; margin:0; display:flex; align-items:center; gap:8px; }
    .dp-header-left h5 i { color:var(--g400); }
    .dp-header-left small { font-size:12px; color:rgba(255,255,255,.5); }
    .dp-date { font-size:12px; color:var(--g200); background:rgba(45,122,82,.2); border:0.5px solid var(--g600); border-radius:20px; padding:4px 14px; }

    /* ── Card ── */
    .dp-card { background:var(--card); border:0.5px solid var(--border); border-radius:12px; padding:18px 20px; }

    /* ── Filter ── */
    .dp-filter-title { font-size:13px; font-weight:500; color:var(--g200); margin-bottom:12px; display:flex; align-items:center; gap:6px; }
    .dp-filter-title i { color:var(--g400); }
    .dp-filter-row { display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap; }
    .dp-filter-group { display:flex; flex-direction:column; gap:4px; }
    .dp-filter-group label { font-size:11px; font-weight:500; color:rgba(255,255,255,.45); letter-spacing:.4px; }
    .dp-filter-group select,
    .dp-filter-group input { height:32px; font-size:13px; border:0.5px solid var(--g600); border-radius:8px; padding:0 10px; min-width:170px; background:rgba(45,122,82,.12); color:#fff; }
    .dp-filter-group select option { background:#1e2d25; color:#fff; }
    .btn-dp-primary { height:32px; padding:0 16px; font-size:13px; border-radius:8px; background:var(--g600); color:#fff; border:none; cursor:pointer; display:flex; align-items:center; gap:6px; white-space:nowrap; }
    .btn-dp-primary:hover { background:#245c3f; }
    .btn-dp-reset { height:32px; padding:0 14px; font-size:13px; border-radius:8px; background:transparent; color:rgba(255,255,255,.6); border:0.5px solid rgba(255,255,255,.2); cursor:pointer; display:flex; align-items:center; gap:6px; white-space:nowrap; text-decoration:none; }
    .btn-dp-reset:hover { background:rgba(255,255,255,.06); color:#fff; }

    /* ── Section title ── */
    .dp-section-title { font-size:13px; font-weight:500; color:var(--g200); margin-bottom:12px; display:flex; align-items:center; gap:6px; }
    .dp-section-title i { color:var(--g400); }

    /* ── Stat cards ── */
    .dp-stat-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; margin-bottom:20px; }
    @media(max-width:900px){ .dp-stat-grid{ grid-template-columns:repeat(2,1fr); } }
    @media(max-width:500px){ .dp-stat-grid{ grid-template-columns:1fr; } }
    .dp-stat { background:var(--card); border:0.5px solid var(--border); border-radius:12px; padding:16px 14px; text-align:center; position:relative; overflow:hidden; }
    .dp-stat::after { content:''; position:absolute; bottom:0; left:0; right:0; height:3px; }
    .dp-stat.s-total::after { background:var(--g600); }
    .dp-stat.s-sudah::after { background:var(--g400); }
    .dp-stat.s-fu::after    { background:var(--amber); }
    .dp-stat.s-tidak::after { background:var(--red); }
    .dp-stat-icon { font-size:22px; margin-bottom:8px; }
    .dp-stat.s-total .dp-stat-icon { color:var(--g400); }
    .dp-stat.s-sudah .dp-stat-icon { color:var(--g400); }
    .dp-stat.s-fu    .dp-stat-icon { color:var(--amber); }
    .dp-stat.s-tidak .dp-stat-icon { color:var(--red); }
    .dp-stat-num { font-size:28px; font-weight:500; line-height:1; margin-bottom:4px; }
    .dp-stat.s-total .dp-stat-num { color:#fff; }
    .dp-stat.s-sudah .dp-stat-num { color:var(--g300); }
    .dp-stat.s-fu    .dp-stat-num { color:var(--amber); }
    .dp-stat.s-tidak .dp-stat-num { color:var(--red); }
    .dp-stat-label { font-size:12px; color:rgba(255,255,255,.5); }
    .dp-stat-badge { display:inline-block; font-size:11px; font-weight:500; padding:2px 10px; border-radius:20px; margin-top:6px; }
    .bdg-g   { background:rgba(45,122,82,.25); color:var(--g200);  border:0.5px solid var(--g600); }
    .bdg-am  { background:var(--amber-bg);     color:var(--amber); border:0.5px solid rgba(212,119,10,.4); }
    .bdg-red { background:var(--red-bg);        color:var(--red);  border:0.5px solid rgba(192,57,43,.4); }

    /* ── Chart grid ── */
    .dp-row2 { display:grid; grid-template-columns:1fr 2fr; gap:14px; margin-bottom:14px; }
    .dp-row2b{ display:grid; grid-template-columns:2fr 1fr; gap:14px; margin-bottom:20px; }
    @media(max-width:768px){ .dp-row2,.dp-row2b{ grid-template-columns:1fr; } }
    .dp-chart-head { font-size:13px; font-weight:500; color:#fff; margin-bottom:4px; display:flex; align-items:center; gap:6px; }
    .dp-chart-head i { color:var(--g400); }
    .dp-chart-sub  { font-size:12px; color:rgba(255,255,255,.4); margin-bottom:12px; }
    .dp-legend { display:flex; gap:14px; flex-wrap:wrap; margin-bottom:12px; }
    .dp-leg { display:flex; align-items:center; gap:5px; font-size:12px; color:rgba(255,255,255,.6); }
    .dp-leg-dot { width:10px; height:10px; border-radius:2px; flex-shrink:0; }

    /* ── Tabel ── */
    .dp-tbl-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; }
    .dp-tbl-head h6 { font-size:13px; font-weight:500; color:#fff; margin:0; display:flex; align-items:center; gap:6px; }
    .dp-tbl-head h6 i { color:var(--g400); }
    .dp-tbl-head small { font-size:12px; color:rgba(255,255,255,.4); }
    .dp-table { width:100%; border-collapse:collapse; font-size:13px; }
    .dp-table thead th { font-size:11px; font-weight:500; letter-spacing:.4px; color:rgba(255,255,255,.45); padding:8px 12px; border-bottom:0.5px solid var(--border); white-space:nowrap; background:rgba(0,0,0,.15); }
    .dp-table tbody tr { border-bottom:0.5px solid var(--border); }
    .dp-table tbody tr:hover { background:rgba(45,122,82,.1); }
    .dp-table tbody td { padding:9px 12px; color:#fff; }
    .dp-table tfoot td { padding:9px 12px; font-weight:500; font-size:13px; border-top:0.5px solid var(--g600); background:rgba(45,122,82,.15); }
    .tc { text-align:center; }
    .btg { background:rgba(45,122,82,.3); color:var(--g200);  padding:2px 8px; border-radius:4px; font-size:12px; }
    .bta { background:var(--amber-bg);    color:var(--amber); padding:2px 8px; border-radius:4px; font-size:12px; }
    .btr { background:var(--red-bg);       color:var(--red);  padding:2px 8px; border-radius:4px; font-size:12px; }
    .dp-prog-bg   { height:5px; background:rgba(255,255,255,.1); border-radius:3px; overflow:hidden; min-width:100px; }
    .dp-prog-fill { height:100%; background:var(--g500); border-radius:3px; }
    .dp-prog-pct  { font-size:11px; color:rgba(255,255,255,.4); margin-top:3px; }
    .bdg-dipilih  { background:rgba(45,122,82,.4); color:var(--g200); font-size:11px; padding:2px 8px; border-radius:4px; margin-left:6px; }
    .dp-alert { background:rgba(45,122,82,.2); border:0.5px solid var(--g600); border-radius:8px; padding:10px 14px; font-size:13px; color:var(--g200); margin-bottom:16px; display:flex; align-items:center; gap:8px; }
</style>

<div class="dp-wrap">

    {{-- ── Header ─────────────────────────────────────────────── --}}
    <div class="dp-header">
        <div class="dp-header-left">
            <h5><i class="fa fa-chart-line"></i>{{ $judul }}</h5>
            <small>Selamat datang, <strong>{{ Auth::user()->nama }}</strong></small>
        </div>
        <span class="dp-date">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
    </div>

    @if (session('success'))
        <div class="dp-alert"><i class="fa fa-check-circle"></i>{{ session('success') }}</div>
    @endif

    {{-- ═══════════════════════════════════════════════════════════
         SECTION 1 — Filter
    ════════════════════════════════════════════════════════════ --}}
    <div class="dp-card mb-4">
        <div class="dp-filter-title"><i class="fa fa-filter"></i>Filter Data</div>
        <form action="{{ route('backend.beranda') }}" method="GET">
            <div class="dp-filter-row">
                <div class="dp-filter-group">
                    <label>Admin</label>
                    <select name="user_id">
                        <option value="">— Semua Admin —</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ $selectedUserId == $user->id ? 'selected' : '' }}>
                                {{ $user->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="dp-filter-group">
                    <label>Bulan</label>
                    <input type="month" name="bulan" value="{{ $selectedBulan }}">
                </div>
                <div style="display:flex;gap:8px;align-items:flex-end;">
                    <button type="submit" class="btn-dp-primary"><i class="fa fa-search"></i>Tampilkan</button>
                    <a href="{{ route('backend.beranda') }}" class="btn-dp-reset"><i class="fa fa-undo"></i>Reset</a>
                </div>
            </div>
        </form>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         SECTION 2 — Kartu Ringkasan
    ════════════════════════════════════════════════════════════ --}}
    <div class="dp-section-title">
        <i class="fa fa-chart-bar"></i>
        @if ($filteredUser)
            Statistik: <span style="color:#fff;margin-left:4px;">{{ $filteredUser->nama }}</span>
            @if ($selectedBulan) &mdash; {{ \Carbon\Carbon::parse($selectedBulan)->isoFormat('MMMM Y') }} @endif
        @else
            Statistik Global — Semua Admin
            @if ($selectedBulan) &mdash; {{ \Carbon\Carbon::parse($selectedBulan)->isoFormat('MMMM Y') }} @endif
        @endif
    </div>

    @php $stats = $filteredStats ?? $globalStats; @endphp

    <div class="dp-stat-grid">
        <div class="dp-stat s-total">
            <div class="dp-stat-icon"><i class="fa fa-users"></i></div>
            <div class="dp-stat-num">{{ number_format($stats['total']) }}</div>
            <div class="dp-stat-label">Total Leads</div>
        </div>
        <div class="dp-stat s-sudah">
            <div class="dp-stat-icon"><i class="fa fa-check-circle"></i></div>
            <div class="dp-stat-num">{{ number_format($stats['sudah']) }}</div>
            <div class="dp-stat-label">Sudah</div>
            <div class="dp-stat-badge bdg-g">{{ $stats['pct_sudah'] }}%</div>
        </div>
        <div class="dp-stat s-fu">
            <div class="dp-stat-icon"><i class="fa fa-sync-alt"></i></div>
            <div class="dp-stat-num">{{ number_format($stats['follow_up']) }}</div>
            <div class="dp-stat-label">Follow Up</div>
            <div class="dp-stat-badge bdg-am">{{ $stats['pct_follow_up'] }}%</div>
        </div>
        <div class="dp-stat s-tidak">
            <div class="dp-stat-icon"><i class="fa fa-times-circle"></i></div>
            <div class="dp-stat-num">{{ number_format($stats['tidak']) }}</div>
            <div class="dp-stat-label">Tidak</div>
            <div class="dp-stat-badge bdg-red">{{ $stats['pct_tidak'] }}%</div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════
         SECTION 3 — Grafik Baris 1: Donut + Grouped Bar
    ════════════════════════════════════════════════════════════ --}}
    <div class="dp-row2">

        {{-- Donut --}}
        <div class="dp-card">
            <div class="dp-chart-head"><i class="fa fa-chart-pie"></i>Distribusi Status</div>
            <div class="dp-chart-sub">{{ $selectedBulan ? \Carbon\Carbon::parse($selectedBulan)->isoFormat('MMMM Y') : 'Semua periode' }}</div>
            <div class="dp-legend">
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#3a9467;"></span>Sudah ({{ $chartGlobalDonut['data'][0] }})</span>
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#d4770a;"></span>Follow Up ({{ $chartGlobalDonut['data'][1] }})</span>
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#c0392b;"></span>Tidak ({{ $chartGlobalDonut['data'][2] }})</span>
            </div>
            <div style="position:relative;height:210px;">
                <canvas id="chartDonut" role="img"
                    aria-label="Donut chart distribusi status leads: Sudah {{ $chartGlobalDonut['data'][0] }}, Follow Up {{ $chartGlobalDonut['data'][1] }}, Tidak {{ $chartGlobalDonut['data'][2] }}">
                    Sudah: {{ $chartGlobalDonut['data'][0] }}, Follow Up: {{ $chartGlobalDonut['data'][1] }}, Tidak: {{ $chartGlobalDonut['data'][2] }}
                </canvas>
            </div>
        </div>

        {{-- Grouped Bar --}}
        <div class="dp-card">
            <div class="dp-chart-head"><i class="fa fa-chart-bar"></i>Leads per Admin</div>
            <div class="dp-chart-sub">{{ $selectedBulan ? \Carbon\Carbon::parse($selectedBulan)->isoFormat('MMMM Y') : 'Semua periode' }}</div>
            <div class="dp-legend">
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#3a9467;"></span>Sudah</span>
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#d4770a;"></span>Follow Up</span>
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#c0392b;"></span>Tidak</span>
            </div>
            <div style="position:relative;height:210px;">
                <canvas id="chartGroupedBar" role="img" aria-label="Grouped bar chart jumlah leads per status per admin">Lihat tabel ringkasan di bawah.</canvas>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════════
         SECTION 3 — Grafik Baris 2: Line Chart + Ranking Admin
    ════════════════════════════════════════════════════════════ --}}
    <div class="dp-row2b">

        {{-- Line Chart: Tren Leads per Bulan --}}
        <div class="dp-card">
            <div class="dp-chart-head"><i class="fa fa-chart-line"></i>Tren Leads per Bulan</div>
            <div class="dp-chart-sub">
                12 bulan terakhir{{ $filteredUser ? ' — ' . $filteredUser->nama : '' }}
            </div>
            <div class="dp-legend">
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#4daa7d;"></span>Total</span>
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#3a9467;"></span>Sudah</span>
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#d4770a;"></span>Follow Up</span>
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#c0392b;"></span>Tidak</span>
            </div>
            <div style="position:relative;height:210px;">
                <canvas id="chartLine" role="img" aria-label="Line chart tren leads 12 bulan terakhir">Lihat tabel untuk data lengkap.</canvas>
            </div>
        </div>

        {{-- Horizontal Bar: Ranking Admin --}}
        <div class="dp-card">
            <div class="dp-chart-head"><i class="fa fa-trophy"></i>Ranking Admin</div>
            <div class="dp-chart-sub">Total leads terbanyak{{ $selectedBulan ? ' — ' . \Carbon\Carbon::parse($selectedBulan)->isoFormat('MMM Y') : '' }}</div>
            <div class="dp-legend">
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#3a9467;"></span>Sudah</span>
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#d4770a;"></span>Follow Up</span>
                <span class="dp-leg"><span class="dp-leg-dot" style="background:#c0392b;"></span>Tidak</span>
            </div>
            @php $rankingHeight = max(180, $chartRankingAdmin->count() * 48 + 20); @endphp
            <div style="position:relative;height:{{ $rankingHeight }}px;">
                <canvas id="chartRanking" role="img" aria-label="Horizontal bar chart ranking admin berdasarkan total leads">Lihat tabel untuk data lengkap.</canvas>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════════
         SECTION 4 — Tabel Ringkasan Per Admin
    ════════════════════════════════════════════════════════════ --}}
    <div class="dp-card mb-4">
        <div class="dp-tbl-head">
            <h6><i class="fa fa-table"></i>Ringkasan per Admin</h6>
            <small>{{ $perUserStats->count() }} admin</small>
        </div>
        <div style="overflow-x:auto;">
            <table class="dp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Admin</th>
                        <th class="tc">Total</th>
                        <th class="tc">Sudah</th>
                        <th class="tc">Follow Up</th>
                        <th class="tc">Tidak</th>
                        <th>Progress Sudah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perUserStats as $i => $row)
                        <tr>
                            <td style="color:rgba(255,255,255,.4);font-size:12px;">{{ $i + 1 }}</td>
                            <td>
                                <span style="font-weight:500;">{{ $row->user?->nama ?? '—' }}</span>
                                @if ($selectedUserId == $row->user_id)
                                    <span class="bdg-dipilih">dipilih</span>
                                @endif
                            </td>
                            <td class="tc" style="font-weight:500;">{{ $row->total }}</td>
                            <td class="tc"><span class="btg">{{ $row->sudah }}</span></td>
                            <td class="tc"><span class="bta">{{ $row->follow_up }}</span></td>
                            <td class="tc"><span class="btr">{{ $row->tidak }}</span></td>
                            <td style="min-width:130px;">
                                @php $pct = $row->total > 0 ? round($row->sudah / $row->total * 100) : 0; @endphp
                                <div class="dp-prog-bg"><div class="dp-prog-fill" style="width:{{ $pct }}%;"></div></div>
                                <div class="dp-prog-pct">{{ $pct }}%</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;color:rgba(255,255,255,.3);padding:32px;">
                                <i class="fa fa-inbox" style="font-size:24px;display:block;margin-bottom:8px;"></i>Tidak ada data.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($perUserStats->count() > 0)
                    <tfoot>
                        <tr>
                            <td colspan="2">TOTAL</td>
                            <td class="tc">{{ $globalStats['total'] }}</td>
                            <td class="tc" style="color:#6dbf96;">{{ $globalStats['sudah'] }}</td>
                            <td class="tc" style="color:#d4770a;">{{ $globalStats['follow_up'] }}</td>
                            <td class="tc" style="color:#c0392b;">{{ $globalStats['tidak'] }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

</div>{{-- /dp-wrap --}}
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
(function () {
    'use strict';

    var donutData   = @json($chartGlobalDonut);
    var perUser     = @json($chartPerUser);
    var lineData    = @json($chartLeadsLine);
    var rankingData = @json($chartRankingAdmin);

    var C = {
        sudah   : '#3a9467',
        fu      : '#d4770a',
        tidak   : '#c0392b',
        total   : '#4daa7d',
        border  : '#17251d',
        grid    : 'rgba(45,122,82,.15)',
        tick    : 'rgba(200,233,214,.5)',
    };

    /* ── 1. Donut ──────────────────────────────────────────────── */
    var ctxDonut = document.getElementById('chartDonut');
    if (ctxDonut) {
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels  : donutData.labels,
                datasets: [{ data: donutData.data, backgroundColor:[C.sudah,C.fu,C.tidak], borderWidth:2, borderColor:C.border }],
            },
            options: {
                responsive:true, maintainAspectRatio:false, cutout:'65%',
                plugins:{
                    legend:{display:false},
                    tooltip:{callbacks:{label:function(c){return ' '+c.label+': '+c.parsed+' leads';}}},
                },
            },
        });
    }

    /* ── 2. Grouped Bar ─────────────────────────────────────────── */
    var ctxBar = document.getElementById('chartGroupedBar');
    if (ctxBar) {
        new Chart(ctxBar, {
            type:'bar',
            data:{
                labels: perUser.map(function(r){return r.nama;}),
                datasets:[
                    {label:'Sudah',     data:perUser.map(function(r){return r.sudah;}),     backgroundColor:C.sudah, borderRadius:4},
                    {label:'Follow Up', data:perUser.map(function(r){return r.follow_up;}), backgroundColor:C.fu,    borderRadius:4},
                    {label:'Tidak',     data:perUser.map(function(r){return r.tidak;}),     backgroundColor:C.tidak, borderRadius:4},
                ],
            },
            options:{
                responsive:true, maintainAspectRatio:false,
                plugins:{legend:{display:false}, tooltip:{callbacks:{label:function(c){return ' '+c.dataset.label+': '+c.parsed.y;}}}},
                scales:{
                    x:{ticks:{autoSkip:false,maxRotation:30,color:C.tick,font:{size:11}},grid:{color:C.grid}},
                    y:{beginAtZero:true,ticks:{stepSize:1,precision:0,color:C.tick},grid:{color:C.grid}},
                },
            },
        });
    }

    /* ── 3. Line — Tren Leads per Bulan ────────────────────────── */
    var ctxLine = document.getElementById('chartLine');
    if (ctxLine) {
        new Chart(ctxLine, {
            type:'line',
            data:{
                labels:lineData.labels,
                datasets:[
                    {
                        label:'Total', data:lineData.total,
                        borderColor:C.total, backgroundColor:'rgba(77,170,125,.15)',
                        borderWidth:2, pointRadius:3, pointBackgroundColor:C.total,
                        fill:true, tension:0.4,
                    },
                    {
                        label:'Sudah', data:lineData.sudah,
                        borderColor:C.sudah, backgroundColor:'transparent',
                        borderWidth:1.5, pointRadius:2, pointBackgroundColor:C.sudah, tension:0.4,
                    },
                    {
                        label:'Follow Up', data:lineData.follow_up,
                        borderColor:C.fu, backgroundColor:'transparent',
                        borderWidth:1.5, pointRadius:2, pointBackgroundColor:C.fu, tension:0.4,
                    },
                    {
                        label:'Tidak', data:lineData.tidak,
                        borderColor:C.tidak, backgroundColor:'transparent',
                        borderWidth:1.5, pointRadius:2, pointBackgroundColor:C.tidak, tension:0.4,
                    },
                ],
            },
            options:{
                responsive:true, maintainAspectRatio:false,
                interaction:{mode:'index',intersect:false},
                plugins:{legend:{display:false}, tooltip:{callbacks:{label:function(c){return ' '+c.dataset.label+': '+c.parsed.y+' leads';}}}},
                scales:{
                    x:{ticks:{color:C.tick,font:{size:10},maxRotation:30},grid:{color:C.grid}},
                    y:{beginAtZero:true,ticks:{stepSize:1,precision:0,color:C.tick},grid:{color:C.grid}},
                },
            },
        });
    }

    /* ── 4. Horizontal Stacked Bar — Ranking Admin ──────────────── */
    var ctxRanking = document.getElementById('chartRanking');
    if (ctxRanking) {
        new Chart(ctxRanking, {
            type:'bar',
            data:{
                labels:rankingData.map(function(r){return r.nama;}),
                datasets:[
                    {label:'Sudah',     data:rankingData.map(function(r){return r.sudah;}),     backgroundColor:C.sudah, borderRadius:4},
                    {label:'Follow Up', data:rankingData.map(function(r){return r.follow_up;}), backgroundColor:C.fu,    borderRadius:4},
                    {label:'Tidak',     data:rankingData.map(function(r){return r.tidak;}),     backgroundColor:C.tidak, borderRadius:4},
                ],
            },
            options:{
                indexAxis:'y',
                responsive:true, maintainAspectRatio:false,
                plugins:{
                    legend:{display:false},
                    tooltip:{callbacks:{
                        label:function(c){return ' '+c.dataset.label+': '+c.parsed.x;},
                        afterBody:function(items){
                            var total=items.reduce(function(s,i){return s+i.parsed.x;},0);
                            return ['Total: '+total];
                        },
                    }},
                },
                scales:{
                    x:{stacked:true,beginAtZero:true,ticks:{stepSize:1,precision:0,color:C.tick},grid:{color:C.grid}},
                    y:{stacked:true,ticks:{color:C.tick,font:{size:11}},grid:{display:false}},
                },
            },
        });
    }

})();
</script>
@endpush