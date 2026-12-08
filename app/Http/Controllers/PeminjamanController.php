<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Peminjaman::with('siswa', 'bukus')->get();
        $siswas = Siswa::all();
        $bukus = Buku::all();

        return view('pages.peminjaman.peminjaman', compact('data', 'siswas', 'bukus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswas = Siswa::all();
        $bukus = Buku::all();

        return view('pages.peminjaman.peminjaman_tambah', compact('siswas', 'bukus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'buku_id' => 'required|array|min:1',
            'buku_id.*' => 'required|exists:bukus,id|distinct',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            // Membuat data peminjaman
            $data = Peminjaman::create([
                'siswa_id' => $request->siswa_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'Dipinjam',
            ]);

            // Menambahkan buku dan mengurangi stok
            foreach ($request->buku_id as $index => $bukuId) {

                $jumlah = $request->jumlah[$index];

                $buku = Buku::whereKey($bukuId)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Mengecek apakah stok mencukupi
                if ($buku->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Stok buku {$buku->judul} tidak mencukupi.",
                    ]);
                }

                $data->bukus()->attach($bukuId, [
                    'jumlah' => $jumlah,
                ]);

                // Mengurangi stok buku
                $buku->decrement('stok', $jumlah);
            }
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Peminjaman $peminjaman)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Peminjaman $peminjaman)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:Dipinjam,Dikembalikan',
            'buku_id' => 'required|array|min:1',
            'buku_id.*' => 'required|exists:bukus,id|distinct',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $id) {

            $data = Peminjaman::with('bukus')
                ->lockForUpdate()
                ->findOrFail($id);

            // Mengembalikan stok buku lama jika masih dipinjam
            if ($data->status == 'Dipinjam') {
                foreach ($data->bukus as $bukuLama) {
                    $buku = Buku::whereKey($bukuLama->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $buku->increment('stok', $bukuLama->pivot->jumlah);
                }
            }

            // Memperbarui data utama peminjaman
            $data->update([
                'siswa_id' => $request->siswa_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => $request->status,
            ]);

            // Menghapus hubungan buku yang lama
            $data->bukus()->detach();

            // Menambahkan hubungan buku yang baru
            foreach ($request->buku_id as $index => $bukuId) {

                $jumlah = $request->jumlah[$index];

                $buku = Buku::whereKey($bukuId)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Mengurangi stok jika status masih dipinjam
                if ($request->status == 'Dipinjam') {

                    if ($buku->stok < $jumlah) {
                        throw ValidationException::withMessages([
                            'jumlah' => "Stok buku {$buku->judul} tidak mencukupi.",
                        ]);
                    }

                    $buku->decrement('stok', $jumlah);
                }

                $data->bukus()->attach($bukuId, [
                    'jumlah' => $jumlah,
                ]);
            }
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $data = Peminjaman::with('bukus')
                ->lockForUpdate()
                ->findOrFail($id);

            // Mengembalikan stok jika buku belum dikembalikan
            if ($data->status == 'Dipinjam') {
                foreach ($data->bukus as $bukuLama) {

                    $buku = Buku::whereKey($bukuLama->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $buku->increment('stok', $bukuLama->pivot->jumlah);
                }
            }

            // Menghapus data peminjaman
            $data->delete();
        });

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
