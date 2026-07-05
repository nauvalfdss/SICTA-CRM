<?php

namespace App\Imports;

use App\Models\Detail;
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

class DetailImport implements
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

    public function chunkSize(): int { return 500; }
    public function batchSize(): int { return 100; }

    public function model(array $row): ?Detail
    {
        // Skip baris kosong
        if (empty($row['nama_siswa']) && empty($row['no_hp'])) {
            $this->rowsSkipped++;
            return null;
        }

        // Normalisasi HP — hanya digit
        $hp = preg_replace('/\D/', '', $row['no_hp'] ?? '');

        // Skip jika HP sudah ada
        if (Detail::where('hp', $hp)->exists()) {
            $this->rowsSkipped++;
            return null;
        }

        // Parse tanggal fleksibel
        $tanggal = now()->format('Y-m-d');
        if (!empty($row['tanggal_blasting'])) {
            try {
                $tanggal = Carbon::parse($row['tanggal_blasting'])->format('Y-m-d');
            } catch (\Exception $e) {
                // tetap pakai today
            }
        }

        $this->rowsImported++;

        return new Detail([
            'tanggal_blasting' => $tanggal,
            'sumber'           => $row['sumber_data'] ?? $row['sumber'] ?? '',
            'detail_data'      => substr($row['detail_data'] ?? '', 0, 50),
            'informasi'        => substr($row['informasi'] ?? '', 0, 50),
            'nama_siswa'       => $row['nama_siswa'] ?? '',
            'hp'               => $hp,
            'hasil'            => $row['hasil_validasi'] ?? $row['hasil'] ?? 'Tidak',
            'respon'           => $row['respon'] ?? 'Tidak Respon',
            'status'           => $row['status_registrasi'] ?? $row['status'] ?? 'Tidak',
            'jenis_market'     => $row['jenis_market'] ?? null,
            'keterangan'       => substr($row['keterangan'] ?? '', 0, 50) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_siswa' => 'required',
            'no_hp'      => 'required',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nama_siswa.required' => 'Kolom nama_siswa wajib diisi.',
            'no_hp.required'      => 'Kolom no_hp wajib diisi.',
        ];
    }

    public function getRowsImported(): int { return $this->rowsImported; }
    public function getRowsSkipped(): int  { return $this->rowsSkipped; }
}