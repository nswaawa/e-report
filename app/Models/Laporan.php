<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = [
        'judul',
        'detail',
        'tanggal',
        'foto',
        'status',
        'pelapor_id',
    ];

}
