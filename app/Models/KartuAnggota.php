<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartuAnggota extends Model
{
    protected $fillable = [
        'siswa_id',
        'nomor_kartu',
        'tanggal_terbit',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
