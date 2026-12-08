<!-- Modal Konfirmasi Hapus Peminjaman -->
@foreach ($data as $key)

    <div class="modal fade" id="hapusModal{{ $key->id }}" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Isi Konfirmasi -->
                <div class="modal-body text-center py-4">

                    <h5 class="mb-4">
                        Apakah Anda yakin ingin menghapus data peminjaman ini?
                    </h5>

                    <form action="{{ route('peminjaman.destroy', $key->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <!-- Tombol Aksi -->
                        <button type="submit" class="btn btn-danger">
                            Ya
                        </button>

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Tidak
                        </button>

                    </form>

                </div>

            </div>
        </div>
    </div>

@endforeach