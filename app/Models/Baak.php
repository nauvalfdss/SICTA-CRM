<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Baak extends Model
{
    // use HasFactory;

    protected $table = 'baak';

    protected $fillable = [
        'tanggal',
        'sumber_data',
        'detail_data',
        'informasi',
        'total_data'
    ];

    protected $casts = [
        'tanggal' => 'date'
    ];
}
