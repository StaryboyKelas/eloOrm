@extends('layouts.master')

@section('content')
  <div class="table-card-custom">

    <!-- Header Controls -->
    <div class="table-header-control">
      <h4>Daftar Siswa</h4>
      <a href="/siswa/create" class="btn btn-primary">
        <i class="bi bi-plus"></i> Tambah Siswa
      </a>
    </div>

    <!-- Responsive Table Wrapper -->
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>NISN</th>
            <th>Nama Siswa</th>
            <th>Jenis Kelamin</th>
            <th>Kelas</th>
            <th>Kartu Anggota</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody class="table-border-bottom-0">
          @foreach ($data as $key)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $key->nisn }}</td>
              <td>{{ $key->nama }}</td>
              <td>{{ $key->jenis_kelamin }}</td>
              <td>{{ $key->kelas }}</td>

              <!-- Mengambil data melalui Eloquent Relationship -->
              <td>
                {{ $key->kartuAnggota->nomor_kartu ?? 'Belum Ada' }}
              </td>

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
          @endforeach
        </tbody>
      </table>
    </div>
    @include('pages.siswa.siswa_edit')
    @include('component.modals.siswa_hapus')
  </div>
@endsection