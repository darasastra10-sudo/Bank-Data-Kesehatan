<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendudukTahun extends Model
{
    protected $table = 'penduduk_tahuns';

    protected $fillable = [
        'tahun',
        'jumlah_penduduk',
    ];
}