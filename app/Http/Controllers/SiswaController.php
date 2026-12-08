<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Siswa::with('kartuAnggota')->get();
        return view('pages.siswa.siswa', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.siswa.siswa_tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = Siswa::create($request->all());

        $data->kartuAnggota()->create([
            'nomor_kartu' => 'KRT-' . $data->nisn,
            'tanggal_terbit' => now()->toDateString(),
        ]);

        return redirect()->route('siswa.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Siswa::find($id);
        $data->update($request->all());

        return redirect()->route('siswa.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Siswa::find($id);
        $data->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
