<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blasting extends Model
{
    protected $table = 'blasting';
    protected $fillable = [
        'user_id',
        'tanggal',
        'sumber_data',
        'detail_data',
        'berhasil',
        'valid',
        'tidak_valid',
        'sisa_data',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    const SUMBER = [
        'Database Siswa Tahun 2026',
        'Database Siswa Tahun 2027',
        'DIP',
        'CTA WA Tahun 2026',
        'CTA WA Tahun 2026',
        'BAAK'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
