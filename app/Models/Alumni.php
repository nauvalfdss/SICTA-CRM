<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    // use HasFactory;

    protected $table = 'alumni';
    protected $fillable = [
        'sumber_data',
        'detail_data',
        'informasi',
        'nama_alumni',
        'hp',
        'email_alumni',
        'tanggal_yudisium',
        'hasil_validasi',
        'respon_responden',
        'status_registrasi',
        'jenis_market',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_yudisium'
    ];

    const SUMBER = [
        'Database Siswa Tahun 2025',
        'Database Siswa Tahun 2026',
        'DIP',
        'CTA WA Tahun 2025',
        'BAAK'
    ];

    const DETAIL = [
        'Data Alumni FEB S1',
        'Data Alumni FTI S1',
        'Data Alumni FKB S1',
        'Data Alumni FH S1',
        'Data Alumni FIK'
    ];

    const HASIL = [
        'Valid',
        'Tidak Valid'
    ];

    const RESPON = [
        'Respon',
        'Tidak Respon',
        'Tidak Valid'
    ];

    const STATUS = [
        'Sudah',
        'Follow Up',
        'Tidak'
    ];

    const JENIS = [
        'Invalid',
        'Cold',
        'Warm',
        'Hot',
        'Prospek'
    ];


}
