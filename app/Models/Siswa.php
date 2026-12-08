<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'nisn',
        'nama',
        'jenis_kelamin',
        'kelas',
    ];

    public function kartuAnggota()
    {
        return $this->hasOne(KartuAnggota::class);
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
