<?php

namespace App\Exports;

use App\Models\Detail;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class DetailExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    public function title(): string
    {
        return 'Data Detail Blasting';
    }

    public function query()
    {
        return Detail::query()->orderBy('nama_siswa', 'asc');
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal Blasting',
            'Sumber Data',
            'Detail Data',
            'Informasi',
            'Nama Siswa',
            'No HP',
            'Hasil Validasi',
            'Respon',
            'Status Registrasi',
            'Jenis Market',
            'Keterangan',
        ];
    }

    public function map($detail): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $detail->tanggal_blasting
                ? $detail->tanggal_blasting->format('d/m/Y')
                : '',
            $detail->sumber,
            $detail->detail_data,
            $detail->informasi,
            $detail->nama_siswa,
            $detail->hp,
            $detail->hasil,
            $detail->respon,
            $detail->status,
            $detail->jenis_market ?? '-',
            $detail->keterangan ?? '-',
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
                'startColor' => ['argb' => 'FFD97706'], // amber/orange
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical'   => 'center',
            ],
        ]);

        // Alternating row color
        for ($i = 2; $i <= $lastRow; $i++) {
            $color = ($i % 2 === 0) ? 'FFFEFCE8' : 'FFFFFFFF';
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