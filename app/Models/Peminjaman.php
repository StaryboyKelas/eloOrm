<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $fillable = [
        'siswa_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }

    public function bukus()
    {
        return $this->belongsToMany(
            Buku::class,
            'detail_peminjamen',
            'peminjaman_id',
            'buku_id'
        )->withPivot('jumlah')->withTimestamps();
    }
}
