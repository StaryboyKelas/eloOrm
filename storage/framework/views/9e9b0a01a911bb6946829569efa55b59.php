
<?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="modal fade" id="modalEdit<?php echo e($key->id); ?>" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <!-- Header Form -->
                <div class="table-header-control">
                    <h4>Edit Peminjaman</h4>
                </div>

                <!-- Isi Form -->
                <div class="p-4">
                    <form action="<?php echo e(route('peminjaman.update', $key->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Input Nama Siswa -->
                        <div class="mb-4">
                            <label for="siswa_id<?php echo e($key->id); ?>" class="form-label mb-2">
                                Nama Siswa
                            </label>

                            <select class="form-select" id="siswa_id<?php echo e($key->id); ?>" name="siswa_id" required>
                                <?php $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($siswa->id); ?>"
                                        <?php echo e($key->siswa_id == $siswa->id ? 'selected' : ''); ?>>
                                        <?php echo e($siswa->nama); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Input Tanggal Pinjam -->
                        <div class="mb-4">
                            <label for="tanggal_pinjam<?php echo e($key->id); ?>" class="form-label mb-2">
                                Tanggal Pinjam
                            </label>

                            <input type="date" class="form-control"
                                id="tanggal_pinjam<?php echo e($key->id); ?>"
                                name="tanggal_pinjam"
                                value="<?php echo e($key->tanggal_pinjam); ?>" required>
                        </div>

                        <!-- Input Tanggal Kembali -->
                        <div class="mb-4">
                            <label for="tanggal_kembali<?php echo e($key->id); ?>" class="form-label mb-2">
                                Batas Pengembalian
                            </label>

                            <input type="date" class="form-control"
                                id="tanggal_kembali<?php echo e($key->id); ?>"
                                name="tanggal_kembali"
                                value="<?php echo e($key->tanggal_kembali); ?>" required>
                        </div>

                        <!-- Input Status -->
                        <div class="mb-4">
                            <label for="status<?php echo e($key->id); ?>" class="form-label mb-2">
                                Status
                            </label>

                            <select class="form-select" id="status<?php echo e($key->id); ?>" name="status" required>
                                <option value="Dipinjam"
                                    <?php echo e($key->status == 'Dipinjam' ? 'selected' : ''); ?>>
                                    Dipinjam
                                </option>

                                <option value="Dikembalikan"
                                    <?php echo e($key->status == 'Dikembalikan' ? 'selected' : ''); ?>>
                                    Dikembalikan
                                </option>
                            </select>
                        </div>

                        <!-- Input Buku -->
                        <div class="mb-4">
                            <label class="form-label mb-2">Buku Dipinjam</label>

                            <div id="daftarBukuEdit<?php echo e($key->id); ?>">

                                <?php $__currentLoopData = $key->bukus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="row mb-2 baris-buku">
                                        <div class="col-md-7">
                                            <select class="form-select" name="buku_id[]" required>
                                                <?php $__currentLoopData = $bukus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($item->id); ?>"
                                                        <?php echo e($buku->id == $item->id ? 'selected' : ''); ?>>
                                                        <?php echo e($item->judul); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <input type="number" class="form-control"
                                                name="jumlah[]"
                                                value="<?php echo e($buku->pivot->jumlah); ?>"
                                                min="1" required>
                                        </div>

                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger hapus-buku"
                                                <?php echo e($loop->first && $loop->last ? 'disabled' : ''); ?>>
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </div>

                            <button type="button" class="btn btn-success btn-sm mt-2"
                                onclick="tambahBukuEdit<?php echo e($key->id); ?>()">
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
        function tambahBukuEdit<?php echo e($key->id); ?>() {
            let daftar = document.getElementById('daftarBukuEdit<?php echo e($key->id); ?>');

            let baris = document.createElement('div');
            baris.classList.add('row', 'mb-2', 'baris-buku');

            baris.innerHTML = `
                <div class="col-md-7">
                    <select class="form-select" name="buku_id[]" required>
                        <option value="">Pilih Buku</option>
                        <?php $__currentLoopData = $bukus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($item->id); ?>"><?php echo e(addslashes($item->judul)); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            if (event.target.closest('#daftarBukuEdit<?php echo e($key->id); ?> .hapus-buku')) {
                let daftar = document.getElementById('daftarBukuEdit<?php echo e($key->id); ?>');

                if (daftar.querySelectorAll('.baris-buku').length > 1) {
                    event.target.closest('.baris-buku').remove();
                }
            }
        });
    </script>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\laragon\www\eloRom\resources\views/pages/peminjaman/peminjaman_edit.blade.php ENDPATH**/ ?>