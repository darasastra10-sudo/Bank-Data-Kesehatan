<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bidang extends Model
{
    protected $fillable = [
        'kode',
        'nama_bidang',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}