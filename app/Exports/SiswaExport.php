<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class SiswaExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = Siswa::query()->orderBy('nama_siswa', 'asc');

        if (!empty($this->filters['sumber'])) {
            $query->where('sumber', $this->filters['sumber']);
        }
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }
        if (!empty($this->filters['tanggal_from'])) {
            $query->whereDate('tanggal_blasting', '>=', $this->filters['tanggal_from']);
        }
        if (!empty($this->filters['tanggal_to'])) {
            $query->whereDate('tanggal_blasting', '<=', $this->filters['tanggal_to']);
        }

        return $query;
    }

    public function title(): string
    {
        return 'Data Siswa';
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

    public function map($siswa): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $siswa->tanggal_blasting ? $siswa->tanggal_blasting->format('d/m/Y') : '',
            $siswa->sumber,
            $siswa->detail_data,
            $siswa->informasi,
            $siswa->nama_siswa,
            $siswa->hp,
            $siswa->hasil,
            $siswa->respon,
            $siswa->status,
            $siswa->jenis_market ?? '-',
            $siswa->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        $lastCol = $sheet->getHighestColumn();

        // Header style
        $sheet->getStyle('A1:' . $lastCol . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF2563EB'],
            ],
            'alignment' => [
                'horizontal' => 'center',
                'vertical' => 'center',
            ],
        ]);

        // Data rows alternating color
        for ($i = 2; $i <= $lastRow; $i++) {
            $color = ($i % 2 === 0) ? 'FFEFF6FF' : 'FFFFFFFF';
            $sheet->getStyle('A' . $i . ':' . $lastCol . $i)->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['argb' => $color],
                ],
                'alignment' => ['vertical' => 'center'],
            ]);
        }

        // Border untuk semua data
        if ($lastRow > 1) {
            $sheet->getStyle('A1:' . $lastCol . $lastRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => 'thin',
                        'color' => ['argb' => 'FFD1D5DB'],
                    ],
                ],
            ]);
        }

        // Freeze header row
        $sheet->freezePane('A2');

        // Row height header
        $sheet->getRowDimension(1)->setRowHeight(25);

        return [];
    }
}