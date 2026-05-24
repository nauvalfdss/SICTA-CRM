<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Model Leads
 *
 * Merepresentasikan data calon mahasiswa / prospek dalam Sales Pipeline.
 *
 * @property int         $leads_id
 * @property int         $user_id
 * @property \Carbon\Carbon $tanggal_awal
 * @property string      $hp
 * @property string      $informasi
 * @property string      $status         — 'Sudah' | 'Follow Up' | 'Tidak'
 * @property string|null $keterangan
 * @property string      $sumber
 * @property string|null $followup
 * @property \Carbon\Carbon|null $tanggal_followup
 * @property string      $jenis_market
 */
class Leads extends Model
{
    protected $table      = 'leads';
    protected $primaryKey = 'leads_id';

    protected $fillable = [
        'user_id',
        'tanggal_awal',
        'hp',
        'informasi',
        'status',
        'keterangan',
        'sumber',
        'followup',
        'tanggal_followup',
        'jenis_market',
    ];

    protected $casts = [
        'tanggal_awal'     => 'date',
        'tanggal_followup' => 'date',
    ];

    // ── Konstanta pilihan ─────────────────────────────────────────────────

    /** Status proses leads */
    const STATUS = [
        'Follow Up',
        'Sudah',
        'Tidak',
    ];

    /** Jenis informasi yang dicari calon mahasiswa */
    const INFORMASI = [
        'S1 Reguler',
        'S1 Karyawan',
        'S2',
        'Mahasiswa Aktif',
        'Program D3 Transfer',
        'Bukan Target PMB',
        'Minat Jurusan Proses',
        'Alumni',
        'Beasiswa',
        'D3',
    ];

    /** Sumber perolehan leads */
    const SUMBER = [
        'Iklan dan Medsos',
        'Landing Page',
    ];

    /** Tingkat ketertarikan / kesiapan calon */
    const JENIS = [
        'No Response',
        'Cold',
        'Warm',
        'Hot',
        'Prospek',
        'Client',
        'Bukan Target',
    ];

    // ── Relasi ────────────────────────────────────────────────────────────

    /**
     * Admin / user yang menginput leads ini.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ── Query Scopes (opsional, memudahkan query di controller lain) ──────

    /**
     * Scope: hanya leads dengan status 'Sudah'.
     */
    public function scopeSudah(Builder $query): Builder
    {
        return $query->where('status', 'Sudah');
    }

    /**
     * Scope: hanya leads dengan status 'Follow Up'.
     */
    public function scopeFollowUp(Builder $query): Builder
    {
        return $query->where('status', 'Follow Up');
    }

    /**
     * Scope: hanya leads dengan status 'Tidak'.
     */
    public function scopeTidak(Builder $query): Builder
    {
        return $query->where('status', 'Tidak');
    }

    /**
     * Scope: filter berdasarkan bulan (format: 'Y-m', contoh '2025-01').
     */
    public function scopeBulan(Builder $query, ?string $bulan): Builder
    {
        if (! $bulan) {
            return $query;
        }

        return $query->whereRaw("DATE_FORMAT(tanggal_awal, '%Y-%m') = ?", [$bulan]);
    }
}