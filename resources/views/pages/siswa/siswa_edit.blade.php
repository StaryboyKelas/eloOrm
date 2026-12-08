@foreach ($data as $key)

    <div class="modal fade" id="modalEdit{{ $key->id }}" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Siswa</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="{{ route('siswa.update', $key->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Input NISN -->
                        <div class="mb-4">
                            <label for="nisn{{ $key->id }}" class="form-label mb-2">
                                NISN
                            </label>

                            <input type="text" class="form-control" id="nisn{{ $key->id }}" name="nisn"
                                value="{{ $key->nisn }}" maxlength="10" pattern="[0-9]{10}" required>
                        </div>

                        <!-- Input Nama Siswa -->
                        <div class="mb-4">
                            <label for="nama{{ $key->id }}" class="form-label mb-2">
                                Nama Siswa
                            </label>

                            <input type="text" class="form-control" id="nama{{ $key->id }}" name="nama"
                                value="{{ $key->nama }}" required>
                        </div>

                        <!-- Input Jenis Kelamin -->
                        <div class="mb-4">
                            <label for="jenis_kelamin{{ $key->id }}" class="form-label mb-2">
                                Jenis Kelamin
                            </label>

                            <select class="form-select" id="jenis_kelamin{{ $key->id }}" name="jenis_kelamin" required>

                                <option value="Laki-laki" {{ $key->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan" {{ $key->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <!-- Input Kelas -->
                        <div class="mb-4">
                            <label for="kelas{{ $key->id }}" class="form-label mb-2">
                                Kelas
                            </label>

                            <input type="text" class="form-control" id="kelas{{ $key->id }}" name="kelas"
                                value="{{ $key->kelas }}" required>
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