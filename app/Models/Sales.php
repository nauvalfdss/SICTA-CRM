<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
   public $timestamps = false;
   protected $table = 'sales';
   protected $guarded = ['id'];
}
