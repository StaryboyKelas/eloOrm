<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Buku::with('kategori')->get();
        $kategoris = Kategori::all();

        return view('pages.buku.buku', compact('data', 'kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();

        return view('pages.buku.buku_tambah', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = Buku::create($request->all());

        return redirect()->route('buku.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Buku::find($id);
        $data->update($request->all());

        return redirect()->route('buku.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Buku::find($id);
        $data->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Data berhasil dihapus');
    }


    /**
     * Menambahkan kategori baru.
     */
    public function kategoriStore(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Kategori::create($request->all());

        return redirect()->route('buku.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Mengubah kategori.
     */
    public function kategoriUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $data = Kategori::find($id);
        $data->update($request->all());

        return redirect()->route('buku.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    /**
     * Menghapus kategori.
     */
    public function kategoriDestroy($id)
    {
        $data = Kategori::find($id);
        $data->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Kategori berhasil dihapus');
    }

}
