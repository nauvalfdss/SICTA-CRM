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

class SiswaTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Template'  => new SiswaTemplateSheet(),
            'Panduan'   => new SiswaPanduanSheet(),
        ];
    }
}

// ── Sheet 1: Template data ──────────────────────────────────────────────────

class SiswaTemplateSheet implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    public function title(): string { return 'Template'; }

    public function headings(): array
    {
        return [
            'tanggal_blasting', // A
            'sumber_data',      // B
            'detail_data',      // C
            'informasi',        // D
            'nama_siswa',       // E  *wajib
            'no_hp',            // F  *wajib
            'hasil_validasi',   // G
            'respon',           // H
            'status_registrasi',// I
            'jenis_market',     // J
            'keterangan',       // K
        ];
    }

    public function array(): array
    {
        // Contoh 2 baris agar user paham format
        return [
            [
                '2026-01-15',
                'Database Siswa Tahun 2026',
                'Detail A',
                'Info A',
                'Budi Santoso',
                '081234567890',
                'Valid',
                'Respon',
                'Follow Up',
                'Warm',
                'Minat jurusan TI',
            ],
            [
                '2026-02-20',
                'DIP',
                'Detail B',
                'Info B',
                'Siti Rahayu',
                '085678901234',
                'Valid',
                'Tidak Respon',
                'Tidak',
                'Cold',
                '',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastCol = $sheet->getHighestColumn();

        // Heading row
        $sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF16A34A']],
            'alignment' => ['horizontal' => 'center'],
        ]);

        // Kolom wajib (E & F) — tandai kuning
        foreach (['E', 'F'] as $col) {
            $sheet->getStyle($col . '1')->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFFBBF24']],
                'font' => ['bold' => true, 'color' => ['argb' => 'FF000000']],
            ]);
        }

        // Row contoh — warna muda
        $sheet->getStyle('A2:' . $lastCol . '3')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFECFDF5']],
        ]);

        $sheet->freezePane('A2');

        return [];
    }
}

// ── Sheet 2: Panduan ────────────────────────────────────────────────────────

class SiswaPanduanSheet implements FromArray, WithStyles, ShouldAutoSize, WithTitle
{
    public function title(): string { return 'Panduan'; }

    public function array(): array
    {
        return [
            ['PANDUAN IMPORT DATA SISWA'],
            [''],
            ['KOLOM WAJIB DIISI:'],
            ['nama_siswa', '→ Nama lengkap siswa'],
            ['no_hp',      '→ Nomor HP (10-15 digit, tanpa simbol)'],
            [''],
            ['KOLOM OPSIONAL:'],
            ['tanggal_blasting',  '→ Format: YYYY-MM-DD (contoh: 2026-01-15)'],
            ['sumber_data',       '→ Pilihan: Database Siswa Tahun 2026 | Database Siswa Tahun 2027 | DIP | CTA WA Tahun 2026'],
            ['detail_data',       '→ Maks 50 karakter'],
            ['informasi',         '→ Maks 50 karakter'],
            ['hasil_validasi',    '→ Pilihan: Valid | Tidak'],
            ['respon',            '→ Pilihan: Respon | Tidak Respon | Tidak Valid'],
            ['status_registrasi', '→ Pilihan: Sudah | Follow Up | Tidak'],
            ['jenis_market',      '→ Pilihan: No Respone | Cold | Warm | Hot | Prospek'],
            ['keterangan',        '→ Maks 50 karakter'],
            [''],
            ['CATATAN:'],
            ['• Baris dengan No HP duplikat akan otomatis dilewati'],
            ['• Baris kosong akan dilewati'],
            ['• Ukuran file maksimal 20 MB'],
            ['• Format file: .xlsx, .xls, atau .csv'],
            ['• Hapus 2 baris contoh sebelum mengisi data asli'],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FF1D4ED8']],
        ]);
        $sheet->getStyle('A3')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFDC2626']],
        ]);
        $sheet->getStyle('A7')->applyFromArray([
            'font' => ['bold' => true],
        ]);
        $sheet->getStyle('A18')->applyFromArray([
            'font' => ['bold' => true],
        ]);
        return [];
    }
}