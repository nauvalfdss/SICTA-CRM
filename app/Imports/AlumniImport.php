<?php

namespace App\Imports;

use App\Models\Alumni;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Carbon\Carbon;

class AlumniImport implements
    ToModel,
    WithHeadingRow,
    WithChunkReading,
    WithBatchInserts,
    WithValidation,
    SkipsOnError,
    SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;

    private int $rowsImported = 0;
    private int $rowsSkipped  = 0;

    /** Proses 500 baris per chunk — aman untuk puluhan ribu data */
    public function chunkSize(): int { return 500; }

    /** Insert 100 model sekaligus per query */
    public function batchSize(): int { return 100; }

    public function model(array $row): ?Alumni
    {
        // Skip baris benar-benar kosong
        if (empty($row['nama_alumni']) && empty($row['no_hp'])) {
            $this->rowsSkipped++;
            return null;
        }

        // Normalisasi HP — hanya digit
        $hp = preg_replace('/\D/', '', $row['no_hp'] ?? '');

        // Skip jika HP sudah ada
        if (Alumni::where('hp', $hp)->exists()) {
            $this->rowsSkipped++;
            return null;
        }

        // Parse tanggal fleksibel
        $tanggal = null;
        if (!empty($row['tanggal_yudisium'])) {
            try {
                $tanggal = Carbon::parse($row['tanggal_yudisium'])->format('Y-m-d');
            } catch (\Exception $e) {
                $tanggal = now()->format('Y-m-d');
            }
        }

        $this->rowsImported++;

        return new Alumni([
            'sumber_data'       => $row['sumber_data'] ?? '',
            'detail_data'       => $row['detail_data'] ?? '',
            'informasi'         => substr($row['informasi'] ?? '', 0, 50),
            'nama_alumni'       => $row['nama_alumni'] ?? '',
            'hp'                => $hp,
            'email_alumni'      => $row['email_alumni'] ?? '',
            'tanggal_yudisium'  => $tanggal ?? now()->format('Y-m-d'),
            'hasil_validasi'    => $row['hasil_validasi'] ?? 'Tidak Valid',
            'respon_responden'  => $row['respon_responden'] ?? 'Tidak Respon',
            'status_registrasi' => $row['status_registrasi'] ?? 'Tidak',
            'jenis_market'      => $row['jenis_market'] ?? 'Cold',
            'keterangan'        => substr($row['keterangan'] ?? '-', 0, 50),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_alumni' => 'required',
            'no_hp'       => 'required',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nama_alumni.required' => 'Kolom nama_alumni wajib diisi.',
            'no_hp.required'       => 'Kolom no_hp wajib diisi.',
        ];
    }

    public function getRowsImported(): int { return $this->rowsImported; }
    public function getRowsSkipped(): int  { return $this->rowsSkipped; }
}