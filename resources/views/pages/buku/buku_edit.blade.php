
@foreach ($data as $key)

    <div class="modal fade" id="modalEdit{{ $key->id }}" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Buku</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="{{ route('buku.update', $key->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Input Judul Buku -->
                        <div class="mb-4">
                            <label class="form-label">Judul Buku</label>
                            <input type="text" class="form-control" name="judul"
                                value="{{ $key->judul }}" required>
                        </div>

                        <!-- Input Penulis -->
                        <div class="mb-4">
                            <label class="form-label">Penulis</label>
                            <input type="text" class="form-control" name="penulis"
                                value="{{ $key->penulis }}" required>
                        </div>

                        <!-- Input Penerbit -->
                        <div class="mb-4">
                            <label class="form-label">Penerbit</label>
                            <input type="text" class="form-control" name="penerbit"
                                value="{{ $key->penerbit }}">
                        </div>

                        <!-- Input Tahun Terbit -->
                        <div class="mb-4">
                            <label class="form-label">Tahun Terbit</label>
                            <input type="number" class="form-control" name="tahun_terbit"
                                value="{{ $key->tahun_terbit }}">
                        </div>

                        <!-- Input Kategori -->
                        <div class="mb-4">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="kategori_id" required>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ $key->kategori_id == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Input Stok -->
                        <div class="mb-4">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok"
                                value="{{ $key->stok }}" min="0" required>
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

@endforeach
