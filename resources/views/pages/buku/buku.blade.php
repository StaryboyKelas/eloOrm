@extends('layouts.master')

@section('content')
    <div class="table-card-custom">

        <!-- Header Controls -->
        <div class="table-header-control">
            <h4>Daftar Buku</h4>

            <div class="d-flex gap-2">
                <!-- Tombol Kelola Kategori -->
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalKategori">
                    <i class="bi bi-tags"></i> Kelola Kategori
                </button>

                <!-- Tombol Tambah Buku -->
                <a href="{{ route('buku.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Tambah Buku
                </a>
            </div>
        </div>

        <!-- Responsive Table Wrapper -->
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                    @forelse ($data as $key)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $key->judul }}</td>
                            <td>{{ $key->penulis }}</td>
                            <td>{{ $key->penerbit ?? '-' }}</td>
                            <td>{{ $key->tahun_terbit ?? '-' }}</td>

                            <!-- Mengambil kategori melalui relasi Eloquent -->
                            <td>{{ $key->kategori->nama_kategori ?? '-' }}</td>

                            <td>{{ $key->stok }}</td>

                            <td>
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#modalEdit{{ $key->id }}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>

                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#hapusModal{{ $key->id }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('pages.buku.buku_edit')
        @include('component.modals.buku_hapus')
        @include('pages.buku.kategori_kelola')

    </div>
@endsection