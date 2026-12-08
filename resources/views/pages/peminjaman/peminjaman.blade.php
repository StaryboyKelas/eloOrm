@extends('layouts.master')

@section('content')
    <div class="table-card-custom">

        <!-- Header Controls -->
        <div class="table-header-control">
            <h4>Daftar Peminjaman</h4>
            <a href="/peminjaman/create" class="btn btn-primary">
                <i class="bi bi-plus"></i> Tambah Peminjaman
            </a>
        </div>

        <!-- Responsive Table Wrapper -->
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Pengembalian</th>
                        <th>Buku Dipinjam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody class="table-border-bottom-0">
                    @forelse ($data as $key)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $key->siswa->nama ?? '-' }}</td>
                            <td>{{ $key->tanggal_pinjam }}</td>
                            <td>{{ $key->tanggal_kembali }}</td>

                            <!-- Mengambil data buku melalui Many to Many Relationship -->
                            <td>
                                @foreach ($key->bukus as $buku)
                                    {{ $buku->judul }} ({{ $buku->pivot->jumlah }})
                                    <br>
                                @endforeach
                            </td>

                            <td>{{ $key->status }}</td>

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
                            <td colspan="7" class="text-center">Belum ada data peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('pages.peminjaman.peminjaman_edit')
        @include('component.modals.peminjaman_hapus')
    </div>
@endsection