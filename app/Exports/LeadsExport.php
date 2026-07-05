<?php

namespace App\Exports;

use App\Models\Leads;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Carbon; // <--- WAJIB IMPORT INI

class LeadsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Mengambil data dengan eger loading 'user' agar hemat query
        return Leads::with('user')->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal Chat Awal',
            'Nomor Telpon Camaba',
            'Informasi Yang di butuhkan',
            'Proses Registrasi',
            'Keterangan',
            'Sumber',
            'Banyak Follow Up',
            'Tanggal Follow Up Terakhir',
            'Jenis Market',
            'Nama Admin',
        ];
    }

    public function map($row): array
    {
        // PENGAMAN: Konversi tanggal menggunakan helper Carbon secara aman
        $tanggalAwal = null;
        if ($row->tanggal_awal) {
            try {
                $tanggalAwal = Carbon::parse($row->tanggal_awal)->format('Y-m-d');
            } catch (\Exception $e) {
                $tanggalAwal = $row->tanggal_awal; // jika gagal parse, kirim string aslinya
            }
        }

        $tanggalFollowup = null;
        if ($row->tanggal_followup) {
            try {
                $tanggalFollowup = Carbon::parse($row->tanggal_followup)->format('Y-m-d');
            } catch (\Exception $e) {
                $tanggalFollowup = $row->tanggal_followup;
            }
        }

        return [
            $tanggalAwal,
            $row->hp,
            $row->informasi,
            $row->status,
            $row->keterangan,
            $row->sumber,
            $row->followup,
            $tanggalFollowup,
            $row->jenis_market,
            $row->user->nama ?? 'N/A',
        ];
    }
}