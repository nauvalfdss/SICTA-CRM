<?php

namespace App\Exports;

use App\Models\Alumni;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class AlumniExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    public function title(): string
    {
        return 'Data Alumni';
    }

    public function query()
    {
        return Alumni::query()->orderBy('nama_alumni', 'asc');
    }

    public function headings(): array
    {
        return [
            'No',
            'Sumber Data',
            'Detail Data',
            'Informasi',
            'Nama Alumni',
            'No HP',
            'Email Alumni',
            'Tanggal Yudisium',
            'Hasil Validasi',
            'Respon Responden',
            'Status Registrasi',
            'Jenis Market',
            'Keterangan',
        ];
    }

    public function map($alumni): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $alumni->sumber_data,
            $alumni->detail_data,
            $alumni->informasi,
            $alumni->nama_alumni,
            $alumni->hp,
            $alumni->email_alumni,
            $alumni->tanggal_yudisium
                ? \Carbon\Carbon::parse($alumni->tanggal_yudisium)->format('d/m/Y')
                : '',
            $alumni->hasil_validasi,
            $alumni->respon_responden,
            $alumni->status_registrasi,
            $alumni->jenis_market,
            $alumni->keterangan,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        $lastCol = $sheet->getHighestColumn();

        // Header row
        $sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size'  => 11,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF7C3AED'], // ungu — beda dari siswa (biru)
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical'   => 'center',
            ],
        ]);

        // Alternating row color
        for ($i = 2; $i <= $lastRow; $i++) {
            $color = ($i % 2 === 0) ? 'FFF5F3FF' : 'FFFFFFFF';
            $sheet->getStyle('A' . $i . ':' . $lastCol . $i)->applyFromArray([
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['argb' => $color],
                ],
                'alignment' => ['vertical' => 'center'],
            ]);
        }

        // Border seluruh tabel
        if ($lastRow > 1) {
            $sheet->getStyle('A1:' . $lastCol . $lastRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => 'thin',
                        'color'       => ['argb' => 'FFD1D5DB'],
                    ],
                ],
            ]);
        }

        $sheet->freezePane('A2');
        $sheet->getRowDimension(1)->setRowHeight(25);

        return [];
    }
}