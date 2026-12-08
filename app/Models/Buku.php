<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = [
        'kategori_id',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class);
    }

    public function peminjamans()
    {
        return $this->belongsToMany(
            Peminjaman::class,
            'detail_peminjamen',
            'buku_id',
            'peminjaman_id'
        )->withPivot('jumlah')->withTimestamps();
    }
}
