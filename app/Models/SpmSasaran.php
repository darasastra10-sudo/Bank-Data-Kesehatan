<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpmSasaran extends Model
{
    protected $table = 'spm_sasaran';

    protected $fillable = [
        'tahun',
        'bulan',
        'indikator',
        'formula',
        'laki_laki',
        'perempuan',
        'jumlah',
        'persen_penduduk',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'bulan' => 'integer',
        'laki_laki' => 'integer',
        'perempuan' => 'integer',
        'jumlah' => 'integer',
        'persen_penduduk' => 'float',
    ];
}