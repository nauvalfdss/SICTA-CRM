<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detail extends Model
{
    protected $table = 'detail';

    protected $fillable = [
        'tanggal_blasting',
        'sumber',
        'detail_data',
        'informasi',
        'nama_siswa',
        'hp',
        'hasil',
        'respon',
        'status',
        'jenis_market',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_blasting' => 'date'
    ];

    const SUMBER = [
        'Database Siswa Tahun 2026',
        'Database Siswa Tahun 2027',
        'DIP',
        'CTA WA Tahun 2026'
    ];

    const HASIL = [
        'Valid',
        'Tidak'
    ];

    const RESPON = [
        'Respon',
        'Tidak Respon',
        'Tidak Valid',
    ];

    const STATUS = [
        'Sudah',
        'Follow Up',
        'Tidak'
    ];

    const JENIS = [
        'No Respone',
        'Cold',
        'Warm',
        'Hot',
        'Prospek'
    ];
}
