<?php

namespace App\Http\Controllers;

use App\Models\Leads;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * BerandaController
 *
 * Menampilkan dashboard Sales Pipeline di halaman beranda backend.
 * View  : resources/views/backend/v_beranda/index.blade.php
 * Route : GET backend/beranda  →  name('backend.beranda')
 *
 * Query params opsional:
 *   ?user_id=  — filter statistik per admin tertentu
 *   ?bulan=    — filter per bulan (format Y-m, contoh: 2025-01)
 */
class BerandaController extends Controller
{
    public function berandaBackend(Request $request)
    {
        // ── 1. Nilai filter dari URL ─────────────────────────────────
        $selectedUserId = $request->query('user_id');
        $selectedBulan  = $request->query('bulan');

        // ── 2. Dropdown: user yang punya leads ──────────────────────
        $users = User::whereHas('leads')->orderBy('nama')->get();

        // ── 3. Statistik GLOBAL ──────────────────────────────────────
        $globalStats = $this->hitungStatistik(
            Leads::query()->when($selectedBulan, fn($q) =>
                $q->whereRaw("DATE_FORMAT(tanggal_awal, '%Y-%m') = ?", [$selectedBulan])
            )
        );

        // ── 4. Tabel ringkasan PER USER ──────────────────────────────
        $perUserStats = Leads::select(
                'user_id',
                DB::raw("SUM(CASE WHEN status = 'Sudah'     THEN 1 ELSE 0 END) as sudah"),
                DB::raw("SUM(CASE WHEN status = 'Follow Up' THEN 1 ELSE 0 END) as follow_up"),
                DB::raw("SUM(CASE WHEN status = 'Tidak'     THEN 1 ELSE 0 END) as tidak"),
                DB::raw('COUNT(*) as total')
            )
            ->with('user:id,nama')
            ->when($selectedBulan, fn($q) =>
                $q->whereRaw("DATE_FORMAT(tanggal_awal, '%Y-%m') = ?", [$selectedBulan])
            )
            ->groupBy('user_id')
            ->get();

        // ── 5. Statistik FILTERED (jika admin dipilih) ───────────────
        $filteredStats = null;
        $filteredUser  = null;

        if ($selectedUserId) {
            $filteredUser  = User::find($selectedUserId);
            $filteredStats = $this->hitungStatistik(
                Leads::query()
                    ->where('user_id', $selectedUserId)
                    ->when($selectedBulan, fn($q) =>
                        $q->whereRaw("DATE_FORMAT(tanggal_awal, '%Y-%m') = ?", [$selectedBulan])
                    )
            );
        }

        // ── 6. Chart: grouped bar per user ───────────────────────────
        $chartPerUser = Leads::select(
                'user_id',
                DB::raw("SUM(CASE WHEN status = 'Sudah'     THEN 1 ELSE 0 END) as sudah"),
                DB::raw("SUM(CASE WHEN status = 'Follow Up' THEN 1 ELSE 0 END) as follow_up"),
                DB::raw("SUM(CASE WHEN status = 'Tidak'     THEN 1 ELSE 0 END) as tidak")
            )
            ->with('user:id,nama')
            ->when($selectedBulan, fn($q) =>
                $q->whereRaw("DATE_FORMAT(tanggal_awal, '%Y-%m') = ?", [$selectedBulan])
            )
            ->groupBy('user_id')
            ->get()
            ->map(fn($row) => [
                'nama'      => $row->user?->nama ?? 'Unknown',
                'sudah'     => (int) $row->sudah,
                'follow_up' => (int) $row->follow_up,
                'tidak'     => (int) $row->tidak,
            ]);

        // ── 7. Chart: donut global ───────────────────────────────────
        $chartGlobalDonut = [
            'labels' => ['Sudah', 'Follow Up', 'Tidak'],
            'data'   => [
                (int) $globalStats['sudah'],
                (int) $globalStats['follow_up'],
                (int) $globalStats['tidak'],
            ],
        ];

        // ── 8. Chart: LINE — tren leads per bulan (12 bulan terakhir) ─
        // Basis tanggal: pakai bulan filter jika ada, jika tidak pakai hari ini
        $lineBaseDate = $selectedBulan
            ? \Carbon\Carbon::parse($selectedBulan . '-01')->endOfMonth()
            : now();

        $rawLine = Leads::select(
                DB::raw("DATE_FORMAT(tanggal_awal, '%Y-%m') as bulan"),
                DB::raw("SUM(CASE WHEN status = 'Sudah'     THEN 1 ELSE 0 END) as sudah"),
                DB::raw("SUM(CASE WHEN status = 'Follow Up' THEN 1 ELSE 0 END) as follow_up"),
                DB::raw("SUM(CASE WHEN status = 'Tidak'     THEN 1 ELSE 0 END) as tidak"),
                DB::raw('COUNT(*) as total')
            )
            ->when($selectedUserId, fn($q) => $q->where('user_id', $selectedUserId))
            ->whereBetween('tanggal_awal', [
                $lineBaseDate->copy()->subMonths(11)->startOfMonth(),
                $lineBaseDate->copy()->endOfMonth(),
            ])
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->keyBy('bulan');

        // Pastikan 12 label lengkap meski ada bulan kosong
        $lineLabels   = [];
        $lineSudah    = [];
        $lineFollowUp = [];
        $lineTidak    = [];
        $lineTotal    = [];

        for ($i = 11; $i >= 0; $i--) {
            $key   = $lineBaseDate->copy()->subMonths($i)->format('Y-m');
            $label = $lineBaseDate->copy()->subMonths($i)->isoFormat('MMM YY');
            $row   = $rawLine->get($key);

            $lineLabels[]   = $label;
            $lineSudah[]    = $row ? (int) $row->sudah     : 0;
            $lineFollowUp[] = $row ? (int) $row->follow_up : 0;
            $lineTidak[]    = $row ? (int) $row->tidak     : 0;
            $lineTotal[]    = $row ? (int) $row->total     : 0;
        }

        $chartLeadsLine = [
            'labels'    => $lineLabels,
            'sudah'     => $lineSudah,
            'follow_up' => $lineFollowUp,
            'tidak'     => $lineTidak,
            'total'     => $lineTotal,
        ];

        // ── 9. Chart: HORIZONTAL BAR — ranking admin by total leads ───
        // Pakai $chartPerUser yang sudah ada, tinggal sort — tanpa query tambahan
        $chartRankingAdmin = $chartPerUser
            ->map(fn($r) => array_merge($r, [
                'total' => $r['sudah'] + $r['follow_up'] + $r['tidak'],
            ]))
            ->sortByDesc('total')
            ->values();

        return view('backend.v_beranda.index', [
            'judul'             => 'Halaman Beranda',
            'users'             => $users,
            'selectedUserId'    => $selectedUserId,
            'selectedBulan'     => $selectedBulan,
            'globalStats'       => $globalStats,
            'perUserStats'      => $perUserStats,
            'filteredStats'     => $filteredStats,
            'filteredUser'      => $filteredUser,
            'chartPerUser'      => $chartPerUser,
            'chartGlobalDonut'  => $chartGlobalDonut,
            'chartLeadsLine'    => $chartLeadsLine,      // ← baru
            'chartRankingAdmin' => $chartRankingAdmin,   // ← baru
        ]);
    }

    // ────────────────────────────────────────────────────────────────
    // PRIVATE HELPER
    // ────────────────────────────────────────────────────────────────

    private function hitungStatistik($query): array
    {
        $row = (clone $query)->select(
            DB::raw("SUM(CASE WHEN status = 'Sudah'     THEN 1 ELSE 0 END) as sudah"),
            DB::raw("SUM(CASE WHEN status = 'Follow Up' THEN 1 ELSE 0 END) as follow_up"),
            DB::raw("SUM(CASE WHEN status = 'Tidak'     THEN 1 ELSE 0 END) as tidak"),
            DB::raw('COUNT(*) as total')
        )->first();

        $total    = (int) ($row->total     ?? 0);
        $sudah    = (int) ($row->sudah     ?? 0);
        $followUp = (int) ($row->follow_up ?? 0);
        $tidak    = (int) ($row->tidak     ?? 0);

        return [
            'total'         => $total,
            'sudah'         => $sudah,
            'follow_up'     => $followUp,
            'tidak'         => $tidak,
            'pct_sudah'     => $total > 0 ? round($sudah    / $total * 100, 1) : 0,
            'pct_follow_up' => $total > 0 ? round($followUp / $total * 100, 1) : 0,
            'pct_tidak'     => $total > 0 ? round($tidak    / $total * 100, 1) : 0,
        ];
    }
}