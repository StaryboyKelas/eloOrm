
@foreach ($data as $key)

    <div class="modal fade" id="modalEdit{{ $key->id }}" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Peminjaman</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="{{ route('peminjaman.update', $key->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Input Nama Siswa -->
                        <div class="mb-4">
                            <label for="siswa_id{{ $key->id }}" class="form-label mb-2">
                                Nama Siswa
                            </label>

                            <select class="form-select" id="siswa_id{{ $key->id }}" name="siswa_id" required>
                                @foreach ($siswas as $siswa)
                                    <option value="{{ $siswa->id }}"
                                        {{ $key->siswa_id == $siswa->id ? 'selected' : '' }}>
                                        {{ $siswa->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Input Tanggal Pinjam -->
                        <div class="mb-4">
                            <label for="tanggal_pinjam{{ $key->id }}" class="form-label mb-2">
                                Tanggal Pinjam
                            </label>

                            <input type="date" class="form-control"
                                id="tanggal_pinjam{{ $key->id }}"
                                name="tanggal_pinjam"
                                value="{{ $key->tanggal_pinjam }}" required>
                        </div>

                        <!-- Input Tanggal Kembali -->
                        <div class="mb-4">
                            <label for="tanggal_kembali{{ $key->id }}" class="form-label mb-2">
                                Batas Pengembalian
                            </label>

                            <input type="date" class="form-control"
                                id="tanggal_kembali{{ $key->id }}"
                                name="tanggal_kembali"
                                value="{{ $key->tanggal_kembali }}" required>
                        </div>

                        <!-- Input Status -->
                        <div class="mb-4">
                            <label for="status{{ $key->id }}" class="form-label mb-2">
                                Status
                            </label>

                            <select class="form-select" id="status{{ $key->id }}" name="status" required>
                                <option value="Dipinjam"
                                    {{ $key->status == 'Dipinjam' ? 'selected' : '' }}>
                                    Dipinjam
                                </option>

                                <option value="Dikembalikan"
                                    {{ $key->status == 'Dikembalikan' ? 'selected' : '' }}>
                                    Dikembalikan
                                </option>
                            </select>
                        </div>

                        <!-- Input Buku -->
                        <div class="mb-4">
                            <label class="form-label mb-2">Buku Dipinjam</label>

                            <div id="daftarBukuEdit{{ $key->id }}">

                                @foreach ($key->bukus as $buku)
                                    <div class="row mb-2 baris-buku">
                                        <div class="col-md-7">
                                            <select class="form-select" name="buku_id[]" required>
                                                @foreach ($bukus as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ $buku->id == $item->id ? 'selected' : '' }}>
                                                        {{ $item->judul }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <input type="number" class="form-control"
                                                name="jumlah[]"
                                                value="{{ $buku->pivot->jumlah }}"
                                                min="1" required>
                                        </div>

                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger hapus-buku"
                                                {{ $loop->first && $loop->last ? 'disabled' : '' }}>
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach

                            </div>

                            <button type="button" class="btn btn-success btn-sm mt-2"
                                onclick="tambahBukuEdit{{ $key->id }}()">
                                <i class="bi bi-plus"></i> Tambah Buku
                            </button>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>

    </div>

    <!-- Script Tambah dan Hapus Buku -->
    <script>
        function tambahBukuEdit{{ $key->id }}() {
            let daftar = document.getElementById('daftarBukuEdit{{ $key->id }}');

            let baris = document.createElement('div');
            baris.classList.add('row', 'mb-2', 'baris-buku');

            baris.innerHTML = `
                <div class="col-md-7">
                    <select class="form-select" name="buku_id[]" required>
                        <option value="">Pilih Buku</option>
                        @foreach ($bukus as $item)
                            <option value="{{ $item->id }}">{{ addslashes($item->judul) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <input type="number" class="form-control" name="jumlah[]"
                        min="1" value="1" required>
                </div>

                <div class="col-md-2">
                    <button type="button" class="btn btn-danger hapus-buku">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;

            daftar.appendChild(baris);
        }

        document.addEventListener('click', function(event) {
            if (event.target.closest('#daftarBukuEdit{{ $key->id }} .hapus-buku')) {
                let daftar = document.getElementById('daftarBukuEdit{{ $key->id }}');

                if (daftar.querySelectorAll('.baris-buku').length > 1) {
                    event.target.closest('.baris-buku').remove();
                }
            }
        });
    </script>

@endforeach
