<?php

namespace App\Http\Controllers;

use App\Models\Leads;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * DashboardController
 *
 * Menampilkan ringkasan statistik Sales Pipeline:
 * - Statistik global (semua admin)
 * - Statistik per user (dengan filter)
 * - Data untuk grafik (per status & per user)
 */
class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard dengan statistik leads.
     *
     * Query params (opsional):
     *   ?user_id=  — filter berdasarkan user tertentu
     *   ?bulan=    — filter berdasarkan bulan (format: Y-m)
     */
    public function index(Request $request)
    {
        // ── 1. Data filter ──────────────────────────────────────────────
        $selectedUserId = $request->query('user_id');
        $selectedBulan  = $request->query('bulan');       // format: "2025-01"

        // Daftar user yang punya leads (untuk dropdown filter)
        $users = User::whereHas('leads')->orderBy('nama')->get();

        // ── 2. Statistik GLOBAL (semua user, semua waktu / bulan yg dipilih) ──
        $globalQuery = $this->baseQuery()->when($selectedBulan, function ($q) use ($selectedBulan) {
            $q->whereRaw("DATE_FORMAT(tanggal_awal, '%Y-%m') = ?", [$selectedBulan]);
        });

        $globalStats = $this->hitungStatistik($globalQuery);

        // ── 3. Statistik PER USER ────────────────────────────────────────
        // Tabel ringkasan: setiap user berapa sudah / follow up / tidak
        $perUserStats = Leads::select(
                'user_id',
                DB::raw("SUM(CASE WHEN status = 'Sudah'     THEN 1 ELSE 0 END) as sudah"),
                DB::raw("SUM(CASE WHEN status = 'Follow Up' THEN 1 ELSE 0 END) as follow_up"),
                DB::raw("SUM(CASE WHEN status = 'Tidak'     THEN 1 ELSE 0 END) as tidak"),
                DB::raw('COUNT(*) as total')
            )
            ->with('user:id,nama')
            ->when($selectedBulan, function ($q) use ($selectedBulan) {
                $q->whereRaw("DATE_FORMAT(tanggal_awal, '%Y-%m') = ?", [$selectedBulan]);
            })
            ->groupBy('user_id')
            ->get();

        // ── 4. Statistik FILTERED (per user yang dipilih) ───────────────
        $filteredStats = null;
        $filteredUser  = null;

        if ($selectedUserId) {
            $filteredUser  = User::find($selectedUserId);
            $filteredQuery = $this->baseQuery()
                ->where('user_id', $selectedUserId)
                ->when($selectedBulan, function ($q) use ($selectedBulan) {
                    $q->whereRaw("DATE_FORMAT(tanggal_awal, '%Y-%m') = ?", [$selectedBulan]);
                });

            $filteredStats = $this->hitungStatistik($filteredQuery);
        }

        // ── 5. Data GRAFIK ───────────────────────────────────────────────
        // Grafik batang: jumlah leads per status per user (untuk chart grouped bar)
        $chartPerUser = Leads::select(
                'user_id',
                DB::raw("SUM(CASE WHEN status = 'Sudah'     THEN 1 ELSE 0 END) as sudah"),
                DB::raw("SUM(CASE WHEN status = 'Follow Up' THEN 1 ELSE 0 END) as follow_up"),
                DB::raw("SUM(CASE WHEN status = 'Tidak'     THEN 1 ELSE 0 END) as tidak")
            )
            ->with('user:id,nama')
            ->when($selectedBulan, function ($q) use ($selectedBulan) {
                $q->whereRaw("DATE_FORMAT(tanggal_awal, '%Y-%m') = ?", [$selectedBulan]);
            })
            ->groupBy('user_id')
            ->get()
            ->map(fn($row) => [
                'nama'      => $row->user?->nama ?? 'Unknown',
                'sudah'     => (int) $row->sudah,
                'follow_up' => (int) $row->follow_up,
                'tidak'     => (int) $row->tidak,
            ]);

        // Grafik donut global: distribusi status keseluruhan
        $chartGlobalDonut = [
            'labels' => ['Sudah', 'Follow Up', 'Tidak'],
            'data'   => [
                (int) $globalStats['sudah'],
                (int) $globalStats['follow_up'],
                (int) $globalStats['tidak'],
            ],
        ];

        return view('backend.v_dashboard.index', compact(
            'judul',
            'users',
            'selectedUserId',
            'selectedBulan',
            'globalStats',
            'perUserStats',
            'filteredStats',
            'filteredUser',
            'chartPerUser',
            'chartGlobalDonut',
        ));
    }

    // ────────────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ────────────────────────────────────────────────────────────────────

    /**
     * Base Eloquent query untuk tabel leads.
     */
    private function baseQuery()
    {
        return Leads::query();
    }

    /**
     * Hitung statistik (total, sudah, follow_up, tidak, persentase)
     * dari query builder yang diberikan.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return array{total:int, sudah:int, follow_up:int, tidak:int, pct_sudah:float, pct_follow_up:float, pct_tidak:float}
     */
    private function hitungStatistik($query): array
    {
        $rows = (clone $query)->select(
            DB::raw("SUM(CASE WHEN status = 'Sudah'     THEN 1 ELSE 0 END) as sudah"),
            DB::raw("SUM(CASE WHEN status = 'Follow Up' THEN 1 ELSE 0 END) as follow_up"),
            DB::raw("SUM(CASE WHEN status = 'Tidak'     THEN 1 ELSE 0 END) as tidak"),
            DB::raw('COUNT(*) as total')
        )->first();

        $total     = (int) ($rows->total     ?? 0);
        $sudah     = (int) ($rows->sudah     ?? 0);
        $followUp  = (int) ($rows->follow_up ?? 0);
        $tidak     = (int) ($rows->tidak     ?? 0);

        return [
            'total'        => $total,
            'sudah'        => $sudah,
            'follow_up'    => $followUp,
            'tidak'        => $tidak,
            'pct_sudah'    => $total > 0 ? round($sudah    / $total * 100, 1) : 0,
            'pct_follow_up'=> $total > 0 ? round($followUp / $total * 100, 1) : 0,
            'pct_tidak'    => $total > 0 ? round($tidak    / $total * 100, 1) : 0,
        ];
    }
}