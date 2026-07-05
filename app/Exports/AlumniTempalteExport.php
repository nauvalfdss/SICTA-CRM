<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AlumniTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Template' => new AlumniTemplateSheet(),
            'Panduan'  => new AlumniPanduanSheet(),
        ];
    }
}

// ── Sheet 1 : Template isi data ─────────────────────────────────────────────

class AlumniTemplateSheet implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    public function title(): string { return 'Template'; }

    public function headings(): array
    {
        return [
            'sumber_data',       // A  *wajib
            'detail_data',       // B  *wajib
            'informasi',         // C
            'nama_alumni',       // D  *wajib
            'no_hp',             // E  *wajib
            'email_alumni',      // F
            'tanggal_yudisium',  // G
            'hasil_validasi',    // H
            'respon_responden',  // I
            'status_registrasi', // J
            'jenis_market',      // K
            'keterangan',        // L
        ];
    }

    public function array(): array
    {
        return [
            [
                'Database Siswa Tahun 2025',
                'Data Alumni FEB S1',
                'Info A',
                'Budi Santoso',
                '081234567890',
                'budi@email.com',
                '2025-06-15',
                'Valid',
                'Respon',
                'Follow Up',
                'Warm',
                'Minat S2',
            ],
            [
                'BAAK',
                'Data Alumni FTI S1',
                'Info B',
                'Siti Rahayu',
                '085678901234',
                'siti@email.com',
                '2024-12-20',
                'Valid',
                'Tidak Respon',
                'Tidak',
                'Cold',
                '-',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastCol = $sheet->getHighestColumn();

        $sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF7C3AED']],
            'alignment' => ['horizontal' => 'center'],
        ]);

        // Kolom wajib (A, B, D, E) — tandai kuning
        foreach (['A', 'B', 'D', 'E'] as $col) {
            $sheet->getStyle($col . '1')->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFBBF24']],
                'font' => ['bold' => true, 'color' => ['argb' => 'FF000000']],
            ]);
        }

        $sheet->getStyle('A2:' . $lastCol . '3')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF5F3FF']],
        ]);

        $sheet->freezePane('A2');

        return [];
    }
}

// ── Sheet 2 : Panduan ────────────────────────────────────────────────────────

class AlumniPanduanSheet implements FromArray, WithStyles, ShouldAutoSize, WithTitle
{
    public function title(): string { return 'Panduan'; }

    public function array(): array
    {
        return [
            ['PANDUAN IMPORT DATA ALUMNI'],
            [''],
            ['KOLOM WAJIB DIISI (header kuning):'],
            ['sumber_data',       '→ Pilihan: Database Siswa Tahun 2025 | Database Siswa Tahun 2026 | DIP | CTA WA Tahun 2025 | BAAK'],
            ['detail_data',       '→ Pilihan: Data Alumni FEB S1 | Data Alumni FTI S1 | Data Alumni FKB S1 | Data Alumni FH S1 | Data Alumni FIK'],
            ['nama_alumni',       '→ Nama lengkap alumni (maks 50 karakter)'],
            ['no_hp',             '→ Nomor HP 10-15 digit, tanpa simbol (contoh: 081234567890)'],
            [''],
            ['KOLOM OPSIONAL:'],
            ['informasi',         '→ Maks 50 karakter'],
            ['email_alumni',      '→ Format email valid (contoh: nama@email.com)'],
            ['tanggal_yudisium',  '→ Format: YYYY-MM-DD (contoh: 2025-06-15)'],
            ['hasil_validasi',    '→ Pilihan: Valid | Tidak Valid'],
            ['respon_responden',  '→ Pilihan: Respon | Tidak Respon | Tidak Valid'],
            ['status_registrasi', '→ Pilihan: Sudah | Follow Up | Tidak'],
            ['jenis_market',      '→ Pilihan: Invalid | Cold | Warm | Hot | Prospek'],
            ['keterangan',        '→ Maks 50 karakter'],
            [''],
            ['CATATAN:'],
            ['• Data dengan No HP duplikat akan otomatis dilewati'],
            ['• Baris kosong (nama & HP kosong) akan dilewati'],
            ['• Format file yang diterima: .xlsx, .xls, .csv'],
            ['• Ukuran file maksimal 20 MB'],
            ['• Hapus 2 baris contoh sebelum mengisi data asli'],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FF7C3AED']],
        ]);
        foreach (['A3', 'A9', 'A19'] as $cell) {
            $sheet->getStyle($cell)->applyFromArray([
                'font' => ['bold' => true],
            ]);
        }
        return [];
    }
}