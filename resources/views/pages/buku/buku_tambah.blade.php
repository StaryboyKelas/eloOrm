@extends('layouts.master')

@section('content')
    <div class="table-card-custom">

        <!-- Header Form -->
        <div class="table-header-control">
            <h4>Tambah Buku</h4>
        </div>

        <!-- Isi Form -->
        <div class="p-4">
            <form action="{{ route('buku.store') }}" method="POST">
                @csrf

                <!-- Judul Buku -->
                <div class="mb-4">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <!-- Penulis -->
                <div class="mb-4">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="penulis" class="form-control" required>
                </div>

                <!-- Penerbit -->
                <div class="mb-4">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control">
                </div>

                <!-- Tahun Terbit -->
                <div class="mb-4">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control">
                </div>

                <!-- Kategori -->
                <div class="mb-4">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>

                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}">
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Stok -->
                <div class="mb-4">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" min="0" required>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>

            </form>
        </div>

    </div>
@endsection