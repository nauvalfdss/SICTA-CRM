<?php

namespace App\Imports;

use App\Models\Leads;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\Log;

class LeadsImport implements 
    ToModel, 
    WithHeadingRow, 
    WithBatchInserts, 
    WithChunkReading,
    SkipsOnError
{
    use SkipsErrors;

    /**
     * Map setiap baris Excel ke model Leads
     */
    public function model(array $row)
{
    // Pisahkan nama dari format "Firdaus - Magang"
    $namaAdmin = trim(explode(' - ', $row['nama_admin'])[0]);
    $user = User::where('nama', $namaAdmin)->first();

    if (!$user) {
        Log::warning('User tidak ditemukan: ' . $row['nama_admin'] . ' → dicari: ' . $namaAdmin);
        return null;
    }

    // cek duplikat HP
    if (Leads::where('hp', $row['nomor_telpon_camaba'])->exists()) {
        return null;
    }

    return new Leads([
        'user_id'          => $user->id,
        'tanggal_awal'     => $this->parseDate($row['tanggal_chat_awal']),
        'hp'               => $row['nomor_telpon_camaba'],
        'informasi'        => $row['informasi_yang_di_butuhkan'],
        'status'           => $row['proses_registrasi'],
        'keterangan'       => $row['keterangan'] ?? null,
        'sumber'           => $row['sumber'],
        'followup'         => $row['banyak_follow_up'] ?? null,
        'tanggal_followup' => $this->parseDate($row['tanggal_follow_up_terakhir']),
        'jenis_market'     => $row['jenis_market'],
    ]);
}

    /**
     * Parse tanggal dari berbagai format
     */
    private function parseDate($value)
    {
        if (empty($value)) return null;

        // Jika berupa angka serial Excel
        if (is_numeric($value)) {
            return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)
                ->format('Y-m-d');
        }

        // Coba parse format string umum
        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Jumlah baris per batch insert (efisiensi untuk ribuan data)
     */
    public function batchSize(): int
    {
        return 500;
    }

    /**
     * Jumlah baris yang dibaca per chunk (hemat memori)
     */
    public function chunkSize(): int
    {
        return 500;
    }
}